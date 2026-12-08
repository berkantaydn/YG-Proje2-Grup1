<?php
/**
 * Öğrenci kayıtları için veri erişim katmanı (CRUD) — P2-10, Issue #29.
 * Tüm sorgular PDO hazırlanmış sorgudur; kullanıcı verisi SQL metnine eklenmez.
 *
 * Kurallar (sql/schema.sql):
 *  - Öğrenci numarası ve e-posta benzersizdir (uq_ogrenci_no, uq_ogrenci_email).
 *  - Sınıf boş olabilir; doluysa 1–6 arasındadır (ck_ogrenci_sinif).
 *  - Öğrenci silinirse yetkinlik kayıtları da silinir (ogrenci_yetkinlik, ON DELETE CASCADE).
 * Projede yalnızca sentetik veri kullanılır (NFR-05); gerçek kişi bilgisi girilmez.
 */

require_once __DIR__ . '/db.php';

/** Ad ve soyad: harfle başlar; harf, boşluk, tire, kesme işareti ve nokta içerebilir (rakam ve diğer işaretler yok). */
const OGRENCI_ISIM_DESENI = '/^\p{L}[\p{L} \'’.\-]*$/u';
/** Bölüm: ad gibi, ek olarak & / ( ) , işaretleri (ör. "Elektrik-Elektronik Mühendisliği (İngilizce)"); rakam yok. */
const OGRENCI_BOLUM_DESENI = '/^\p{L}[\p{L} \'’.\-&\/(),]*$/u';

/** Tüm öğrenciler; yetkinlik kaydı sayısıyla birlikte (numaraya göre). */
function ogrenci_listele(): array
{
    $sql = 'SELECT o.ogrenci_id, o.ogrenci_no, o.ad, o.soyad, o.email, o.bolum, o.sinif,
                   COUNT(oy.yetkinlik_id) AS yetkinlik_sayisi
            FROM ogrenci o
            LEFT JOIN ogrenci_yetkinlik oy ON oy.ogrenci_id = o.ogrenci_id
            GROUP BY o.ogrenci_id, o.ogrenci_no, o.ad, o.soyad, o.email, o.bolum, o.sinif
            ORDER BY o.ogrenci_no';
    return db()->query($sql)->fetchAll();
}

/** Tek öğrenci kaydı; yoksa null. */
function ogrenci_getir(int $id): ?array
{
    $st = db()->prepare('SELECT * FROM ogrenci WHERE ogrenci_id = :id');
    $st->execute([':id' => $id]);
    $satir = $st->fetch();
    return $satir ?: null;
}

/** Öğrencinin yetkinlik kaydı sayısı (silme uyarısı için). */
function ogrenci_yetkinlik_sayisi(int $id): int
{
    $st = db()->prepare('SELECT COUNT(*) FROM ogrenci_yetkinlik WHERE ogrenci_id = :id');
    $st->execute([':id' => $id]);
    return (int)$st->fetchColumn();
}

/**
 * Numara ve e-postanın başka bir öğrencide kullanılıp kullanılmadığını denetler.
 * Karşılaştırma veritabanı harmanlamasıyla yapılır (büyük/küçük harf duyarsız),
 * yani UNIQUE kısıtıyla aynı sonucu verir. Düzenlemede kaydın kendisi hariç tutulur.
 * @return string[] hata mesajları
 */
function ogrenci_tekrar_denetle(array $v, ?int $haric_id = null): array
{
    $hatalar = [];
    $st = db()->prepare(
        'SELECT
            SUM(ogrenci_no = :no) AS no_var,
            SUM(email = :email)   AS email_var
         FROM ogrenci
         WHERE ogrenci_id <> :haric'
    );
    $st->execute([':no' => $v['ogrenci_no'], ':email' => $v['email'], ':haric' => $haric_id ?? 0]);
    $sonuc = $st->fetch();

    if ((int)($sonuc['no_var'] ?? 0) > 0) {
        $hatalar[] = "\"{$v['ogrenci_no']}\" numaralı bir öğrenci zaten var. Farklı bir numara girin.";
    }
    if ((int)($sonuc['email_var'] ?? 0) > 0) {
        $hatalar[] = "\"{$v['email']}\" e-posta adresi başka bir öğrencide kayıtlı. Farklı bir adres girin.";
    }
    return $hatalar;
}

/** Yeni öğrenci ekler; yeni kaydın kimliğini döndürür. */
function ogrenci_ekle(array $v): int
{
    $st = db()->prepare(
        'INSERT INTO ogrenci (ogrenci_no, ad, soyad, email, bolum, sinif)
         VALUES (:ogrenci_no, :ad, :soyad, :email, :bolum, :sinif)'
    );
    $st->execute(ogrenci_parametreler($v));
    return (int)db()->lastInsertId();
}

/** Var olan öğrenciyi günceller. */
function ogrenci_guncelle(int $id, array $v): void
{
    $st = db()->prepare(
        'UPDATE ogrenci
         SET ogrenci_no = :ogrenci_no, ad = :ad, soyad = :soyad,
             email = :email, bolum = :bolum, sinif = :sinif
         WHERE ogrenci_id = :id'
    );
    $st->execute(ogrenci_parametreler($v) + [':id' => $id]);
}

/** Öğrenciyi siler (yetkinlik kayıtları CASCADE ile silinir). Silindiyse true. */
function ogrenci_sil(int $id): bool
{
    $st = db()->prepare('DELETE FROM ogrenci WHERE ogrenci_id = :id');
    $st->execute([':id' => $id]);
    return $st->rowCount() > 0;
}

/** Ekleme ve güncelleme için ortak bağlı parametreler. */
function ogrenci_parametreler(array $v): array
{
    return [
        ':ogrenci_no' => $v['ogrenci_no'],
        ':ad'         => $v['ad'],
        ':soyad'      => $v['soyad'],
        ':email'      => $v['email'],
        ':bolum'      => $v['bolum'],
        ':sinif'      => $v['sinif'],
    ];
}

/**
 * Form girdisini denetler (veritabanına gitmeden).
 * @return array{0: array, 1: string[]}  [temiz değerler, hata mesajları]
 */
function ogrenci_dogrula(array $girdi): array
{
    $hatalar = [];

    $no    = trim((string)($girdi['ogrenci_no'] ?? ''));
    $ad    = trim((string)($girdi['ad'] ?? ''));
    $soyad = trim((string)($girdi['soyad'] ?? ''));
    $email = trim((string)($girdi['email'] ?? ''));
    $bolum = trim((string)($girdi['bolum'] ?? ''));
    $sinif_ham = trim((string)($girdi['sinif'] ?? ''));

    if ($no === '') {
        $hatalar[] = 'Öğrenci numarası boş bırakılamaz.';
    } elseif (mb_strlen($no) > 20) {
        $hatalar[] = 'Öğrenci numarası en fazla 20 karakter olabilir.';
    }
    if ($ad === '') {
        $hatalar[] = 'Ad boş bırakılamaz.';
    } elseif (mb_strlen($ad) > 50) {
        $hatalar[] = 'Ad en fazla 50 karakter olabilir.';
    } elseif (preg_match(OGRENCI_ISIM_DESENI, $ad) !== 1) {
        $hatalar[] = 'Ad yalnızca harf, boşluk, tire, kesme işareti ve nokta içerebilir; rakam ve diğer işaretler kullanılamaz.';
    }
    if ($soyad === '') {
        $hatalar[] = 'Soyad boş bırakılamaz.';
    } elseif (mb_strlen($soyad) > 50) {
        $hatalar[] = 'Soyad en fazla 50 karakter olabilir.';
    } elseif (preg_match(OGRENCI_ISIM_DESENI, $soyad) !== 1) {
        $hatalar[] = 'Soyad yalnızca harf, boşluk, tire, kesme işareti ve nokta içerebilir; rakam ve diğer işaretler kullanılamaz.';
    }
    if ($email === '') {
        $hatalar[] = 'E-posta boş bırakılamaz.';
    } elseif (mb_strlen($email) > 100) {
        $hatalar[] = 'E-posta en fazla 100 karakter olabilir.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $hatalar[] = 'E-posta geçerli bir adres olmalıdır (ör. ad.soyad@example.com).';
    }
    if (mb_strlen($bolum) > 100) {
        $hatalar[] = 'Bölüm en fazla 100 karakter olabilir.';
    } elseif ($bolum !== '' && preg_match(OGRENCI_BOLUM_DESENI, $bolum) !== 1) {
        $hatalar[] = 'Bölüm yalnızca harf, boşluk ve - . \' & / ( ) , işaretlerini içerebilir; rakam kullanılamaz.';
    }

    $sinif = null;
    if ($sinif_ham !== '') {
        $sinif = filter_var($sinif_ham, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 6]]);
        if ($sinif === false) {
            $hatalar[] = 'Sınıf 1 ile 6 arasında bir sayı olmalıdır.';
            $sinif = null;
        }
    }

    $temiz = [
        'ogrenci_no' => $no,
        'ad'         => $ad,
        'soyad'      => $soyad,
        'email'      => $email,
        'bolum'      => $bolum === '' ? null : $bolum,
        'sinif'      => $sinif,
    ];
    return [$temiz, $hatalar];
}

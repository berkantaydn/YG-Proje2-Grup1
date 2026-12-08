<?php
/**
 * Firma kayıtları için veri erişim katmanı (CRUD) — P2-09, Issue #13.
 * Yazan: Selin Özbay (PR #18; şehir denetimi PR #42).
 * Tüm sorgular PDO hazırlanmış sorgudur; kullanıcı verisi SQL metnine eklenmez.
 *
 * Katmanlar: SQL yalnızca bu dosyada durur; public/firma*.php sayfaları bu
 * fonksiyonları çağırır ve sonucu ekrana yazar. Böylece sorgu bir yerde
 * değişir, ekranlar etkilenmez.
 *
 * Silme kuralı (sql/schema.sql): firma silinirse bağlı stajlar ve onların
 * yetkinlik beklentileri de silinir (ON DELETE CASCADE). Bu yüzden arayüz,
 * silmeden önce kaç stajın silineceğini gösterip onay ister (AC-06.4).
 */

require_once __DIR__ . '/db.php';

/** Tüm firmalar; sektör adı ve bağlı staj sayısıyla birlikte (ada göre). */
function firma_listele(): array
{
    // JOIN sektor: her firmanın sektörü vardır (firma.sektor_id NOT NULL, FK).
    // LEFT JOIN staj: stajı olmayan firma da listede kalsın, sayısı 0 görünsün.
    // Düz JOIN olsaydı stajı olmayan firmalar listeden kaybolurdu.
    // GROUP BY + COUNT(st.staj_id): her firma tek satır, yanında staj sayısı.
    // Bu sorguya kullanıcıdan değer girmediği için query() yeterli (parametre yok).
    $sql = 'SELECT f.firma_id, f.ad, f.sehir, f.web_sitesi, s.ad AS sektor_ad,
                   COUNT(st.staj_id) AS staj_sayisi
            FROM firma f
            JOIN sektor s ON s.sektor_id = f.sektor_id
            LEFT JOIN staj st ON st.firma_id = f.firma_id
            GROUP BY f.firma_id, f.ad, f.sehir, f.web_sitesi, s.ad
            ORDER BY f.ad';
    return db()->query($sql)->fetchAll();
}

/** Tek firma kaydı; yoksa null. */
function firma_getir(int $id): ?array
{
    // :id bir parametredir; değer SQL metnine yapıştırılmaz, veri tabanına ayrı gider.
    $st = db()->prepare('SELECT * FROM firma WHERE firma_id = :id');
    $st->execute([':id' => $id]);
    $satir = $st->fetch();
    return $satir ?: null;   // kayıt yoksa fetch() false döner; null'a çeviriyoruz
}

/** Açılır liste için sektörler. */
function firma_sektor_secenekleri(): array
{
    return db()->query('SELECT sektor_id, ad FROM sektor ORDER BY ad')->fetchAll();
}

/** Firmaya bağlı staj sayısı (silme uyarısı için).
 *  Silmeden önce sayılır ki kullanıcıya "N staj da silinecek" denebilsin (CASCADE). */
function firma_staj_sayisi(int $id): int
{
    $st = db()->prepare('SELECT COUNT(*) FROM staj WHERE firma_id = :id');
    $st->execute([':id' => $id]);
    return (int)$st->fetchColumn();
}

/** Yeni firma ekler; yeni kaydın kimliğini döndürür. */
function firma_ekle(array $v): int
{
    // Hazırlanmış sorgu: önce SQL'in kalıbı gönderilir, değerler execute() ile ayrı gelir.
    // Kullanıcı ad alanına "'; DROP TABLE firma; --" yazsa bile bu yalnızca bir metin
    // olarak saklanır; SQL komutu gibi çalışmaz (SQL enjeksiyonu önlenir, GV-02).
    // Aynı ad varsa veri tabanı UNIQUE (uq_firma_ad) kısıtı 1062 hatası verir;
    // bu hata firma-form.php'de yakalanıp anlaşılır mesaja çevrilir.
    $st = db()->prepare(
        'INSERT INTO firma (ad, sektor_id, sehir, web_sitesi)
         VALUES (:ad, :sektor_id, :sehir, :web_sitesi)'
    );
    $st->execute([
        ':ad'         => $v['ad'],
        ':sektor_id'  => $v['sektor_id'],
        ':sehir'      => $v['sehir'],
        ':web_sitesi' => $v['web_sitesi'],
    ]);
    return (int)db()->lastInsertId();
}

/** Var olan firmayı günceller. */
function firma_guncelle(int $id, array $v): void
{
    $st = db()->prepare(
        'UPDATE firma
         SET ad = :ad, sektor_id = :sektor_id, sehir = :sehir, web_sitesi = :web_sitesi
         WHERE firma_id = :id'
    );
    $st->execute([
        ':ad'         => $v['ad'],
        ':sektor_id'  => $v['sektor_id'],
        ':sehir'      => $v['sehir'],
        ':web_sitesi' => $v['web_sitesi'],
        ':id'         => $id,
    ]);
}

/** Firmayı siler (bağlı stajlar ve staj_yetkinlik kayıtları CASCADE ile silinir). Silindiyse true. */
function firma_sil(int $id): bool
{
    $st = db()->prepare('DELETE FROM firma WHERE firma_id = :id');
    $st->execute([':id' => $id]);
    // rowCount(): silinen satır sayısı. 0 ise kayıt zaten yoktu (ör. başka sekmede silinmiş).
    return $st->rowCount() > 0;
}

/**
 * Form girdisini denetler.
 * @return array{0: array, 1: string[]}  [temiz değerler, hata mesajları]
 *
 * Neden hem burada hem veri tabanında kural var?
 *  - Veri tabanı NULL'ı, olmayan sektörü (FK), tekrar eden adı (UNIQUE) reddeder.
 *  - Ama boş metni ("   "), rakamlı şehri ya da "javascript:" adresini reddetmez;
 *    onları ancak uygulama yakalar (NFR-04). Bütün hatalar birlikte gösterilsin diye
 *    ilk hatada durmayız, hepsini $hatalar dizisinde toplarız.
 */
function firma_dogrula(array $girdi): array
{
    $hatalar = [];

    // trim: baştaki/sondaki boşlukları atar; yalnızca boşluk girilirse '' olur → "boş" hatası.
    // filter_var(INT): "5" → 5; "abc", "1 OR 1=1" → false (sayı değilse reddedilir).
    $ad         = trim((string)($girdi['ad'] ?? ''));
    $sektor_id  = filter_var($girdi['sektor_id'] ?? '', FILTER_VALIDATE_INT);
    $sehir      = trim((string)($girdi['sehir'] ?? ''));
    $web_sitesi = trim((string)($girdi['web_sitesi'] ?? ''));

    if ($ad === '') {
        $hatalar[] = 'Firma adı boş bırakılamaz.';
    } elseif (mb_strlen($ad) > 150) {
        $hatalar[] = 'Firma adı en fazla 150 karakter olabilir.';
    }
    if ($sektor_id === false || $sektor_id < 1) {
        $hatalar[] = 'Sektör seçmelisiniz.';
        $sektor_id = 0;
    }
    if (mb_strlen($sehir) > 80) {
        $hatalar[] = 'Şehir en fazla 80 karakter olabilir.';
    } elseif ($sehir !== '' && !preg_match("~^\\p{L}[\\p{L} .'’-]*$~u", $sehir)) {
        // Şehir adı harfle başlar; yalnızca harf, boşluk, nokta, kesme işareti ve tire
        // içerebilir (ör. "İstanbul", "Afyon-Karahisar", "K. Maraş"). "12345" gibi değerler reddedilir.
        $hatalar[] = 'Şehir yalnızca harflerden oluşmalıdır (boşluk, nokta, kesme işareti ve tire kullanılabilir).';
    }
    if ($web_sitesi !== '') {
        // Yalnızca http(s) adresleri kabul edilir; "javascript:" gibi adresler
        // listede bağlantı olarak gösterildiğinde betik çalıştırabilir.
        if (mb_strlen($web_sitesi) > 200) {
            $hatalar[] = 'Web sitesi en fazla 200 karakter olabilir.';
        } elseif (!preg_match('~^https?://~i', $web_sitesi)
                  || filter_var($web_sitesi, FILTER_VALIDATE_URL) === false) {
            $hatalar[] = 'Web sitesi http:// veya https:// ile başlayan geçerli bir adres olmalıdır.';
        }
    }

    // İsteğe bağlı alanlar boş bırakıldıysa '' yerine NULL saklanır ("bilgi yok" anlamında).
    $temiz = [
        'ad'         => $ad,
        'sektor_id'  => $sektor_id,
        'sehir'      => $sehir === '' ? null : $sehir,
        'web_sitesi' => $web_sitesi === '' ? null : $web_sitesi,
    ];
    return [$temiz, $hatalar];
}

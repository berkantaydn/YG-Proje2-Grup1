<?php
/**
 * Çoktan çoğa atamalar — Hafta 4.
 *
 *  FR-08  Stajın beklediği yetkinlikler ve minimum düzeyler   (staj_yetkinlik)
 *  FR-02  Öğrencinin sahip olduğu yetkinlikler ve düzeyleri   (ogrenci_yetkinlik)
 *
 * Her işlem için ayrı ve açık bir sorgu yazılmıştır; tablo/sütun adı ya da kullanıcı
 * verisi SQL metnine eklenmez. Kullanıcıdan gelen her değer parametre olarak gönderilir.
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/hata.php';

/**
 * Düzey girdisini doğrular: 1–5 arasında tam sayı.
 * @return array{0: ?int, 1: ?string} [düzey, hata mesajı]
 */
function atama_duzey_dogrula(mixed $girdi): array
{
    $ham = trim((string)($girdi ?? ''));
    if ($ham === '') {
        return [null, 'Düzey boş bırakılamaz; 1 ile 5 arasında bir sayı girin.'];
    }
    $duzey = filter_var($ham, FILTER_VALIDATE_INT);
    if ($duzey === false || $duzey < 1 || $duzey > 5) {
        return [null, 'Düzey 1 ile 5 arasında bir tam sayı olmalıdır.'];
    }
    return [$duzey, null];
}

/** Kimlik girdisini pozitif tam sayıya çevirir; geçersizse null. */
function atama_id(mixed $girdi): ?int
{
    $id = filter_var(trim((string)($girdi ?? '')), FILTER_VALIDATE_INT);
    return ($id === false || $id < 1) ? null : $id;
}

/** Atama hataları için mesaj: tekrar ekleme özel açıklanır, diğerleri genel çeviriciye gider. */
function atama_hata_mesaji(PDOException $e): string
{
    if ((int)($e->errorInfo[1] ?? 0) === 1062) {
        error_log('[DB] ' . $e->getMessage());
        return 'Bu yetkinlik zaten ekli; ikinci kez eklenemez. Düzeyini aşağıdaki listeden güncelleyebilirsiniz.';
    }
    return veritabani_hata_mesaji($e);
}

/* ---------------------------------------------------------------- STAJ (FR-08) */

/** Stajın beklediği yetkinlikler (en yüksek düzey üstte). */
function staj_yetkinlikleri(int $stajId): array
{
    $st = db()->prepare(
        'SELECT y.yetkinlik_id, y.ad, y.kategori, sy.min_duzey
         FROM staj_yetkinlik sy
         JOIN yetkinlik y ON y.yetkinlik_id = sy.yetkinlik_id
         WHERE sy.staj_id = :staj
         ORDER BY sy.min_duzey DESC, y.ad'
    );
    $st->execute([':staj' => $stajId]);
    return $st->fetchAll();
}

/** Staja henüz eklenmemiş yetkinlikler (açılır liste için). */
function staj_eklenebilir_yetkinlikler(int $stajId): array
{
    $st = db()->prepare(
        'SELECT y.yetkinlik_id, y.ad, y.kategori
         FROM yetkinlik y
         WHERE y.yetkinlik_id NOT IN (
               SELECT sy.yetkinlik_id FROM staj_yetkinlik sy WHERE sy.staj_id = :staj)
         ORDER BY y.ad'
    );
    $st->execute([':staj' => $stajId]);
    return $st->fetchAll();
}

function staj_yetkinlik_ekle(int $stajId, int $yetkinlikId, int $minDuzey): void
{
    $st = db()->prepare(
        'INSERT INTO staj_yetkinlik (staj_id, yetkinlik_id, min_duzey)
         VALUES (:staj, :yetkinlik, :duzey)'
    );
    $st->execute([':staj' => $stajId, ':yetkinlik' => $yetkinlikId, ':duzey' => $minDuzey]);
}

/** Güncellenen kayıt varsa true. */
function staj_yetkinlik_guncelle(int $stajId, int $yetkinlikId, int $minDuzey): bool
{
    $st = db()->prepare(
        'UPDATE staj_yetkinlik SET min_duzey = :duzey
         WHERE staj_id = :staj AND yetkinlik_id = :yetkinlik'
    );
    $st->execute([':duzey' => $minDuzey, ':staj' => $stajId, ':yetkinlik' => $yetkinlikId]);
    // Aynı değerle güncellemede rowCount 0 olabilir; kaydın varlığını ayrıca denetle.
    if ($st->rowCount() > 0) {
        return true;
    }
    $var = db()->prepare(
        'SELECT 1 FROM staj_yetkinlik WHERE staj_id = :staj AND yetkinlik_id = :yetkinlik'
    );
    $var->execute([':staj' => $stajId, ':yetkinlik' => $yetkinlikId]);
    return (bool)$var->fetchColumn();
}

/** Silindiyse true. */
function staj_yetkinlik_kaldir(int $stajId, int $yetkinlikId): bool
{
    $st = db()->prepare(
        'DELETE FROM staj_yetkinlik WHERE staj_id = :staj AND yetkinlik_id = :yetkinlik'
    );
    $st->execute([':staj' => $stajId, ':yetkinlik' => $yetkinlikId]);
    return $st->rowCount() > 0;
}

/* ------------------------------------------------------------ ÖĞRENCİ (FR-02) */

/** Öğrencinin yetkinlikleri (en yüksek düzey üstte). */
function ogrenci_yetkinlikleri(int $ogrenciId): array
{
    $st = db()->prepare(
        'SELECT y.yetkinlik_id, y.ad, y.kategori, oy.duzey
         FROM ogrenci_yetkinlik oy
         JOIN yetkinlik y ON y.yetkinlik_id = oy.yetkinlik_id
         WHERE oy.ogrenci_id = :ogrenci
         ORDER BY oy.duzey DESC, y.ad'
    );
    $st->execute([':ogrenci' => $ogrenciId]);
    return $st->fetchAll();
}

/** Öğrenciye henüz atanmamış yetkinlikler (açılır liste için). */
function ogrenci_eklenebilir_yetkinlikler(int $ogrenciId): array
{
    $st = db()->prepare(
        'SELECT y.yetkinlik_id, y.ad, y.kategori
         FROM yetkinlik y
         WHERE y.yetkinlik_id NOT IN (
               SELECT oy.yetkinlik_id FROM ogrenci_yetkinlik oy WHERE oy.ogrenci_id = :ogrenci)
         ORDER BY y.ad'
    );
    $st->execute([':ogrenci' => $ogrenciId]);
    return $st->fetchAll();
}

function ogrenci_yetkinlik_ekle(int $ogrenciId, int $yetkinlikId, int $duzey): void
{
    $st = db()->prepare(
        'INSERT INTO ogrenci_yetkinlik (ogrenci_id, yetkinlik_id, duzey)
         VALUES (:ogrenci, :yetkinlik, :duzey)'
    );
    $st->execute([':ogrenci' => $ogrenciId, ':yetkinlik' => $yetkinlikId, ':duzey' => $duzey]);
}

/** Güncellenen kayıt varsa true. */
function ogrenci_yetkinlik_guncelle(int $ogrenciId, int $yetkinlikId, int $duzey): bool
{
    $st = db()->prepare(
        'UPDATE ogrenci_yetkinlik SET duzey = :duzey
         WHERE ogrenci_id = :ogrenci AND yetkinlik_id = :yetkinlik'
    );
    $st->execute([':duzey' => $duzey, ':ogrenci' => $ogrenciId, ':yetkinlik' => $yetkinlikId]);
    if ($st->rowCount() > 0) {
        return true;
    }
    $var = db()->prepare(
        'SELECT 1 FROM ogrenci_yetkinlik WHERE ogrenci_id = :ogrenci AND yetkinlik_id = :yetkinlik'
    );
    $var->execute([':ogrenci' => $ogrenciId, ':yetkinlik' => $yetkinlikId]);
    return (bool)$var->fetchColumn();
}

/** Silindiyse true. */
function ogrenci_yetkinlik_kaldir(int $ogrenciId, int $yetkinlikId): bool
{
    $st = db()->prepare(
        'DELETE FROM ogrenci_yetkinlik WHERE ogrenci_id = :ogrenci AND yetkinlik_id = :yetkinlik'
    );
    $st->execute([':ogrenci' => $ogrenciId, ':yetkinlik' => $yetkinlikId]);
    return $st->rowCount() > 0;
}

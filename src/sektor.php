<?php
/**
 * Sektör kayıtları için veri erişim katmanı (CRUD) — P2-10, Issue #29.
 * Tüm sorgular PDO hazırlanmış sorgudur; kullanıcı verisi SQL metnine eklenmez.
 *
 * Silme kuralı (sql/schema.sql): firması olan sektör silinemez (firma → sektor,
 * ON DELETE RESTRICT). Arayüz silmeden önce bağlı firma sayısını kontrol eder ve
 * anlaşılır bir mesaj verir; veritabanı kısıtı ikinci güvenlik katmanıdır.
 */

require_once __DIR__ . '/db.php';

/** Tüm sektörler; bağlı firma sayısıyla birlikte (ada göre). */
function sektor_listele(): array
{
    $sql = 'SELECT s.sektor_id, s.ad, s.aciklama, COUNT(f.firma_id) AS firma_sayisi
            FROM sektor s
            LEFT JOIN firma f ON f.sektor_id = s.sektor_id
            GROUP BY s.sektor_id, s.ad, s.aciklama
            ORDER BY s.ad';
    return db()->query($sql)->fetchAll();
}

/** Tek sektör kaydı; yoksa null. */
function sektor_getir(int $id): ?array
{
    $st = db()->prepare('SELECT * FROM sektor WHERE sektor_id = :id');
    $st->execute([':id' => $id]);
    $satir = $st->fetch();
    return $satir ?: null;
}

/** Sektöre bağlı firma sayısı (silme denetimi için). */
function sektor_firma_sayisi(int $id): int
{
    $st = db()->prepare('SELECT COUNT(*) FROM firma WHERE sektor_id = :id');
    $st->execute([':id' => $id]);
    return (int)$st->fetchColumn();
}

/** Yeni sektör ekler; yeni kaydın kimliğini döndürür. */
function sektor_ekle(array $v): int
{
    $st = db()->prepare('INSERT INTO sektor (ad, aciklama) VALUES (:ad, :aciklama)');
    $st->execute([':ad' => $v['ad'], ':aciklama' => $v['aciklama']]);
    return (int)db()->lastInsertId();
}

/** Var olan sektörü günceller. */
function sektor_guncelle(int $id, array $v): void
{
    $st = db()->prepare('UPDATE sektor SET ad = :ad, aciklama = :aciklama WHERE sektor_id = :id');
    $st->execute([':ad' => $v['ad'], ':aciklama' => $v['aciklama'], ':id' => $id]);
}

/** Sektörü siler. Silindiyse true; firması varsa PDOException (1451) fırlatır. */
function sektor_sil(int $id): bool
{
    $st = db()->prepare('DELETE FROM sektor WHERE sektor_id = :id');
    $st->execute([':id' => $id]);
    return $st->rowCount() > 0;
}

/**
 * Form girdisini denetler.
 * @return array{0: array, 1: string[]}  [temiz değerler, hata mesajları]
 */
function sektor_dogrula(array $girdi): array
{
    $hatalar = [];

    $ad       = trim((string)($girdi['ad'] ?? ''));
    $aciklama = trim((string)($girdi['aciklama'] ?? ''));

    if ($ad === '') {
        $hatalar[] = 'Sektör adı boş bırakılamaz.';
    } elseif (mb_strlen($ad) > 100) {
        $hatalar[] = 'Sektör adı en fazla 100 karakter olabilir.';
    }
    if (mb_strlen($aciklama) > 255) {
        $hatalar[] = 'Açıklama en fazla 255 karakter olabilir.';
    }

    $temiz = [
        'ad'       => $ad,
        'aciklama' => $aciklama === '' ? null : $aciklama,
    ];
    return [$temiz, $hatalar];
}

<?php
/**
 * Yetkinlik kayıtları için veri erişim katmanı (CRUD).
 * Görev: P2-09 — Issue #12
 */

require_once __DIR__ . '/db.php';

/** Tüm yetkinlikleri listeler. */
function yetkinlik_listele(): array
{
    $sql = 'SELECT yetkinlik_id, ad, kategori, aciklama
            FROM yetkinlik
            ORDER BY ad ASC';

    return db()->query($sql)->fetchAll();
}

/** Belirli bir yetkinliği getirir. */
function yetkinlik_getir(int $id): ?array
{
    $st = db()->prepare(
        'SELECT * FROM yetkinlik WHERE yetkinlik_id = :id'
    );

    $st->execute([':id' => $id]);

    $satir = $st->fetch();

    return $satir ?: null;
}

/** Yeni yetkinlik ekler. */
function yetkinlik_ekle(array $v): int
{
    $st = db()->prepare(
        'INSERT INTO yetkinlik (ad, kategori, aciklama)
         VALUES (:ad, :kategori, :aciklama)'
    );

    $st->execute([
        ':ad'       => $v['ad'],
        ':kategori' => $v['kategori'],
        ':aciklama' => $v['aciklama'],
    ]);

    return (int)db()->lastInsertId();
}

/** Mevcut yetkinliği günceller. */
function yetkinlik_guncelle(int $id, array $v): void
{
    $st = db()->prepare(
        'UPDATE yetkinlik
         SET ad = :ad,
             kategori = :kategori,
             aciklama = :aciklama
         WHERE yetkinlik_id = :id'
    );

    $st->execute([
        ':ad'       => $v['ad'],
        ':kategori' => $v['kategori'],
        ':aciklama' => $v['aciklama'],
        ':id'       => $id,
    ]);
}

/** Yetkinlik kaydını siler. */
function yetkinlik_sil(int $id): bool
{
    $st = db()->prepare(
        'DELETE FROM yetkinlik WHERE yetkinlik_id = :id'
    );

    $st->execute([':id' => $id]);

    return $st->rowCount() > 0;
}

/** Form girdilerini doğrular. */
function yetkinlik_dogrula(array $girdi): array
{
    $hatalar = [];

    $ad = trim((string)($girdi['ad'] ?? ''));
    $kategori = trim((string)($girdi['kategori'] ?? ''));
    $aciklama = trim((string)($girdi['aciklama'] ?? ''));

    if ($ad === '') {
        $hatalar[] = 'Yetkinlik adı boş bırakılamaz.';
    } elseif (mb_strlen($ad) > 100) {
        $hatalar[] = 'Yetkinlik adı en fazla 100 karakter olabilir.';
    }

    if (mb_strlen($kategori) > 50) {
        $hatalar[] = 'Kategori en fazla 50 karakter olabilir.';
    }

    if (mb_strlen($aciklama) > 255) {
        $hatalar[] = 'Açıklama en fazla 255 karakter olabilir.';
    }

    $temiz = [
        'ad'       => $ad,
        'kategori' => $kategori === '' ? null : $kategori,
        'aciklama' => $aciklama === '' ? null : $aciklama,
    ];

    return [$temiz, $hatalar];
}
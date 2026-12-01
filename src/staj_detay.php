<?php
/**
 * Staj detay sayfası için sorgular — P2-10 (Issue #14).
 * Salt okunurdur; tüm sorgular PDO hazırlanmış sorgudur.
 */

require_once __DIR__ . '/db.php';

/**
 * Stajı firma ve sektör bilgisiyle getirir; yoksa null.
 * JOIN: staj -> firma -> sektor
 */
function staj_detay_getir(int $id): ?array
{
    $st = db()->prepare(
        'SELECT s.staj_id, s.baslik, s.aciklama, s.alan, s.baslangic_tarihi, s.bitis_tarihi, s.durum,
                f.firma_id, f.ad AS firma_ad, f.sehir AS firma_sehir, f.web_sitesi AS firma_web,
                sk.ad AS sektor_ad
         FROM staj s
         JOIN firma  f  ON f.firma_id   = s.firma_id
         JOIN sektor sk ON sk.sektor_id = f.sektor_id
         WHERE s.staj_id = :id'
    );
    $st->execute([':id' => $id]);
    $satir = $st->fetch();
    return $satir ?: null;
}

/**
 * Stajın beklediği yetkinlikler ve minimum düzeyleri (en yüksek düzey üstte).
 * JOIN: staj_yetkinlik -> yetkinlik
 */
function staj_beklenen_yetkinlikler(int $id): array
{
    $st = db()->prepare(
        'SELECT y.ad, y.kategori, sy.min_duzey
         FROM staj_yetkinlik sy
         JOIN yetkinlik y ON y.yetkinlik_id = sy.yetkinlik_id
         WHERE sy.staj_id = :id
         ORDER BY sy.min_duzey DESC, y.ad'
    );
    $st->execute([':id' => $id]);
    return $st->fetchAll();
}

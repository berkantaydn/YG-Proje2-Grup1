
<?php
/**
 * Staj filtreleme sorguları — P2-11 (Issue #27).
 * Gereksinim: FR-10.
 *
 * Minimum düzey filtresi seçilen değer ve üzeri (>=)
 * olarak uygulanır.
 * Örneğin SQL ve düzey 3 seçildiğinde SQL için
 * 3, 4 ve 5 isteyen stajlar listelenir.
 *
 * Tüm seçili filtreler AND mantığıyla uygulanır.
 * Kullanıcı verileri hazırlanmış sorgularla işlenir.
 */

require_once __DIR__ . '/db.php';

function staj_filtrele(
    ?int $yetkinlik_id = null,
    ?string $alan = null,
    ?int $firma_id = null,
    ?int $sektor_id = null,
    ?int $min_duzey = null
): array
{
    $sql = 'SELECT s.staj_id, s.baslik, s.alan,
                   s.durum, f.ad AS firma_ad,
                   sk.ad AS sektor_ad
            FROM staj s
            JOIN firma f ON f.firma_id = s.firma_id
            JOIN sektor sk ON sk.sektor_id = f.sektor_id';

    $kosullar = [];
    $parametreler = [];

    // Alan filtresi
    if ($alan !== null && $alan !== '') {
        $kosullar[] = 's.alan = :alan';
        $parametreler[':alan'] = $alan;
    }

    // Firma filtresi
    if ($firma_id !== null) {
        $kosullar[] = 's.firma_id = :firma_id';
        $parametreler[':firma_id'] = $firma_id;
    }

    // Sektör filtresi
    if ($sektor_id !== null) {
        $kosullar[] = 'f.sektor_id = :sektor_id';
        $parametreler[':sektor_id'] = $sektor_id;
    }

    // Yetkinlik ve minimum düzey filtresi
    if ($yetkinlik_id !== null || $min_duzey !== null) {

        $alt_sorgu = 'SELECT 1
                      FROM staj_yetkinlik sy
                      JOIN yetkinlik y
                        ON y.yetkinlik_id = sy.yetkinlik_id
                      WHERE sy.staj_id = s.staj_id';

        if ($yetkinlik_id !== null) {
            $alt_sorgu .= ' AND sy.yetkinlik_id = :yetkinlik_id';
            $parametreler[':yetkinlik_id'] = $yetkinlik_id;
        }

        if ($min_duzey !== null) {
            $alt_sorgu .= ' AND sy.min_duzey >= :min_duzey';
            $parametreler[':min_duzey'] = $min_duzey;
        }

        $kosullar[] = 'EXISTS (' . $alt_sorgu . ')';
    }

    // Seçilen filtreleri birleştir
    if (count($kosullar) > 0) {
        $sql .= ' WHERE ' . implode(' AND ', $kosullar);
    }

    $sql .= ' ORDER BY s.baslik ASC, s.staj_id ASC';

    $st = db()->prepare($sql);
    $st->execute($parametreler);

    return $st->fetchAll();
}

<?php
/**
 * Yetkinlik talep raporu — P2-11 (Issue #27).
 * Gereksinim: FR-11.
 *
 * Yetkinlikleri talep eden farklı staj sayısına göre
 * azalan sırada listeler. Eşitlikte ada göre sıralar.
 */

require_once __DIR__ . '/db.php';

function yetkinlik_talep_raporu(): array
{
    $sql = 'SELECT
                y.yetkinlik_id,
                y.ad,
                y.kategori,
                COUNT(DISTINCT sy.staj_id) AS staj_sayisi
            FROM yetkinlik y
            LEFT JOIN staj_yetkinlik sy
                ON sy.yetkinlik_id = y.yetkinlik_id
            GROUP BY
                y.yetkinlik_id,
                y.ad,
                y.kategori
            ORDER BY
                staj_sayisi DESC,
                y.ad ASC';

    $st = db()->prepare($sql);
    $st->execute();

    return $st->fetchAll();
}
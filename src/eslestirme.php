<?php
/**
 * Yetkinlik eşleştirme ve boşluk raporları — P2-12.
 *
 *  FR-09  Öğrenci – staj boşluk analizi        (public/eslestirme.php)
 *  FR-13  Öğrenci – sektör karşılaştırması     (public/sektor-karsilastirma.php)
 *  FR-12  Staj için öğrenci boşlukları raporu  (public/bosluk-raporu.php)
 *
 * Durum tanımları (FR-09):
 *   karsilanan : öğrencinin düzeyi >= stajın minimum düzeyi
 *   yetersiz   : öğrencide kayıt var ama düzeyi minimumun altında
 *   bulunmayan : öğrencide o yetkinlik için hiç kayıt yok
 *
 * Tüm sorgular PDO hazırlanmış sorgudur; kullanıcı verisi SQL metnine eklenmez.
 */

require_once __DIR__ . '/db.php';

const ESLESTIRME_DURUMLAR = [
    'karsilanan' => 'Karşılanan',
    'yetersiz'   => 'Yetersiz',
    'bulunmayan' => 'Bulunmayan',
];

/** Öğrenci düzeyi ve istenen minimum düzeyden durumu hesaplar. */
function bosluk_durumu(?int $ogrenciDuzey, int $minDuzey): string
{
    if ($ogrenciDuzey === null) {
        return 'bulunmayan';
    }
    return $ogrenciDuzey >= $minDuzey ? 'karsilanan' : 'yetersiz';
}

/** Durum için renkli etiket (HTML). */
function durum_rozeti(string $durum): string
{
    $etiket = ESLESTIRME_DURUMLAR[$durum] ?? $durum;
    return '<span class="rozet ' . e($durum) . '">' . e($etiket) . '</span>';
}

/** Rozetler ve tablo için ortak stil (sayfaların içine yazılır). */
function eslestirme_stil(): string
{
    return <<<'CSS'
<style>
    .rozet { display: inline-block; padding: 2px 10px; border-radius: 10px; font-size: 13px; font-weight: bold; }
    .rozet.karsilanan { background: #d1e7dd; color: #0f5132; }
    .rozet.yetersiz   { background: #fff3cd; color: #664d03; }
    .rozet.bulunmayan { background: #f8d7da; color: #842029; }
    .filtre { background: #fff; border: 1px solid #d5d9e0; border-radius: 6px; padding: 8px 16px 16px; margin: 16px 0; }
    .filtre .satir-alan { display: flex; flex-wrap: wrap; gap: 16px; align-items: flex-end; }
    .filtre .satir-alan > div { flex: 1; min-width: 220px; }
    .ozet { display: flex; gap: 12px; flex-wrap: wrap; margin: 12px 0; }
    .ozet span { background: #fff; border: 1px solid #d5d9e0; border-radius: 6px; padding: 8px 14px; }
    .not { font-size: 13px; color: #666; }
    td.sayi { text-align: center; }
</style>
CSS;
}

/** Açılır liste: öğrenciler (öğrenci no ile). */
function eslestirme_ogrenciler(): array
{
    return db()->query(
        'SELECT ogrenci_id, ogrenci_no, ad, soyad FROM ogrenci ORDER BY soyad, ad'
    )->fetchAll();
}

/** Açılır liste: stajlar (firma adıyla). */
function eslestirme_stajlar(): array
{
    return db()->query(
        'SELECT s.staj_id, s.baslik, s.durum, f.ad AS firma_ad
         FROM staj s
         JOIN firma f ON f.firma_id = s.firma_id
         ORDER BY f.ad, s.baslik'
    )->fetchAll();
}

/** Açılır liste: sektörler. */
function eslestirme_sektorler(): array
{
    return db()->query('SELECT sektor_id, ad FROM sektor ORDER BY ad')->fetchAll();
}

/** Tek öğrenci; yoksa null. */
function eslestirme_ogrenci_getir(int $id): ?array
{
    $st = db()->prepare(
        'SELECT ogrenci_id, ogrenci_no, ad, soyad, bolum, sinif FROM ogrenci WHERE ogrenci_id = :id'
    );
    $st->execute([':id' => $id]);
    return $st->fetch() ?: null;
}

/** Tek staj (firma adıyla); yoksa null. */
function eslestirme_staj_getir(int $id): ?array
{
    $st = db()->prepare(
        'SELECT s.staj_id, s.baslik, s.durum, f.ad AS firma_ad
         FROM staj s JOIN firma f ON f.firma_id = s.firma_id
         WHERE s.staj_id = :id'
    );
    $st->execute([':id' => $id]);
    return $st->fetch() ?: null;
}

/** Tek sektör; yoksa null. */
function eslestirme_sektor_getir(int $id): ?array
{
    $st = db()->prepare('SELECT sektor_id, ad FROM sektor WHERE sektor_id = :id');
    $st->execute([':id' => $id]);
    return $st->fetch() ?: null;
}

/**
 * FR-09: Bir öğrencinin bir stajın beklentilerini karşılama durumu.
 * Her beklenen yetkinlik için bir satır döner; staj beklenti tanımlamadıysa boş dizi.
 * JOIN: staj_yetkinlik -> yetkinlik, LEFT JOIN ogrenci_yetkinlik (öğrencide kayıt yoksa NULL)
 *
 * @return array<int, array{ad:string,kategori:?string,min_duzey:int,ogrenci_duzey:?int,durum:string}>
 */
function bosluk_analizi(int $ogrenciId, int $stajId): array
{
    $st = db()->prepare(
        'SELECT y.ad, y.kategori, sy.min_duzey, oy.duzey AS ogrenci_duzey
         FROM staj_yetkinlik sy
         JOIN yetkinlik y ON y.yetkinlik_id = sy.yetkinlik_id
         LEFT JOIN ogrenci_yetkinlik oy
                ON oy.yetkinlik_id = sy.yetkinlik_id AND oy.ogrenci_id = :ogrenci
         WHERE sy.staj_id = :staj
         ORDER BY sy.min_duzey DESC, y.ad'
    );
    $st->execute([':ogrenci' => $ogrenciId, ':staj' => $stajId]);

    $satirlar = [];
    foreach ($st->fetchAll() as $s) {
        $ogr = $s['ogrenci_duzey'] === null ? null : (int)$s['ogrenci_duzey'];
        $s['min_duzey']     = (int)$s['min_duzey'];
        $s['ogrenci_duzey'] = $ogr;
        $s['durum']         = bosluk_durumu($ogr, $s['min_duzey']);
        $satirlar[] = $s;
    }
    return $satirlar;
}

/** Satırlardaki durumları sayar: ['karsilanan'=>n,'yetersiz'=>n,'bulunmayan'=>n]. */
function durum_sayilari(array $satirlar): array
{
    $say = array_fill_keys(array_keys(ESLESTIRME_DURUMLAR), 0);
    foreach ($satirlar as $s) {
        $say[$s['durum']]++;
    }
    return $say;
}

/**
 * FR-13: Seçilen sektördeki tüm stajların talep ettiği yetkinlikler, öğrencinin
 * düzeyiyle karşılaştırılır. Sektör beklentisi = o yetkinlik için en yüksek minimum düzey.
 * (Açık ve kapalı bütün stajlar hesaba katılır.)
 * JOIN: staj_yetkinlik -> staj -> firma -> yetkinlik, LEFT JOIN ogrenci_yetkinlik
 *
 * @return array<int, array{ad:string,kategori:?string,talep:int,beklenti:int,ogrenci_duzey:?int,durum:string}>
 */
function sektor_karsilastirma(int $ogrenciId, int $sektorId): array
{
    $st = db()->prepare(
        'SELECT y.ad, y.kategori,
                COUNT(DISTINCT sy.staj_id) AS talep,
                MAX(sy.min_duzey)          AS beklenti,
                oy.duzey                   AS ogrenci_duzey
         FROM staj_yetkinlik sy
         JOIN staj  s ON s.staj_id   = sy.staj_id
         JOIN firma f ON f.firma_id  = s.firma_id
         JOIN yetkinlik y ON y.yetkinlik_id = sy.yetkinlik_id
         LEFT JOIN ogrenci_yetkinlik oy
                ON oy.yetkinlik_id = y.yetkinlik_id AND oy.ogrenci_id = :ogrenci
         WHERE f.sektor_id = :sektor
         GROUP BY y.yetkinlik_id, y.ad, y.kategori, oy.duzey
         ORDER BY talep DESC, y.ad'
    );
    $st->execute([':ogrenci' => $ogrenciId, ':sektor' => $sektorId]);

    $satirlar = [];
    foreach ($st->fetchAll() as $s) {
        $ogr = $s['ogrenci_duzey'] === null ? null : (int)$s['ogrenci_duzey'];
        $s['talep']         = (int)$s['talep'];
        $s['beklenti']      = (int)$s['beklenti'];
        $s['ogrenci_duzey'] = $ogr;
        $s['durum']         = bosluk_durumu($ogr, $s['beklenti']);
        $satirlar[] = $s;
    }
    return $satirlar;
}

/**
 * FR-12: Seçilen staj için, her beklenen yetkinlikte eksiği olan öğrenciler.
 * Her beklenen yetkinlik için (eksiği olan öğrenci yoksa da) bir grup döner.
 * JOIN: staj_yetkinlik -> yetkinlik, CROSS JOIN ogrenci, LEFT JOIN ogrenci_yetkinlik
 *
 * @return array<int, array{ad:string,min_duzey:int,eksikler:array,eksik_sayisi:int}>
 */
function staj_bosluk_raporu(int $stajId): array
{
    $st = db()->prepare(
        'SELECT sy.yetkinlik_id, y.ad, sy.min_duzey
         FROM staj_yetkinlik sy
         JOIN yetkinlik y ON y.yetkinlik_id = sy.yetkinlik_id
         WHERE sy.staj_id = :staj
         ORDER BY sy.min_duzey DESC, y.ad'
    );
    $st->execute([':staj' => $stajId]);

    $gruplar = [];
    foreach ($st->fetchAll() as $s) {
        $gruplar[(int)$s['yetkinlik_id']] = [
            'ad'           => $s['ad'],
            'min_duzey'    => (int)$s['min_duzey'],
            'eksikler'     => [],
            'eksik_sayisi' => 0,
        ];
    }
    if (count($gruplar) === 0) {
        return [];
    }

    $st = db()->prepare(
        'SELECT sy.yetkinlik_id, o.ogrenci_id, o.ogrenci_no, o.ad, o.soyad, oy.duzey
         FROM staj_yetkinlik sy
         CROSS JOIN ogrenci o
         LEFT JOIN ogrenci_yetkinlik oy
                ON oy.ogrenci_id = o.ogrenci_id AND oy.yetkinlik_id = sy.yetkinlik_id
         WHERE sy.staj_id = :staj
           AND (oy.duzey IS NULL OR oy.duzey < sy.min_duzey)
         ORDER BY o.soyad, o.ad, o.ogrenci_no'
    );
    $st->execute([':staj' => $stajId]);

    foreach ($st->fetchAll() as $s) {
        $ogr = $s['duzey'] === null ? null : (int)$s['duzey'];
        $g = &$gruplar[(int)$s['yetkinlik_id']];
        $g['eksikler'][] = [
            'ogrenci_id' => (int)$s['ogrenci_id'],
            'ogrenci_no' => $s['ogrenci_no'],
            'ad_soyad'   => $s['ad'] . ' ' . $s['soyad'],
            'duzey'      => $ogr,
            'durum'      => bosluk_durumu($ogr, $g['min_duzey']),
        ];
        $g['eksik_sayisi']++;
        unset($g);
    }
    return array_values($gruplar);
}

/** GET parametresini pozitif tam sayıya çevirir; boşsa null, geçersizse false. */
function eslestirme_id(string $anahtar): int|false|null
{
    $ham = trim((string)($_GET[$anahtar] ?? ''));
    if ($ham === '') {
        return null;
    }
    $id = filter_var($ham, FILTER_VALIDATE_INT);
    return ($id === false || $id < 1) ? false : $id;
}

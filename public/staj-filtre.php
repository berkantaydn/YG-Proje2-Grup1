
<?php
/**
 * Staj filtreleme ekranı — P2-11 (Issue #27).
 * Gereksinim: FR-10.
 */

require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/staj.php';
require_once __DIR__ . '/../src/staj_filtre.php';

// Adres parametrelerini doğrula.
function filtre_tamsayi(string $ad, ?int $max = null): ?int
{
    $deger = $_GET[$ad] ?? '';

    if ($deger === '') {
        return null;
    }

    $sonuc = filter_var($deger, FILTER_VALIDATE_INT);

    if ($sonuc === false || $sonuc < 1 ||
        ($max !== null && $sonuc > $max)) {
        throw new InvalidArgumentException(
            'Geçersiz filtre değeri.'
        );
    }

    return $sonuc;
}

$yetkinlik_id = null;
$firma_id = null;
$sektor_id = null;
$min_duzey = null;
$alan = null;

$yetkinlikler = [];
$firmalar = [];
$sektorler = [];
$alanlar = [];
$stajlar = [];
$hata = null;

try {
    $yetkinlik_id = filtre_tamsayi('yetkinlik_id');
    $firma_id = filtre_tamsayi('firma_id');
    $sektor_id = filtre_tamsayi('sektor_id');
    $min_duzey = filtre_tamsayi('min_duzey', 5);

    $alan = filter_var(
        $_GET['alan'] ?? '',
        FILTER_UNSAFE_RAW,
        FILTER_REQUIRE_SCALAR
    );

    if (!is_string($alan)) {
        throw new InvalidArgumentException('Geçersiz alan.');
    }

    $alan = trim($alan);

    // Filtre seçeneklerini veritabanından getir.
    $st = db()->prepare(
        'SELECT yetkinlik_id, ad FROM yetkinlik ORDER BY ad'
    );
    $st->execute();
    $yetkinlikler = $st->fetchAll();

    $st = db()->prepare(
        'SELECT firma_id, ad FROM firma ORDER BY ad'
    );
    $st->execute();
    $firmalar = $st->fetchAll();

    $st = db()->prepare(
        'SELECT sektor_id, ad FROM sektor ORDER BY ad'
    );
    $st->execute();
    $sektorler = $st->fetchAll();

    $st = db()->prepare(
        "SELECT DISTINCT alan FROM staj
         WHERE alan IS NOT NULL AND alan <> ''
         ORDER BY alan"
    );
    $st->execute();
    $alanlar = $st->fetchAll();

    // Alanın geçerli seçeneklerden biri olduğunu doğrula.
    if ($alan !== '' &&
        !in_array($alan, array_column($alanlar, 'alan'), true)) {
        throw new InvalidArgumentException('Geçersiz alan.');
    }

    // Seçilen filtreleri uygula.
    $stajlar = staj_filtrele(
        $yetkinlik_id,
        $alan,
        $firma_id,
        $sektor_id,
        $min_duzey
    );

} catch (InvalidArgumentException $ex) {
    $hata = $ex->getMessage();
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

sayfa_basi('Staj filtreleme');
?>

<style>
    .filtre-form {
        background: #fff;
        border: 1px solid #d5d9e0;
        border-radius: 6px;
        padding: 16px;
        margin-bottom: 20px;
    }

    .filtre-alanlari {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
    }

    .filtre-alanlari label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .filtre-alanlari select {
        width: 100%;
        padding: 8px;
        box-sizing: border-box;
    }

    .filtre-butonlari {
        margin-top: 16px;
    }
</style>

<p><a href="staj.php">← Stajlar</a></p>

<h1>Staj filtreleme</h1>

<form method="get" action="staj-filtre.php" class="filtre-form">

    <div class="filtre-alanlari">

        <div>
            <label for="yetkinlik_id">Teknoloji / Yetkinlik</label>
            <select name="yetkinlik_id" id="yetkinlik_id">
                <option value="">Tümü</option>

                <?php foreach ($yetkinlikler as $y): ?>
                    <option value="<?= (int)$y['yetkinlik_id'] ?>"
                        <?= $yetkinlik_id === (int)$y['yetkinlik_id']
                            ? 'selected' : '' ?>>
                        <?= e($y['ad']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="alan">Alan</label>
            <select name="alan" id="alan">
                <option value="">Tümü</option>

                <?php foreach ($alanlar as $a): ?>
                    <option value="<?= e($a['alan']) ?>"
                        <?= $alan === $a['alan'] ? 'selected' : '' ?>>
                        <?= e($a['alan']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="firma_id">Firma</label>
            <select name="firma_id" id="firma_id">
                <option value="">Tümü</option>

                <?php foreach ($firmalar as $f): ?>
                    <option value="<?= (int)$f['firma_id'] ?>"
                        <?= $firma_id === (int)$f['firma_id']
                            ? 'selected' : '' ?>>
                        <?= e($f['ad']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="sektor_id">Sektör</label>
            <select name="sektor_id" id="sektor_id">
                <option value="">Tümü</option>

                <?php foreach ($sektorler as $sk): ?>
                    <option value="<?= (int)$sk['sektor_id'] ?>"
                        <?= $sektor_id === (int)$sk['sektor_id']
                            ? 'selected' : '' ?>>
                        <?= e($sk['ad']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="min_duzey">Minimum düzey (en az)</label>
            <select name="min_duzey" id="min_duzey">
                <option value="">Tümü</option>

                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <option value="<?= $i ?>"
                        <?= $min_duzey === $i ? 'selected' : '' ?>>
                        <?= $i ?> ve üzeri
                    </option>
                <?php endfor; ?>
            </select>
        </div>

    </div>

    <div class="filtre-butonlari">
        <button type="submit">Filtrele</button>
        <a href="staj-filtre.php">Filtreleri temizle</a>
    </div>

</form>

<?php if ($hata !== null): ?>

    <div class="mesaj hata"><?= e($hata) ?></div>

<?php elseif (count($stajlar) === 0): ?>

    <p>Sonuç bulunamadı.</p>

<?php else: ?>

    <p><?= count($stajlar) ?> staj bulundu.</p>

    <table>
        <thead>
            <tr>
                <th>Staj</th>
                <th>Firma</th>
                <th>Sektör</th>
                <th>Alan</th>
                <th>Durum</th>
                <th>İşlem</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($stajlar as $s): ?>
                <tr>
                    <td><?= e($s['baslik']) ?></td>
                    <td><?= e($s['firma_ad']) ?></td>
                    <td><?= e($s['sektor_ad']) ?></td>
                    <td><?= e($s['alan'] ?? '—') ?></td>
                    <td>
                        <?= e(STAJ_DURUMLARI[$s['durum']]
                            ?? $s['durum']) ?>
                    </td>
                    <td>
                        <a href="staj-detay.php?id=<?= (int)$s['staj_id'] ?>">
                            Detay
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>

<?php sayfa_sonu(); ?>

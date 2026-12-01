<?php
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/firma.php';

// ?id=5 ile açılırsa düzenleme, yoksa yeni kayıt
$id = filter_var($_GET['id'] ?? $_POST['firma_id'] ?? '', FILTER_VALIDATE_INT);
$duzenleme = ($id !== false && $id > 0);

$alanlar = ['ad', 'sektor_id', 'sehir', 'web_sitesi'];
$degerler = array_fill_keys($alanlar, '');
$hatalar = [];
$sektorler = [];

try {
    $sektorler = firma_sektor_secenekleri();

    // Düzenlenecek kayıt hâlâ var mı? (Başka sekmede silinmiş olabilir.)
    if ($duzenleme) {
        $kayit = firma_getir($id);
        if ($kayit === null) {
            mesaj_ayarla('hata', 'Firma kaydı bulunamadı; silinmiş olabilir.');
            yonlendir('firma.php');
        }
        foreach ($alanlar as $a) {
            $degerler[$a] = (string)($kayit[$a] ?? '');
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach ($alanlar as $a) {
            $degerler[$a] = trim((string)($_POST[$a] ?? ''));
        }
        [$temiz, $hatalar] = firma_dogrula($_POST);

        if (count($hatalar) === 0) {
            if ($duzenleme) {
                firma_guncelle($id, $temiz);
                mesaj_ayarla('basari', 'Firma güncellendi.');
            } else {
                firma_ekle($temiz);
                mesaj_ayarla('basari', 'Firma eklendi.');
            }
            yonlendir('firma.php');
        }
    }
} catch (PDOException $ex) {
    // Aynı adla ikinci firma: UNIQUE (uq_firma_ad) ihlali, hata 1062
    if ((int)($ex->errorInfo[1] ?? 0) === 1062) {
        $hatalar[] = '"' . $degerler['ad'] . '" adıyla kayıtlı bir firma zaten var. Farklı bir ad girin.';
    } else {
        $hatalar[] = veritabani_hata_mesaji($ex);
    }
}

sayfa_basi($duzenleme ? 'Firma düzenle' : 'Yeni firma');
?>
<h1><?= $duzenleme ? 'Firma düzenle' : 'Yeni firma' ?></h1>

<?php if (count($hatalar) > 0): ?>
    <div class="mesaj hata">
        <?php foreach ($hatalar as $h): ?>
            <div><?= e($h) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (count($sektorler) === 0): ?>
    <div class="mesaj hata">Firma eklemek için önce bir sektör eklemelisiniz.
        <a href="sektor.php">Sektörler sayfasına git</a></div>
<?php else: ?>
<form method="post" action="firma-form.php<?= $duzenleme ? '?id=' . (int)$id : '' ?>">
    <?php if ($duzenleme): ?>
        <input type="hidden" name="firma_id" value="<?= (int)$id ?>">
    <?php endif; ?>

    <label for="ad">Firma adı *</label>
    <input type="text" id="ad" name="ad" maxlength="150" value="<?= e($degerler['ad']) ?>">

    <label for="sektor_id">Sektör *</label>
    <select id="sektor_id" name="sektor_id">
        <option value="">— Sektör seçin —</option>
        <?php foreach ($sektorler as $s): ?>
            <option value="<?= (int)$s['sektor_id'] ?>"
                <?= (string)$s['sektor_id'] === $degerler['sektor_id'] ? 'selected' : '' ?>>
                <?= e($s['ad']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="sehir">Şehir</label>
    <input type="text" id="sehir" name="sehir" maxlength="80" value="<?= e($degerler['sehir']) ?>">

    <label for="web_sitesi">Web sitesi (ör. https://www.ornek.example)</label>
    <input type="text" id="web_sitesi" name="web_sitesi" maxlength="200" value="<?= e($degerler['web_sitesi']) ?>">

    <p>
        <button class="dugme" type="submit">Kaydet</button>
        <a class="dugme ikincil" href="firma.php">İptal</a>
    </p>
</form>
<?php endif; ?>
<?php sayfa_sonu();

<?php
/**
 * Sektör ekleme / düzenleme — P2-10, Issue #29.
 * ?id=3 ile açılırsa düzenleme, yoksa yeni kayıt.
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/sektor.php';

$id = filter_var($_GET['id'] ?? $_POST['sektor_id'] ?? '', FILTER_VALIDATE_INT);
$duzenleme = ($id !== false && $id > 0);

$alanlar = ['ad', 'aciklama'];
$degerler = array_fill_keys($alanlar, '');
$hatalar = [];

try {
    // Düzenlenecek kayıt hâlâ var mı? (Başka sekmede silinmiş olabilir.)
    if ($duzenleme) {
        $kayit = sektor_getir($id);
        if ($kayit === null) {
            mesaj_ayarla('hata', 'Sektör kaydı bulunamadı; silinmiş olabilir.');
            yonlendir('sektor.php');
        }
        foreach ($alanlar as $a) {
            $degerler[$a] = (string)($kayit[$a] ?? '');
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach ($alanlar as $a) {
            $degerler[$a] = trim((string)($_POST[$a] ?? ''));
        }
        [$temiz, $hatalar] = sektor_dogrula($_POST);

        if (count($hatalar) === 0) {
            if ($duzenleme) {
                sektor_guncelle($id, $temiz);
                mesaj_ayarla('basari', 'Sektör güncellendi.');
            } else {
                sektor_ekle($temiz);
                mesaj_ayarla('basari', 'Sektör eklendi.');
            }
            yonlendir('sektor.php');
        }
    }
} catch (PDOException $ex) {
    // Aynı adla ikinci sektör: UNIQUE (uq_sektor_ad) ihlali, hata 1062
    if ((int)($ex->errorInfo[1] ?? 0) === 1062) {
        $hatalar[] = '"' . $degerler['ad'] . '" adıyla kayıtlı bir sektör zaten var. Farklı bir ad girin.';
    } else {
        $hatalar[] = veritabani_hata_mesaji($ex);
    }
}

sayfa_basi($duzenleme ? 'Sektör düzenle' : 'Yeni sektör');
?>
<h1><?= $duzenleme ? 'Sektör düzenle' : 'Yeni sektör' ?></h1>

<?php if (count($hatalar) > 0): ?>
    <div class="mesaj hata">
        <?php foreach ($hatalar as $h): ?>
            <div><?= e($h) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" action="sektor-form.php<?= $duzenleme ? '?id=' . (int)$id : '' ?>">
    <?php if ($duzenleme): ?>
        <input type="hidden" name="sektor_id" value="<?= (int)$id ?>">
    <?php endif; ?>

    <label for="ad">Sektör adı *</label>
    <input type="text" id="ad" name="ad" maxlength="100" value="<?= e($degerler['ad']) ?>">

    <label for="aciklama">Açıklama</label>
    <textarea id="aciklama" name="aciklama" maxlength="255" rows="3"><?= e($degerler['aciklama']) ?></textarea>

    <p>
        <button class="dugme" type="submit">Kaydet</button>
        <a class="dugme ikincil" href="sektor.php">İptal</a>
    </p>
</form>
<?php sayfa_sonu();

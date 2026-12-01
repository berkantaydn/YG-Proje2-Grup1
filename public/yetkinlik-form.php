<?php
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/yetkinlik.php';

// Düzenleme veya yeni kayıt kontrolü
$id = filter_var(
    $_GET['id'] ?? $_POST['yetkinlik_id'] ?? '',
    FILTER_VALIDATE_INT
);

$duzenleme = ($id !== false && $id > 0);

$alanlar = ['ad', 'kategori', 'aciklama'];
$degerler = array_fill_keys($alanlar, '');
$hatalar = [];

try {
    if ($duzenleme) {
        $kayit = yetkinlik_getir($id);

        if ($kayit === null) {
            mesaj_ayarla('hata', 'Yetkinlik kaydı bulunamadı.');
            yonlendir('yetkinlik.php');
        }

        foreach ($alanlar as $a) {
            $degerler[$a] = (string)($kayit[$a] ?? '');
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach ($alanlar as $a) {
            $degerler[$a] = trim((string)($_POST[$a] ?? ''));
        }

        [$temiz, $hatalar] = yetkinlik_dogrula($_POST);

        if (count($hatalar) === 0) {
            if ($duzenleme) {
                yetkinlik_guncelle($id, $temiz);
                mesaj_ayarla('basari', 'Yetkinlik güncellendi.');
            } else {
                yetkinlik_ekle($temiz);
                mesaj_ayarla('basari', 'Yetkinlik eklendi.');
            }

            yonlendir('yetkinlik.php');
        }
    }

} catch (PDOException $ex) {
    $hatalar[] = veritabani_hata_mesaji($ex);
}

sayfa_basi($duzenleme ? 'Yetkinlik düzenle' : 'Yeni yetkinlik');
?>

<h1><?= $duzenleme ? 'Yetkinlik düzenle' : 'Yeni yetkinlik' ?></h1>

<?php if (count($hatalar) > 0): ?>
    <div class="mesaj hata">
        <?php foreach ($hatalar as $h): ?>
            <div><?= e($h) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post"
      action="yetkinlik-form.php<?= $duzenleme ? '?id=' . (int)$id : '' ?>">

    <?php if ($duzenleme): ?>
        <input type="hidden"
               name="yetkinlik_id"
               value="<?= (int)$id ?>">
    <?php endif; ?>

    <label for="ad">Yetkinlik adı *</label>
    <input type="text"
           id="ad"
           name="ad"
           maxlength="100"
           value="<?= e($degerler['ad']) ?>">

    <label for="kategori">Kategori</label>
    <input type="text"
           id="kategori"
           name="kategori"
           maxlength="50"
           value="<?= e($degerler['kategori']) ?>">

    <label for="aciklama">Açıklama</label>
    <textarea id="aciklama"
              name="aciklama"
              rows="4"
              maxlength="255"><?= e($degerler['aciklama']) ?></textarea>

    <p>
        <button class="dugme" type="submit">Kaydet</button>
        <a class="dugme ikincil" href="yetkinlik.php">İptal</a>
    </p>

</form>

<?php sayfa_sonu(); ?>
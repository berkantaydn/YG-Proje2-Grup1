<?php
/**
 * Ana sayfa — P2-10 (Issue #14).
 * Projeyi kısaca tanıtır ve her bölüme kayıt sayısıyla birlikte bağlantı verir.
 * Henüz yazılmamış bir bölümün sayfası yoksa kırık bağlantı yerine "Hazırlanıyor" gösterilir.
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/db.php';

// Bölümler: sayfa dosyası => [başlık, tablo, açıklama]
// Tablo adları sabittir; kullanıcıdan gelmez.
$bolumler = [
    'ogrenci.php'   => ['Öğrenciler',   'ogrenci',   'Öğrenci profilleri ve sahip oldukları yetkinlikler (1–5 düzey).'],
    'yetkinlik.php' => ['Yetkinlikler', 'yetkinlik', 'Ortak teknoloji ve yetkinlik sözlüğü (SQL, PHP, Git...).'],
    'sektor.php'    => ['Sektörler',    'sektor',    'Firmaların bağlı olduğu sektörler.'],
    'firma.php'     => ['Firmalar',     'firma',     'Staj veren firmalar; her firma bir sektöre bağlıdır.'],
    'staj.php'      => ['Stajlar',      'staj',      'Firmaların açtığı staj pozisyonları ve bekledikleri yetkinlikler.'],
];

$sayilar = [];
$hata = null;
try {
    foreach ($bolumler as [, $tablo]) {
        $sayilar[$tablo] = (int)db()->query("SELECT COUNT(*) FROM {$tablo}")->fetchColumn();
    }
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

sayfa_basi('Ana sayfa');
?>
<style>
    .giris { font-size: 16px; line-height: 1.5; }
    .kartlar { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; margin: 20px 0; }
    .kart { background: #fff; border: 1px solid #d5d9e0; border-radius: 6px; padding: 16px; display: flex; flex-direction: column; }
    .kart h2 { margin: 0 0 6px; font-size: 18px; }
    .kart p { margin: 0 0 12px; color: #444; flex: 1; }
    .kart .sayi { font-size: 28px; font-weight: bold; color: #1f3a5f; margin-bottom: 10px; }
    .kart .sayi small { font-size: 13px; font-weight: normal; color: #666; }
    .hazirlaniyor { color: #6c757d; font-style: italic; }
    .alt-not { font-size: 13px; color: #666; }
</style>

<h1>Staj ve Sektör Yetkinlik Haritası</h1>

<p class="giris">
    Bu uygulama, öğrencilerin yetkinliklerini firmaların staj pozisyonlarında beklediği
    yetkinliklerle karşılaştırır. Öğrenciler hangi alanlarda yeterli, hangilerinde eksik
    olduklarını görebilir; staj koordinatörleri ise öğrencilerin güçlü ve zayıf yönlerini
    toplu olarak izleyebilir.
</p>

<?php if ($hata): ?>
    <div class="mesaj hata">
        <?= e($hata) ?>
        Kurulumu kontrol etmek için <a href="baglanti-testi.php">bağlantı testi</a> sayfasını açın.
    </div>
<?php endif; ?>

<div class="kartlar">
    <?php foreach ($bolumler as $sayfa => [$baslik, $tablo, $aciklama]): ?>
        <?php $hazir = is_file(__DIR__ . '/' . $sayfa); ?>
        <div class="kart">
            <h2><?= e($baslik) ?></h2>
            <?php if (isset($sayilar[$tablo])): ?>
                <div class="sayi"><?= $sayilar[$tablo] ?> <small>kayıt</small></div>
            <?php endif; ?>
            <p><?= e($aciklama) ?></p>
            <?php if ($hazir): ?>
                <a class="dugme" href="<?= e($sayfa) ?>"><?= e($baslik) ?> sayfasına git</a>
            <?php else: ?>
                <span class="hazirlaniyor">Bu bölüm hazırlanıyor.</span>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<p class="alt-not">
    Nasıl kullanılacağını adım adım görmek için proje deposundaki <code>docs/kullanim-akisi.md</code>
    belgesine bakın. Kurulum sorunları için: <a href="baglanti-testi.php">veritabanı bağlantı testi</a>.
</p>
<?php sayfa_sonu();

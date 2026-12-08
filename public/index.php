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

// Ana sayfa bir "ağ haritası" olarak çizilir (Selin Özbay, PR #45): menu_hatlari()'ndaki
// üç hat yatay çizgiler, sayfalar duraklardır. Kayıtlar hattında durağın altında kayıt
// sayısı, diğer hatlarda kısa bir açıklama yazar.
// Ağ haritasındaki atama ve rapor durakları için kısa açıklamalar.
$durakNotu = [
    'staj-yetkinlik.php'       => 'Stajın beklediği düzeyler',
    'ogrenci-yetkinlik.php'    => 'Öğrencinin düzeyleri',
    'eslestirme.php'           => 'Bir öğrenci, bir staj',
    'sektor-karsilastirma.php' => 'Bir öğrenci, bir sektör',
    'bosluk-raporu.php'        => 'Bir stajda kimin eksiği var',
    'staj-filtre.php'          => 'Yetkinliğe ve düzeye göre',
    'talep-raporu.php'         => 'En çok istenen yetkinlikler',
];
$kayitTablosu = [];
foreach ($bolumler as $sayfa => [, $tablo]) {
    $kayitTablosu[$sayfa] = $tablo;
}
$hatAciklamasi = [
    'kayit' => 'Önce temel kayıtlar girilir.',
    'atama' => 'Sonra kimin neyi bildiği, hangi stajın ne beklediği yazılır.',
    'rapor' => 'Raporlar bu iki hattan beslenir.',
];

sayfa_basi('Ana sayfa');
?>

<h1>Staj ve Sektör Yetkinlik Haritası</h1>

<p class="giris">
    Öğrencilerin yetkinliklerini firmaların staj ilanlarında beklenen düzeylerle karşılaştırır:
    kim hangi stajda hazır, kimin neresi eksik, sektörler en çok neyi istiyor.
</p>

<?php if ($hata): ?>
    <div class="mesaj hata">
        <?= e($hata) ?>
        Kurulumu kontrol etmek için <a href="baglanti-testi.php">bağlantı testi</a> sayfasını açın.
    </div>
<?php endif; ?>

<div class="ag">
    <?php $no = 0; foreach (menu_hatlari() as $anahtar => [$hatAdi, $duraklar]): $no++; ?>
        <section class="ag-hat <?= e($anahtar) ?>" aria-label="<?= e($hatAdi) ?>">
            <div class="ag-hat-adi">
                <strong><span class="hat-no"><?= $no ?></span><?= e($hatAdi) ?></strong>
                <span><?= e($hatAciklamasi[$anahtar]) ?></span>
            </div>
            <ol class="ag-duraklar">
                <?php foreach ($duraklar as $sayfa => $etiket): ?>
                    <li>
                        <?php if (is_file(__DIR__ . '/' . $sayfa)): ?>
                            <a href="<?= e($sayfa) ?>">
                                <span class="durak-adi"><?= e($etiket) ?></span>
                                <?php if (isset($kayitTablosu[$sayfa], $sayilar[$kayitTablosu[$sayfa]])): ?>
                                    <span class="durak-sayi"><?= (int)$sayilar[$kayitTablosu[$sayfa]] ?><small>kayıt</small></span>
                                <?php elseif (isset($durakNotu[$sayfa])): ?>
                                    <span class="durak-not"><?= e($durakNotu[$sayfa]) ?></span>
                                <?php endif; ?>
                            </a>
                        <?php else: ?>
                            <span class="hazirlaniyor"><span class="durak-adi"><?= e($etiket) ?></span>
                                <span class="durak-not">Bu bölüm hazırlanıyor.</span></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    <?php endforeach; ?>
</div>

<p class="alt-not">
    Adım adım kullanım: depodaki <code>docs/kullanim-akisi.md</code>.
    Kurulum sorunları için <a href="baglanti-testi.php">veritabanı bağlantı testi</a>.
</p>
<?php sayfa_sonu();

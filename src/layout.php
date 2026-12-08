<?php
/**
 * Ortak sayfa şablonu ve yardımcı fonksiyonlar.
 * Her sayfanın başında:   require_once __DIR__ . '/../src/layout.php';
 * Sayfa içeriği:          sayfa_basi('Başlık');  ... HTML ...  sayfa_sonu();
 *
 * Çıktı HTML'e yazılan her kullanıcı verisi e() ile kaçışlanmalıdır (XSS önlemi).
 *
 * Arayüz (Selin Özbay, PR #45, #49, #52): menünün üç hat olarak çizilmesi
 * (menu_hatlari, aktif_durak), düzey hattı (duzey_hatti), gündüz/gece teması
 * (tema_betigi) ve dar ekranda tabloların karta dönüşmesi (sayfa_sonu).
 * Görünüm kuralları public/css/stil.css'tedir.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** HTML çıktısı için güvenli metin. */
function e(mixed $deger): string
{
    return htmlspecialchars((string)($deger ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Bir sonraki sayfada gösterilecek mesajı kaydeder. $tur: 'basari' veya 'hata' */
function mesaj_ayarla(string $tur, string $metin): void
{
    $_SESSION['mesaj'] = ['tur' => $tur, 'metin' => $metin];
}

/**
 * Düzey hattı: 1–5 düzeyini beş duraklı küçük bir hat olarak çizer (görsel; sayı ayrıca yazılır).
 *   $duzey    dolu durak sayısı (öğrencinin ya da stajın düzeyi; null = kayıt yok)
 *   $beklenen varsa o durak halkayla işaretlenir (stajın beklediği en az düzey);
 *             öğrencinin düzeyi ile beklenen düzey arasındaki duraklar "eksik" (renkli halka) çizilir
 *   $durum    'karsilanan' | 'yetersiz' | 'bulunmayan' | null — dolu durakların rengi
 */
function duzey_hatti(?int $duzey, ?int $beklenen = null, ?string $durum = null): string
{
    $etiket = $duzey === null ? 'Kayıt yok' : "Düzey {$duzey}";
    if ($beklenen !== null) {
        $etiket .= ", beklenen {$beklenen}";
    }
    $sinif = 'dh' . ($durum !== null ? ' dh-' . $durum : '');
    $html = '<span class="' . e($sinif) . '" role="img" aria-label="' . e($etiket . ' (1–5)') . '">';
    // Beş durak çizilir (düzey 1–5). Örnek: öğrenci SQL 2, staj 4 bekliyor →
    //   durak 1–2 "dolu" (öğrencinin düzeyi), durak 3–4 "eksik" (aradaki açık),
    //   durak 4 ayrıca "hedef" (beklenen düzey), durak 5 boş.
    // Sınıf adları sabittir; kullanıcı verisi yalnızca e() ile kaçışlanmış etikete girer.
    for ($k = 1; $k <= 5; $k++) {
        $s = [];
        if ($duzey !== null && $k <= $duzey) { $s[] = 'dolu'; }
        if ($beklenen !== null && $k > (int)$duzey && $k <= $beklenen) { $s[] = 'eksik'; }
        if ($beklenen !== null && $k === $beklenen) { $s[] = 'hedef'; }
        $html .= '<i' . ($s ? ' class="' . implode(' ', $s) . '"' : '') . '></i>';
    }
    return $html . '</span>';
}

/** Başka sayfaya yönlendirir ve çalışmayı bitirir. */
function yonlendir(string $sayfa): void
{
    header('Location: ' . $sayfa);
    exit;
}

/**
 * Menü: üç hat ve durakları. Arayüz bir "hat haritası" gibi çizilir
 * (bkz. public/css/stil.css): her bölüm bir hat, her sayfa bir duraktır.
 */
function menu_hatlari(): array
{
    return [
        'kayit' => ['Kayıtlar', [
            'ogrenci.php'   => 'Öğrenciler',
            'yetkinlik.php' => 'Yetkinlikler',
            'sektor.php'    => 'Sektörler',
            'firma.php'     => 'Firmalar',
            'staj.php'      => 'Stajlar',
        ]],
        'atama' => ['Atamalar', [
            'staj-yetkinlik.php'    => 'Staj beklentileri',
            'ogrenci-yetkinlik.php' => 'Öğrenci yetkinlikleri',
        ]],
        'rapor' => ['Raporlar', [
            'eslestirme.php'           => 'Öğrenci–staj eşleştirme',
            'sektor-karsilastirma.php' => 'Sektör karşılaştırma',
            'bosluk-raporu.php'        => 'Boşluk raporu',
            'staj-filtre.php'          => 'Staj filtre',
            'talep-raporu.php'         => 'Talep raporu',
        ]],
    ];
}

/**
 * Açık sayfanın menüdeki durağını ve hattını bulur.
 * Form, silme ve detay sayfaları ait oldukları listenin durağında sayılır
 * (ör. ogrenci-form.php → ogrenci.php).
 * @return array{0: string, 1: ?string} [durak dosyası, hat anahtarı]
 */
function aktif_durak(string $dosya): array
{
    $hatlar = menu_hatlari();
    // Önce dosyanın kendisi aranır; yoksa "-form", "-sil", "-detay" eki atılarak
    // ait olduğu liste bulunur: firma-form.php → firma.php, staj-detay.php → staj.php.
    $adaylar = [$dosya, preg_replace('/-(form|sil|detay)\.php$/', '.php', $dosya)];
    foreach ($adaylar as $aday) {
        foreach ($hatlar as $anahtar => [, $duraklar]) {
            if (isset($duraklar[$aday])) {
                return [$aday, $anahtar];
            }
        }
    }
    return [$dosya, null];
}

/**
 * Gündüz / gece teması. Sayfa çizilmeden önce çalışır ki açılışta renk sıçraması olmasın.
 * Tercih tarayıcıda (localStorage) saklanır; hiç seçilmemişse işletim sisteminin
 * açık/koyu ayarı kullanılır. Sunucuya hiçbir bilgi gönderilmez.
 */
function tema_betigi(): string
{
    return "<script>(function(){var t;try{t=localStorage.getItem('tema');}catch(e){}"
         . "if(t!=='gece'&&t!=='gunduz'){t=window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches?'gece':'gunduz';}"
         . "document.documentElement.dataset.tema=t;})();</script>";
}

/** Sayfanın üst kısmını (başlık, menü, varsa mesaj) yazar. */
function sayfa_basi(string $baslik): void
{
    header('Content-Type: text/html; charset=UTF-8');

    $hatlar = menu_hatlari();
    [$aktif, $aktifHat] = aktif_durak(basename($_SERVER['SCRIPT_NAME'] ?? ''));
    $hatSirasi = array_flip(array_keys($hatlar));

    // "Kaydedildi / silinemedi" mesajı önceki sayfada oturuma yazılır (mesaj_ayarla),
    // burada bir kez gösterilip silinir; sayfa yenilenince tekrar çıkmaz.
    $mesaj = $_SESSION['mesaj'] ?? null;
    unset($_SESSION['mesaj']);
    ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($baslik) ?> — Staj ve Sektör Yetkinlik Haritası</title>
    <?= tema_betigi() ?>
    <link rel="stylesheet" href="css/stil.css">
</head>
<?php /* body sınıfı sayfanın hattını söyler (hat-kayit / hat-atama / hat-rapor);
         CSS bu sınıfa göre sayfanın rengini seçer. */ ?>
<body class="hat-<?= e($aktifHat ?? 'yok') ?>">
<nav class="ray" aria-label="Ana menü">
    <a class="ray-baslik<?= $aktif === 'index.php' ? ' aktif' : '' ?>" href="index.php">Staj ve Sektör Yetkinlik Haritası</a>
    <button class="tema-dugme" type="button" aria-pressed="false" title="Gündüz ve gece görünümü arasında geçer">
        <span class="gunduz">Gündüz</span><span class="tema-hat" aria-hidden="true"><i></i></span><span class="gece">Gece</span>
    </button>
    <?php foreach ($hatlar as $anahtar => [$hatAdi, $duraklar]): ?>
        <div class="hat hat-<?= e($anahtar) ?>-grup">
            <p class="hat-adi"><span class="hat-no"><?= $hatSirasi[$anahtar] + 1 ?></span><?= e($hatAdi) ?></p>
            <ol>
                <?php foreach ($duraklar as $dosya => $etiket): ?>
                    <li>
                        <?php /* Sayfa dosyası henüz yoksa kırık bağlantı yerine "hazırlanıyor" yazılır (UY-31). */ ?>
                        <?php if (is_file(__DIR__ . '/../public/' . $dosya)): ?>
                            <a href="<?= e($dosya) ?>"<?= $aktif === $dosya ? ' class="aktif" aria-current="page"' : '' ?>><?= e($etiket) ?></a>
                        <?php else: ?>
                            <span class="hazirlaniyor" title="Bu bölüm hazırlanıyor"><?= e($etiket) ?> (hazırlanıyor)</span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    <?php endforeach; ?>
    <p class="ray-alt">Kurulum sorunu mu var? <a href="baglanti-testi.php">Bağlantı testi</a></p>
    <script>
        // Gündüz/gece düğmesi: <html data-tema="..."> değerini değiştirir, seçimi tarayıcıda saklar.
        // aria-pressed: ekran okuyucuya düğmenin açık/kapalı olduğunu söyler.
        (function () {
            var kok = document.documentElement, dugme = document.querySelector('.tema-dugme');
            dugme.setAttribute('aria-pressed', kok.dataset.tema === 'gece');
            dugme.addEventListener('click', function () {
                var yeni = kok.dataset.tema === 'gece' ? 'gunduz' : 'gece';
                kok.dataset.tema = yeni;
                dugme.setAttribute('aria-pressed', yeni === 'gece');
                try { localStorage.setItem('tema', yeni); } catch (e) {}
            });
        })();
    </script>
</nav>
<main>
    <?php if ($aktifHat !== null): ?>
        <p class="hat-tabela"><?= e($hatlar[$aktifHat][0]) ?> hattı</p>
    <?php endif; ?>
    <?php if ($mesaj): ?>
        <div class="mesaj <?= e($mesaj['tur']) ?>"><?= e($mesaj['metin']) ?></div>
    <?php endif; ?>
<?php
}

/** Sayfanın alt kısmını yazar. */
function sayfa_sonu(): void
{
    // Tablo bulunduğu genişliğe sığmazsa satırlar kart olarak gösterilir (public/css/stil.css, "dar").
    // Her hücreye sütun başlığı etiket olarak eklenir; pencere boyutu değişince yeniden ölçülür.
    // Betik çalışmazsa tablo kendi kutusunda yana kaydırılır.
    echo <<<'HTML'
</main>
<script>
(function () {
    var tablolar = [];
    document.querySelectorAll('.tablo > table').forEach(function (t) {
        var basliklar = Array.prototype.map.call(t.querySelectorAll('thead th'), function (th) { return th.textContent.trim(); });
        if (!basliklar.length) { return; }
        t.querySelectorAll('tbody tr').forEach(function (tr) {
            Array.prototype.forEach.call(tr.children, function (td, i) {
                if (basliklar[i]) { td.setAttribute('data-etiket', basliklar[i]); }
            });
        });
        t.classList.add('kartli');
        tablolar.push(t);
    });
    // Her tablo için: kart sınıfını kaldır, tabloyu normal hâliyle ölç;
    // kutusundan genişse ("sığmıyor") kart görünümüne geçir.
    function uyarla() {
        tablolar.forEach(function (t) {
            var kutu = t.parentElement;
            t.classList.remove('dar');
            if (t.scrollWidth > kutu.clientWidth + 1 || kutu.scrollWidth > kutu.clientWidth + 1) { t.classList.add('dar'); }
        });
    }
    var bekle;
    function sonra() { clearTimeout(bekle); bekle = setTimeout(uyarla, 60); }
    uyarla();
    window.addEventListener('resize', sonra);
    window.addEventListener('load', uyarla);
    if (document.fonts && document.fonts.ready) { document.fonts.ready.then(uyarla); }
    if (window.ResizeObserver) { new ResizeObserver(sonra).observe(document.querySelector('main')); }
})();
</script>
</body>
</html>

HTML;
}

<?php
/**
 * Staj detay sayfası — P2-10 (Issue #14).
 * Bir stajın firmasını, sektörünü ve beklediği yetkinlikleri gösterir.
 * Kullanım: staj-detay.php?id=1
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/staj.php';
require_once __DIR__ . '/../src/staj_detay.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    mesaj_ayarla('hata', 'Geçersiz kayıt.');
    yonlendir('staj.php');
}

$staj = null;
$beklenen = [];
$hata = null;
try {
    $staj = staj_detay_getir($id);
    if ($staj === null) {
        mesaj_ayarla('hata', 'Staj kaydı bulunamadı.');
        yonlendir('staj.php');
    }
    $beklenen = staj_beklenen_yetkinlikler($id);
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

sayfa_basi($staj['baslik'] ?? 'Staj detayı');
?>
<style>
    .bilgi { background: #fff; border: 1px solid #d5d9e0; border-radius: 6px; padding: 4px 16px; margin-bottom: 20px; }
    .bilgi dl { display: grid; grid-template-columns: 160px 1fr; gap: 8px 12px; }
    .bilgi dt { font-weight: bold; color: #444; }
    .bilgi dd { margin: 0; }
    .duzey { letter-spacing: 2px; color: #1f3a5f; }
</style>

<p><a href="staj.php">← Stajlar</a></p>

<?php if ($hata): ?>
    <div class="mesaj hata"><?= e($hata) ?></div>
<?php else: ?>
    <h1><?= e($staj['baslik']) ?></h1>

    <div class="bilgi">
        <dl>
            <dt>Firma</dt>       <dd><?= e($staj['firma_ad']) ?></dd>
            <dt>Sektör</dt>      <dd><?= e($staj['sektor_ad']) ?></dd>
            <dt>Şehir</dt>       <dd><?= e($staj['firma_sehir'] ?? '—') ?></dd>
            <dt>Alan</dt>        <dd><?= e($staj['alan'] ?? '—') ?></dd>
            <dt>Tarih aralığı</dt>
            <dd><?= e($staj['baslangic_tarihi'] ?? '—') ?> / <?= e($staj['bitis_tarihi'] ?? '—') ?></dd>
            <dt>Durum</dt>       <dd><?= e(STAJ_DURUMLARI[$staj['durum']] ?? $staj['durum']) ?></dd>
            <dt>Açıklama</dt>    <dd><?= e($staj['aciklama'] ?? '—') ?></dd>
        </dl>
    </div>

    <h2>Beklenen yetkinlikler</h2>
    <p><a class="dugme ikincil" href="staj-yetkinlik.php?staj_id=<?= (int)$staj['staj_id'] ?>">Beklentileri düzenle</a></p>
    <?php if (count($beklenen) === 0): ?>
        <p>Bu staj için henüz beklenen yetkinlik tanımlanmamış.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Yetkinlik</th><th>Kategori</th><th>Minimum düzey (1–5)</th></tr>
            </thead>
            <tbody>
            <?php foreach ($beklenen as $y): ?>
                <tr>
                    <td><?= e($y['ad']) ?></td>
                    <td><?= e($y['kategori'] ?? '—') ?></td>
                    <td>
                        <?= (int)$y['min_duzey'] ?>
                        <span class="duzey" aria-hidden="true"><?= str_repeat('●', (int)$y['min_duzey']) . str_repeat('○', 5 - (int)$y['min_duzey']) ?></span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>
<?php sayfa_sonu();

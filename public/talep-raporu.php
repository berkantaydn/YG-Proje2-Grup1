<?php
/**
 * Yetkinlik talep raporu — P2-11 (Issue #27).
 * Gereksinim: FR-11.
 */

require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/yetkinlik_raporu.php';

$rapor = [];
$hata = null;

try {
    $rapor = yetkinlik_talep_raporu();
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

sayfa_basi('Yetkinlik talep raporu');
?>

<p><a href="staj.php">← Stajlar</a></p>

<h1>Yetkinlik talep raporu</h1>

<p>
    Yetkinlikler, talep eden farklı staj sayısına göre
    azalan sırada listelenmektedir.
    Eşitlik durumunda yetkinlik adına göre sıralanır.
</p>

<?php if ($hata !== null): ?>

    <div class="mesaj hata">
        <?= e($hata) ?>
    </div>

<?php elseif (count($rapor) === 0): ?>

    <p>Sonuç bulunamadı.</p>

<?php else: ?>

    <p><?= count($rapor) ?> yetkinlik listelendi.</p>
    <?php // Çubuk uzunluğu = staj sayısı / en çok istenenin staj sayısı (0–1 arası oran).
          // max(1, ...): rapor boş ya da hepsi 0 olsa bile sıfıra bölme olmaz.
          $enCok = max(1, ...array_map(fn($y) => (int)$y['staj_sayisi'], $rapor)); ?>

    <div class="tablo"><table>
        <thead>
            <tr>
                <th>Sıra</th>
                <th>Yetkinlik</th>
                <th>Kategori</th>
                <th>Talep eden staj sayısı</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($rapor as $i => $y): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($y['ad']) ?></td>
                    <td><?= e($y['kategori'] ?? '—') ?></td>
                    <td class="talep">
                        <span class="talep-sayi"><?= (int)$y['staj_sayisi'] ?></span>
                        <span class="talep-cubuk" aria-hidden="true" style="--oran: <?= round((int)$y['staj_sayisi'] / $enCok, 3) ?>"></span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>

<?php endif; ?>

<?php sayfa_sonu(); ?>
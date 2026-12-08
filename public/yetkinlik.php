<?php
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/yetkinlik.php';

$liste = [];
$hata = null;

try {
    $liste = yetkinlik_listele();
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

sayfa_basi('Yetkinlikler');
?>

<h1>Yetkinlikler</h1>

<p>
    <a class="dugme" href="yetkinlik-form.php">
        + Yeni yetkinlik
    </a>
</p>

<?php if ($hata): ?>
    <div class="mesaj hata"><?= e($hata) ?></div>

<?php elseif (count($liste) === 0): ?>
    <p>Henüz yetkinlik kaydı yok.</p>

<?php else: ?>
    <div class="tablo"><table>
        <thead>
            <tr>
                <th>Yetkinlik adı</th>
                <th>Kategori</th>
                <th>Açıklama</th>
                <th>İşlem</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($liste as $y): ?>
            <tr>
                <td><?= e($y['ad']) ?></td>
                <td><?= e($y['kategori'] ?? '—') ?></td>
                <td><?= e($y['aciklama'] ?? '—') ?></td>
                <td>
                    <a class="dugme ikincil"
                       href="yetkinlik-form.php?id=<?= (int)$y['yetkinlik_id'] ?>">
                        Düzenle
                    </a>

                    <form class="satir" method="post"
                          action="yetkinlik-sil.php"
                          onsubmit="return confirm('Bu yetkinliği silmek istediğinizden emin misiniz?');">

                        <input type="hidden"
                               name="yetkinlik_id"
                               value="<?= (int)$y['yetkinlik_id'] ?>">

                        <button class="dugme tehlike" type="submit">
                            Sil
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>

<?php sayfa_sonu(); ?>
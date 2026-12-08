<?php
/**
 * Stajın beklediği yetkinlikleri yönetir — FR-08.
 * Kullanım: staj-yetkinlik.php?staj_id=1
 * Ekle / minimum düzeyi güncelle / kaldır. Değişiklikler POST ile yapılır; ardından
 * sayfa yeniden açılır (yenileyince işlem tekrarlanmaz).
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/staj.php';
require_once __DIR__ . '/../src/eslestirme.php';
require_once __DIR__ . '/../src/yetkinlik_atama.php';

$stajId = atama_id($_GET['staj_id'] ?? $_POST['staj_id'] ?? '');
$hedef  = $stajId !== null ? 'staj-yetkinlik.php?staj_id=' . $stajId : 'staj-yetkinlik.php';

/* ---- POST: değişiklik işlemleri ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $islem = (string)($_POST['islem'] ?? '');
    $yid   = atama_id($_POST['yetkinlik_id'] ?? '');

    if ($stajId === null) {
        mesaj_ayarla('hata', 'Geçersiz kayıt.');
        yonlendir('staj-yetkinlik.php');
    }

    try {
        if (staj_getir($stajId) === null) {
            mesaj_ayarla('hata', 'Staj kaydı bulunamadı.');
            yonlendir('staj.php');
        }

        if ($yid === null || !in_array($islem, ['ekle', 'guncelle', 'kaldir'], true)) {
            mesaj_ayarla('hata', $islem === 'ekle' ? 'Eklemek için bir yetkinlik seçmelisiniz.' : 'Geçersiz işlem.');
        } elseif ($islem === 'kaldir') {
            if (staj_yetkinlik_kaldir($stajId, $yid)) {
                mesaj_ayarla('basari', 'Yetkinlik beklentisi kaldırıldı.');
            } else {
                mesaj_ayarla('hata', 'Kaldırılacak kayıt bulunamadı.');
            }
        } else {
            [$duzey, $duzeyHata] = atama_duzey_dogrula($_POST['min_duzey'] ?? '');
            if ($duzeyHata !== null) {
                mesaj_ayarla('hata', $duzeyHata);
            } elseif ($islem === 'ekle') {
                staj_yetkinlik_ekle($stajId, $yid, $duzey);
                mesaj_ayarla('basari', 'Yetkinlik beklentisi eklendi.');
            } else {
                if (staj_yetkinlik_guncelle($stajId, $yid, $duzey)) {
                    mesaj_ayarla('basari', 'Minimum düzey güncellendi.');
                } else {
                    mesaj_ayarla('hata', 'Güncellenecek kayıt bulunamadı.');
                }
            }
        }
    } catch (PDOException $ex) {
        mesaj_ayarla('hata', atama_hata_mesaji($ex));
    }
    yonlendir($hedef);
}

/* ---- GET: sayfayı göster ---- */
$stajlar = $staj = null;
$mevcut = $eklenebilir = [];
$hata = null;
try {
    $stajlar = eslestirme_stajlar();
    if ($stajId !== null) {
        $staj = staj_getir($stajId);
        if ($staj === null) {
            mesaj_ayarla('hata', 'Staj kaydı bulunamadı.');
            yonlendir('staj.php');
        }
        $mevcut      = staj_yetkinlikleri($stajId);
        $eklenebilir = staj_eklenebilir_yetkinlikler($stajId);
    } elseif (isset($_GET['staj_id'])) {
        mesaj_ayarla('hata', 'Geçersiz kayıt.');
        yonlendir('staj-yetkinlik.php');
    }
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

sayfa_basi('Staj yetkinlik beklentileri');
echo eslestirme_stil();
?>
<h1>Staj yetkinlik beklentileri</h1>
<p>Bir stajın istediği yetkinlikleri ve her biri için minimum düzeyi (1–5) buradan yönetirsiniz.
   Eşleştirme ve boşluk raporları bu verilere göre çalışır.</p>

<?php if ($hata): ?>
    <div class="mesaj hata"><?= e($hata) ?></div>
<?php endif; ?>

<form class="filtre" method="get" action="staj-yetkinlik.php">
    <div class="satir-alan">
        <div>
            <label for="staj_id">Staj</label>
            <select id="staj_id" name="staj_id">
                <option value="">— Staj seçin —</option>
                <?php foreach ($stajlar ?? [] as $s): ?>
                    <option value="<?= (int)$s['staj_id'] ?>" <?= $stajId === (int)$s['staj_id'] ? 'selected' : '' ?>>
                        <?= e($s['baslik'] . ' — ' . $s['firma_ad']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div><button class="dugme" type="submit">Göster</button></div>
    </div>
</form>

<?php if ($staj !== null): ?>
    <h2><?= e($staj['baslik']) ?></h2>
    <p><a href="staj-detay.php?id=<?= (int)$staj['staj_id'] ?>">Staj detayı</a> ·
       <a href="staj.php">← Stajlar</a></p>

    <?php if (count($mevcut) === 0): ?>
        <p>Bu staj için henüz beklenen yetkinlik tanımlanmamış. Aşağıdan ekleyebilirsiniz.</p>
    <?php else: ?>
        <div class="tablo"><table>
            <thead><tr><th>Yetkinlik</th><th>Kategori</th><th>Minimum düzey (1–5)</th><th>İşlem</th></tr></thead>
            <tbody>
            <?php foreach ($mevcut as $y): ?>
                <tr>
                    <td><?= e($y['ad']) ?></td>
                    <td><?= e($y['kategori'] ?? '—') ?></td>
                    <td>
                        <form class="satir" method="post" action="staj-yetkinlik.php?staj_id=<?= (int)$stajId ?>">
                            <input type="hidden" name="staj_id" value="<?= (int)$stajId ?>">
                            <input type="hidden" name="yetkinlik_id" value="<?= (int)$y['yetkinlik_id'] ?>">
                            <input type="hidden" name="islem" value="guncelle">
                            <input type="number" name="min_duzey" value="<?= (int)$y['min_duzey'] ?>" style="width:70px">
                            <button class="dugme ikincil" type="submit">Güncelle</button>
                        </form>
                    </td>
                    <td>
                        <form class="satir" method="post" action="staj-yetkinlik.php?staj_id=<?= (int)$stajId ?>"
                              onsubmit="return confirm('Bu yetkinlik beklentisi stajdan kaldırılacak. Emin misiniz?');">
                            <input type="hidden" name="staj_id" value="<?= (int)$stajId ?>">
                            <input type="hidden" name="yetkinlik_id" value="<?= (int)$y['yetkinlik_id'] ?>">
                            <input type="hidden" name="islem" value="kaldir">
                            <button class="dugme tehlike" type="submit">Kaldır</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>

    <h3>Yetkinlik ekle</h3>
    <?php if (count($eklenebilir) === 0): ?>
        <p class="not">Sözlükteki bütün yetkinlikler bu staja eklenmiş.</p>
    <?php else: ?>
        <form class="filtre" method="post" action="staj-yetkinlik.php?staj_id=<?= (int)$stajId ?>">
            <input type="hidden" name="staj_id" value="<?= (int)$stajId ?>">
            <input type="hidden" name="islem" value="ekle">
            <div class="satir-alan">
                <div>
                    <label for="yetkinlik_id">Yetkinlik</label>
                    <select id="yetkinlik_id" name="yetkinlik_id">
                        <option value="">— Yetkinlik seçin —</option>
                        <?php foreach ($eklenebilir as $y): ?>
                            <option value="<?= (int)$y['yetkinlik_id'] ?>"><?= e($y['ad']) ?><?= $y['kategori'] ? ' (' . e($y['kategori']) . ')' : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="min_duzey">Minimum düzey (1–5)</label>
                    <input type="number" id="min_duzey" name="min_duzey" value="3">
                </div>
                <div><button class="dugme" type="submit">Ekle</button></div>
            </div>
        </form>
    <?php endif; ?>
    <p class="not">Düzeyler: 1 başlangıç, 3 orta, 5 ileri. Aynı yetkinlik bir staja yalnızca bir kez eklenebilir.</p>
<?php endif; ?>
<?php sayfa_sonu();

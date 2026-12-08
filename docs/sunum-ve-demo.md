# Staj ve Sektör Yetkinlik Haritası — Sunum ve Demo Akışı

**Görev:** P2-19 (Issue #36) · **Hazırlayan:** Çağrı Aydemir (Dokümantasyon/Sunum)  
**Süre:** 5–7 dakika sunum + canlı demo, ardından sorular  
**Slaytlar:** `docs/teslim/Sunum.pdf` (düzenlenebilir sürüm Claude slayt destesinde)

---

## 1. Demodan önce (5 dakika)

Demo, örnek verinin **temiz** hâliyle başlamalıdır; aşağıdaki sayılar ancak öyle çıkar.

1. XAMPP'ta **Apache** ve **MySQL**'i başlatın (ikisi de yeşil).
2. phpMyAdmin'de veritabanı seçmeden **İçe aktar** ile önce `sql/schema.sql`, sonra `sql/seed.sql` dosyasını yükleyin.
3. Tarayıcıda `http://localhost/YG-Proje2-Grup1/public/` adresini açın. Ana sayfadaki Kayıtlar hattında **9 / 12 / 4 / 6 / 8** görünmelidir. Menüdeki düğme **Gündüz**'de olsun (projektörde açık görünüm daha net okunur).
4. Tarayıcıyı tam ekran yapın, yakınlaştırmayı **%90** yapın (Ctrl −); geniş tablolar (sektör karşılaştırma) tek ekrana sığar.
5. Slaytları ikinci bir pencerede açık tutun.

**Yedek plan:** Canlı demo çalışmazsa (XAMPP açılmaz, projektör sorunu) kullanıcı kılavuzundaki ekran görüntüleriyle (`docs/teslim/kullanici-kilavuzu.pdf`) aynı akış anlatılır.

## 2. Akış ve süreler

Her üye kendi katkısını anlatır. Puanlamada canlı demoda kendi katkısını anlatmak ayrıca değerlendirilir.

| Süre | Bölüm | Konuşmacı | Slayt / ekran |
|---|---|---|---|
| 0:00 – 0:45 | Problem, amaç, kullanıcılar | Berkant | Slayt 1–3 |
| 0:45 – 1:45 | Veri modeli, kısıtlar, teknoloji ve güvenlik | Hilal | Slayt 4–6 |
| 1:45 – 2:00 | Ekranlara genel bakış, demoya geçiş | Çağrı | Slayt 7–8 |
| 2:00 – 4:45 | **Canlı demo** (aşağıdaki 6 adım) | Çağrı → Berkant → Hilal → Çağrı | Uygulama |
| 4:45 – 5:45 | Testler ve bilinen sınırlar | Selin | Slayt 9 |
| 5:45 – 6:30 | Ekip katkıları ve sonuç | Berkant | Slayt 10–11 |
| 6:30 – | Sorular | Hepsi | Slayt 11 |

## 3. Canlı demo adımları

Demo, bir verinin **eklenmesinden analizine** kadar tam bir döngü gösterir: yeni öğrenci → yetkinliklerini girme → stajla eşleştirme → koordinatörün boşluk raporu.

### Adım 1 — Ana sayfa ve liste (Çağrı, 20 sn)

- Ana sayfayı gösterin: beş bölüm, kayıt sayıları (9 öğrenci, 12 yetkinlik, 4 sektör, 6 firma, 8 staj).
- Menüden **Öğrenciler**'e geçin. Söyleyin: *"Her satırda düzenleme, silme ve eşleştirmeye kısayol var."*

### Adım 2 — Ekleme ve veri bütünlüğü (Çağrı, 45 sn)

- **+ Yeni öğrenci**. Numara `S0001`, ad `Ece`, soyad `Örnekoğlu`, e-posta `ece.ornekoglu@example.com`, sınıf `2` → **Kaydet**.
- Ekranda: kırmızı kutu, *"S0001" numaralı bir öğrenci zaten var.* Söyleyin: *"Numara UNIQUE; uygulama önce kendisi denetliyor, veritabanı kısıtı ikinci güvenlik katmanı."*
- Numarayı `S0010`, bölümü `Yazılım Geliştirme` yapın → **Kaydet** → yeşil *Öğrenci eklendi.*

### Adım 3 — Yetkinlik atama (Berkant, 40 sn)

- Menüden **Öğrenci yetkinlikleri** → öğrenci **Ece Örnekoğlu (S0010)** → **Göster**.
- Sırayla atayın: **SQL 4**, **PHP 3**, **Docker 1** (her biri için yetkinlik + düzey → **Ata**).
- Söyleyin: *"Bu, öğrenci–yetkinlik çoktan çoğa ilişkisi; aynı yetkinlik iki kez eklenemez, düzey 1–5 arası."*

### Adım 4 — Öğrenci–staj eşleştirme (Berkant, 40 sn)

- Menüden **Öğrenci–staj eşleştirme** → öğrenci **Ece Örnekoğlu**, staj **Backend Stajyeri** → **Karşılaştır**.
- Ekranda: **Karşılanan 2 · Yetersiz 1 · Bulunmayan 0**. SQL 4/4 ve PHP 3/3 karşılanıyor; Docker 1 < 2 yetersiz.
- Söyleyin: *"Az önce girdiğimiz veri anında analize yansıdı. Bu ekran üç tabloyu JOIN'liyor: staj_yetkinlik, yetkinlik ve öğrencinin yetkinlikleri."*

### Adım 5 — Boşluk raporu (Hilal, 40 sn)

- Menüden **Boşluk raporu** → staj **Backend Stajyeri** → **Raporu göster**.
- Ekranda: Docker için **8** öğrenci eksik (Ece artık listede, *düzey 1 — Yetersiz*); SQL ve PHP için **7**'şer.
- Söyleyin: *"Koordinatör hangi konuda toplu eğitim gerektiğini buradan görür."*
- (Vakit varsa) **Talep raporu**: en çok istenen yetkinlik 5 stajla **SQL**.

### Adım 6 — Silme kuralı (Çağrı, 15 sn)

- Menüden **Sektörler** → **Yazılım** satırında **Sil**.
- Ekranda: *Bu sektöre bağlı 3 firma olduğu için silinemez...* Söyleyin: *"ON DELETE RESTRICT: veri kaybını veritabanı engelliyor ve kullanıcı ne yapacağını biliyor."*

## 4. Olası sorular ve kısa cevaplar

| Soru | Cevap |
|---|---|
| Neden 7 tablo? | 5 varlık (öğrenci, yetkinlik, sektör, firma, staj) ve iki çoktan çoğa ilişki için 2 ara tablo; ayrıntı teknik rapor 7.3. |
| SQL injection'a karşı ne yaptınız? | Bütün sorgular PDO `prepare()` + `execute()`; kimlikler `FILTER_VALIDATE_INT` ile denetleniyor; testlerde `1 OR 1=1` denemeleri reddedildi. |
| Firma silinince ne olur? | Stajları da silinir (CASCADE); onay penceresi kaç stajın silineceğini söyler. Sektör ve kullanımdaki yetkinlik ise silinemez (RESTRICT). |
| Gerçek veri kullandınız mı? | Hayır; bütün kayıtlar sentetik (`@example.com`, kurgusal adlar). Formlarda da uyarı var. |
| Bilinen bir eksik var mı? | Türkçe "ı/I" karşılaştırması: "Yazılım" varken "YAZILIM" ayrı kayıt olarak eklenebiliyor (harmanlama sınırı, DB-14). |

## 5. Demodan sonra

Demo veritabanını değiştirir (Ece eklenir). Bir sonraki prova ya da teslim için `schema.sql` + `seed.sql` yeniden yüklenmelidir.

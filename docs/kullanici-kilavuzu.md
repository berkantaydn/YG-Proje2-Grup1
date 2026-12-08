# Staj ve Sektör Yetkinlik Haritası — Kullanıcı Kılavuzu

**Proje:** Yazılım Geliştirme — Proje 2 · Grup 1  
**Görev:** P2-18 (Issue #36) · **Hazırlayan:** Çağrı Aydemir (Dokümantasyon/Sunum)  
**Sürüm:** 1.1 — Hafta 4, uygulamanın teslim sürümü (yeni arayüzle güncellendi)

---

## 1. Bu kılavuz kimin için?

Bu kılavuz uygulamayı **kullanacak** kişiler içindir: öğrenciler, staj koordinatörleri ve firma temsilcileri. Her ekranın ne işe yaradığını, nasıl kullanıldığını ve dikkat edilecek kuralları anlatır.

- Uygulamayı **kurmak** için: [README → Kurulum](../README.md#kurulum)
- Ekranlarda çıkan **mesajların** anlamı için: [Hata mesajları](hata-mesajlari.md)
- Senaryo şeklinde **adım adım** örnekler için: [Kullanım akışı](kullanim-akisi.md)

Kılavuzdaki ekran görüntüleri, uygulamanın örnek veriyle (`sql/seed.sql`) yeni kurulmuş hâlinden alınmıştır. Bu verideki bütün kişiler, numaralar ve firmalar **kurgusaldır.**

## 2. Temel kavramlar

| Kavram | Anlamı |
|---|---|
| **Yetkinlik** | Bir teknoloji ya da beceri (SQL, PHP, Git, İngilizce...). Bütün yetkinlikler tek bir ortak sözlükte tutulur. |
| **Düzey** | Bir yetkinliğin ne kadar iyi bilindiği: **1** (başlangıç) ile **5** (ileri) arasında bir tam sayı. |
| **Öğrencinin yetkinliği** | Öğrencinin sahip olduğu yetkinlik ve düzeyi (ör. Deniz: SQL 2, PHP 3). |
| **Stajın beklentisi** | Bir staj pozisyonunun istediği yetkinlik ve **minimum** düzey (ör. Backend Stajyeri: SQL en az 4). |
| **Karşılanan / Yetersiz / Bulunmayan** | Karşılaştırma sonucu. **Karşılanan:** öğrencinin düzeyi beklenene eşit ya da yüksek. **Yetersiz:** öğrencide var ama düzeyi düşük. **Bulunmayan:** öğrencide hiç kayıtlı değil. Ekranda şekille de ayrılır: karşılanan **dolu daire**, yetersiz **yarım dolu daire**, bulunmayan **boş halka**. |
| **Düzey hattı** | 1–5 düzeyinin beş duraklı küçük bir çizgi olarak gösterimi. Dolu duraklar öğrencinin düzeyini, kalın halkalı durak stajın beklediği düzeyi gösterir; aradaki renkli halkalar eksik kalan kısımdır. |

## 3. Başlarken

### 3.1. Uygulamayı açma

XAMPP'ta Apache ve MySQL çalışırken tarayıcıda şu adresi açın:

```
http://localhost/YG-Proje2-Grup1/public/
```

### 3.2. Ana sayfa

Uygulamanın giriş sayfasıdır. Bütün sayfalar, bir toplu taşıma haritası gibi üç hat üzerinde gösterilir: **1 Kayıtlar**, **2 Atamalar** ve **3 Raporlar**. Her durak bir sayfadır; durağa tıklayınca o sayfa açılır. Kayıtlar hattındaki duraklarda o bölümdeki **kayıt sayısı** yazar. Hatların sırası kullanım sırasıdır: önce kayıtlar girilir, sonra kimin neyi bildiği ve hangi stajın ne beklediği yazılır; raporlar bu ikisinden beslenir.

![Ana sayfa](ekran-goruntuleri/kilavuz/k01-ana-sayfa.png)

### 3.3. Menü

Her sayfanın solunda aynı menü vardır. Sayfalar üç hatta toplanır: Kayıtlar (zeytin yeşili), Atamalar (hardal) ve Raporlar (kiremit kırmızısı). Bulunduğunuz sayfa menüde büyük, dolu bir durakla gösterilir; sayfa başlığının üstünde de hangi hatta olduğunuz yazar (ör. "Raporlar hattı"). Telefonda menü sayfanın üstüne yerleşir. Menünün en altında **Bağlantı testi** bağlantısı vardır (bkz. 6).

| Menü | Ne işe yarar? | Bölüm |
|---|---|---|
| Ana sayfa | Bölümlere genel bakış, kayıt sayıları | 3.2 |
| Öğrenciler | Öğrenci kayıtlarını ekleme, düzenleme, silme | 4.1 |
| Yetkinlikler | Ortak yetkinlik sözlüğünü yönetme | 4.3 |
| Sektörler | Sektörleri yönetme | 4.4 |
| Firmalar | Staj veren firmaları yönetme | 4.5 |
| Stajlar | Staj pozisyonlarını yönetme, detayına bakma | 4.6 |
| Öğrenci–staj eşleştirme | Bir öğrenciyi bir stajın beklentileriyle karşılaştırma | 5.1 |
| Sektör karşılaştırma | Bir öğrenciyi bir sektördeki bütün stajlarla karşılaştırma | 5.2 |
| Boşluk raporu | Bir stajın beklentisini karşılamayan öğrencileri toplu görme | 5.3 |
| Staj filtre | Stajları yetkinlik, düzey, firma, sektör ve alana göre süzme | 5.4 |
| Talep raporu | En çok istenen yetkinlikleri sıralama | 5.5 |
| Staj beklentileri | Bir stajın beklediği yetkinlikleri tanımlama | 4.7 |
| Öğrenci yetkinlikleri | Bir öğrencinin yetkinliklerini ve düzeylerini girme | 4.2 |

### 3.4. Ekranlardaki mesajlar

| Görünüm | Anlamı |
|---|---|
| **Solunda yeşil şerit ve dolu nokta olan kutu** (sayfa başlığının üstünde) | İşlem başarılı: "Öğrenci eklendi.", "Sektör silindi." gibi. Sayfa yenilenince kaybolur. |
| **Solunda kırmızı şerit ve boş halka olan kutu** | İşlem yapılmadı. Neden yapılmadığı ve ne yapmanız gerektiği yazar. Formdaysanız girdiğiniz bilgiler silinmez; yalnızca hatalı alanı düzeltin. |
| **Onay penceresi** (Tamam / İptal) | Silme düğmesine bastığınızda, kayıt silinmeden önce çıkar. Emin değilseniz **İptal**'e basın. |

Bütün mesajların listesi: [Hata mesajları](hata-mesajlari.md).

### 3.5. Gündüz ve gece görünümü

Menünün başındaki **Gündüz — Gece** düğmesiyle görünüm değiştirilir: gündüz açık renkli harita kâğıdı, gece koyu zeminli ışıklı pano. Seçim tarayıcıda saklanır; sayfa değişince ya da uygulama yeniden açılınca aynı kalır. Hiç seçim yapılmamışsa bilgisayarın açık/koyu ayarı kullanılır. Kılavuzdaki görüntüler gündüz görünümündedir.

## 4. Kayıt yönetimi ekranları

Bu ekranların hepsi aynı düzende çalışır:

- **Liste sayfası:** kayıtları tablo hâlinde gösterir. Üstteki **+ Yeni ...** düğmesi ekleme formunu açar.
- **Düzenle:** kaydın formunu mevcut bilgileriyle açar. **Kaydet** değişikliği kaydeder, **İptal** hiçbir şeyi değiştirmeden listeye döner.
- **Sil:** önce onay penceresi çıkar. Bazı kayıtlar başka kayıtlara bağlı olduğu için silinemez (bkz. 4.8).
- Formlarda **`*`** işaretli alanlar zorunludur.

### 4.1. Öğrenciler

Öğrenci kayıtlarının listesi: numara, ad soyad, e-posta, bölüm, sınıf ve öğrencinin kaç yetkinlik kaydı olduğu. Her satırda üç düğme vardır:

- **Düzenle** — öğrencinin bilgilerini değiştirir.
- **Sil** — öğrenciyi siler. Öğrencinin yetkinlik kayıtları da birlikte silinir; onay penceresi kaç kayıt silineceğini söyler.
- **Eşleştir** — eşleştirme ekranını (5.1) bu öğrenci seçili olarak açar.

![Öğrenci listesi](ekran-goruntuleri/kilavuz/k02-ogrenci-listesi.png)

**Öğrenci formu.** Numara, ad, soyad ve e-posta zorunludur; bölüm ve sınıf isteğe bağlıdır.

- **Numara** ve **e-posta** başka bir öğrencide kayıtlıysa kayıt yapılmaz. Büyük/küçük harf farkı aynı sayılır ("s0001" = "S0001").
- **Sınıf** 1 ile 6 arasında bir tam sayı olmalıdır ya da boş bırakılır.
- Formun üstündeki not hatırlatır: yalnızca **sentetik** (kurgusal) veri girin; gerçek bir kişinin bilgilerini girmeyin.

![Öğrenci formu](ekran-goruntuleri/kilavuz/k03-ogrenci-formu.png)

### 4.2. Öğrenci yetkinlikleri

Bir öğrencinin hangi yetkinliklere hangi düzeyde sahip olduğunu buradan girersiniz. Eşleştirme ve rapor ekranları bu verilere göre çalışır.

1. **Öğrenci** listesinden öğrenciyi seçip **Göster**'e basın.
2. Tabloda öğrencinin mevcut yetkinlikleri görünür. Düzeyi değiştirmek için kutudaki sayıyı değiştirip **Güncelle**'ye, kaldırmak için **Kaldır**'a basın.
3. Yeni yetkinlik eklemek için alttaki **Yetkinlik ata** bölümünde yetkinliği ve düzeyi (1–5) seçip **Ata**'ya basın. Listede yalnızca öğrencide henüz olmayan yetkinlikler çıkar.

![Öğrenci yetkinlikleri](ekran-goruntuleri/kilavuz/k04-ogrenci-yetkinlikleri.png)

### 4.3. Yetkinlikler

Bütün ekranlarda kullanılan **ortak yetkinlik sözlüğü**: ad, kategori ve açıklama. Aynı adla ikinci bir yetkinlik eklenemez.

Bir öğrenciye atanmış ya da bir stajın beklentisinde kullanılan yetkinlik **silinemez**; önce o kayıtlardan kaldırılmalıdır.

![Yetkinlik listesi](ekran-goruntuleri/kilavuz/k05-yetkinlik-listesi.png)

**Yetkinlik formu.** Ad zorunludur (en fazla 100 karakter); kategori (ör. Backend, Frontend, Veri tabanı) ve açıklama isteğe bağlıdır.

![Yetkinlik formu](ekran-goruntuleri/kilavuz/k06-yetkinlik-formu.png)

### 4.4. Sektörler

Firmaların bağlı olduğu sektörler. **Firma** sütunu her sektörde kaç firma olduğunu gösterir. **Karşılaştır** düğmesi sektör karşılaştırma ekranını (5.2) bu sektör seçili olarak açar.

![Sektör listesi](ekran-goruntuleri/kilavuz/k07-sektor-listesi.png)

**Firması olan sektör silinemez.** Böyle bir sektörde **Sil**'e basarsanız sektör silinmez ve kaç firmanın bağlı olduğu yazan bir mesaj çıkar. Önce o firmaları başka bir sektöre taşıyın (Firmalar → Düzenle) ya da silin.

![Firması olan sektörü silme denemesi](ekran-goruntuleri/kilavuz/k08-sektor-silinemez.png)

### 4.5. Firmalar

Staj veren firmalar: ad, sektör, şehir, web sitesi ve firmanın kaç stajı olduğu. Her firma bir sektöre bağlıdır; bu yüzden firma eklemeden önce en az bir sektör olmalıdır.

![Firma listesi](ekran-goruntuleri/kilavuz/k09-firma-listesi.png)

**Firma formu.** Ad ve sektör zorunludur. Şehir yalnızca harflerden oluşmalıdır (boşluk, nokta, kesme işareti ve tire kullanılabilir; ör. Afyon-Karahisar). Web sitesi girilecekse `http://` ya da `https://` ile başlamalıdır.

**Dikkat:** Bir firma silinirse **bütün stajları da silinir.** Onay penceresi kaç stajın silineceğini söyler.

![Firma formu](ekran-goruntuleri/kilavuz/k10-firma-formu.png)

### 4.6. Stajlar

Firmaların açtığı staj pozisyonları: başlık, firma, alan, tarih aralığı ve durum (Açık / Kapalı). Başlığa tıklamak stajın **detay** sayfasını açar. **Yetkinlikler** düğmesi stajın beklentilerini düzenleme ekranını (4.7) açar.

![Staj listesi](ekran-goruntuleri/kilavuz/k11-staj-listesi.png)

**Staj formu.** Firma, başlık ve durum zorunludur. Tarihler isteğe bağlıdır; ikisi de girilirse bitiş tarihi başlangıçtan önce olamaz. Staj eklemek için önce en az bir firma olmalıdır.

![Staj formu](ekran-goruntuleri/kilavuz/k12-staj-formu.png)

**Staj detayı.** Stajın firmasını, firmanın sektörünü ve şehrini, tarihleri, durumu ve **beklenen yetkinlikleri** (en yüksek düzeyden başlayarak) tek sayfada gösterir. **Beklentileri düzenle** düğmesi 4.7'deki ekranı açar.

![Staj detayı](ekran-goruntuleri/kilavuz/k13-staj-detay.png)

### 4.7. Staj beklentileri

Bir stajın hangi yetkinlikleri hangi **minimum düzeyde** istediğini buradan tanımlarsınız. Kullanımı öğrenci yetkinlikleri ekranıyla (4.2) aynıdır: stajı seçip **Göster**'e basın; tablodan düzeyi **Güncelle**yin ya da **Kaldır**ın; alttan yeni beklenti ekleyin.

Aynı yetkinlik bir staja iki kez eklenemez; düzeyi değiştirmek için tablodaki **Güncelle**'yi kullanın.

![Staj beklentileri](ekran-goruntuleri/kilavuz/k14-staj-beklentileri.png)

### 4.8. Silme kuralları (özet)

| Silinen kayıt | Bağlı kayıtlara ne olur? |
|---|---|
| Öğrenci | Öğrencinin yetkinlik kayıtları da silinir. |
| Staj | Stajın yetkinlik beklentileri de silinir. |
| Firma | Firmanın **bütün stajları** (ve onların beklentileri) da silinir. |
| Sektör | Firması varsa **silinemez.** |
| Yetkinlik | Bir öğrencide ya da staj beklentisinde kullanılıyorsa **silinemez.** |

Silme geri alınamaz. Onay penceresini dikkatle okuyun.

## 5. Analiz ve rapor ekranları

Bu ekranlar yalnızca **okur**; hiçbir kaydı değiştirmez.

### 5.1. Öğrenci–staj eşleştirme

Bir öğrencinin yetkinliklerini seçilen stajın beklentileriyle karşılaştırır.

1. **Öğrenci** ve **Staj** listelerinden seçim yapın ve **Karşılaştır**'a basın. (Öğrenciler sayfasındaki **Eşleştir** düğmesiyle gelirseniz öğrenci seçili gelir.)
2. Üstteki özet kutuları kaç beklentinin **karşılandığını**, kaçının **yetersiz** kaldığını ve kaçının öğrencide **bulunmadığını** gösterir.
3. Tabloda her beklenti için stajın istediği düzey, öğrencinin düzeyi, **düzey hattı** ve sonuç yazar. Düzey hattında dolu duraklar öğrencinin düzeyi, kalın halkalı durak stajın beklediği düzeydir; aradaki halkalar eksik kalan kısmı gösterir.

Örnekte Deniz, Backend Stajyeri için PHP'de yeterli; SQL'i 2'den 4'e çıkarmalı ve Docker öğrenmelidir.

![Öğrenci–staj eşleştirme](ekran-goruntuleri/kilavuz/k15-eslestirme.png)

### 5.2. Sektör karşılaştırma

Bir öğrenciyi tek bir stajla değil, bir sektördeki **bütün stajların** beklentileriyle karşılaştırır.

- Bir yetkinliğin **sektör beklentisi**, sektördeki stajların o yetkinlik için istediği **en yüksek** minimum düzeydir.
- **İsteyen staj sayısı** sütunu o yetkinliğin sektörde ne kadar yaygın istendiğini gösterir; tablo en çok istenenden başlar.
- Hesaba sektördeki açık ve kapalı bütün stajlar dahildir.

![Sektör karşılaştırma](ekran-goruntuleri/kilavuz/k16-sektor-karsilastirma.png)

### 5.3. Boşluk raporu

Staj koordinatörü içindir. Bir stajı seçip **Raporu göster**'e bastığınızda, stajın beklediği her yetkinlik için bu beklentiyi **karşılamayan öğrenciler** listelenir: düzeyi düşük olanlar (**Yetersiz**) ve hiç kaydı olmayanlar (**Bulunmayan**). Hangi konuda toplu eğitim gerektiğini görmek için kullanılır.

![Boşluk raporu](ekran-goruntuleri/kilavuz/k17-bosluk-raporu.png)

### 5.4. Staj filtreleme

Stajları beş ölçüte göre süzer: **teknoloji/yetkinlik**, **alan**, **firma**, **sektör** ve **minimum düzey**. Ölçütleri seçip **Filtrele**'ye basın; **Filtreleri temizle** bütün stajları yeniden gösterir. Ölçütler birlikte uygulanır (ör. Yazılım sektörü **ve** backend alanı → 2 staj). Hiçbir staj uymuyorsa "Sonuç bulunamadı." yazar. **Detay** bağlantısı stajın detay sayfasını açar.

![Staj filtreleme](ekran-goruntuleri/kilavuz/k18-staj-filtre.png)

### 5.5. Talep raporu

Yetkinlikleri, onları isteyen **staj sayısına** göre çoktan aza sıralar; eşitlikte ada göre. Öğrencilerin hangi yetkinliklere öncelik vermesi gerektiğini ve sektörün genel talebini gösterir. Örnek veride en çok istenen yetkinlik 5 stajla **SQL**'dir.

![Talep raporu](ekran-goruntuleri/kilavuz/k19-talep-raporu.png)

## 6. Kurulum kontrolü: bağlantı testi

Sayfalarda "Veritabanı işlemi tamamlanamadı" mesajı çıkıyorsa ana sayfanın altındaki **veritabanı bağlantı testi** bağlantısını açın. Kurulum doğruysa yeşil kutuda "Veritabanı bağlantısı başarılı." yazar ve 7 tablo listelenir. Kırmızı kutu çıkarsa içindeki metni README'deki [Sık karşılaşılan hatalar](../README.md#sık-karşılaşılan-hatalar) tablosunda arayın.

![Bağlantı testi](ekran-goruntuleri/kilavuz/k20-baglanti-testi.png)

## 7. Sürüm geçmişi

| Sürüm | Değişiklik |
|---|---|
| 1.0 | İlk sürüm: teslim sürümündeki 20 ekranın amacı, kullanımı ve kuralları; ekran görüntüleriyle. |
| 1.1 | Yeni arayüz (PR #45, #49): 20 ekran görüntüsü yeniden alındı; ana sayfa, menü ve mesaj kutularının anlatımı güncellendi; düzey hattı, durum işaretleri ve gündüz/gece görünümü eklendi (Selin Özbay). |

# Staj ve Sektör Yetkinlik Haritası

## P2-10 — Kullanım Akışı

**Görev:** Issue #14, Issue #29 · **Rol:** Dokümantasyon/Sunum · **Hazırlayan:** Çağrı Aydemir
**Sürüm:** 1.3 — Hafta 4, teslim sürümü (yeni arayüzle güncellendi)

## 1. Amaç ve ön koşul

Bu belge, uygulamanın bugünkü ekranlarıyla uçtan uca tamamlanabilen kullanım senaryolarını adım adım anlatır. Senaryolar [kullanıcı senaryoları](kullanici-senaryolari.md) belgesindeki personalara ve [örnek veriye](../data/seed-taslak/README.md) dayanır.

**Ön koşul:** Uygulama [README](../README.md#kurulum)'deki adımlarla kurulmuş ve örnek veri yüklenmiş olmalıdır. Adres:

```
http://localhost/YG-Proje2-Grup1/public/
```

> Klasör adı farklıysa adresteki `YG-Proje2-Grup1` kısmını `htdocs` altındaki klasör adıyla değiştirin.

## 2. Senaryo A — Öğrenci bir stajın beklentilerini inceler

**Persona:** Deniz (P-01), Yazılım Geliştirme 3. sınıf öğrencisi
**Amaç:** Backend alanında açık bir staj bulmak ve stajın hangi yetkinlikleri hangi düzeyde beklediğini görmek
**İlgili:** US-04, US-06, FR-09 · KS-03, AC-09.1

### Adım 1 — Ana sayfayı açın

Tarayıcıda uygulamanın adresini açın.

Ana sayfada bütün ekranlar üç hat üzerinde görünür: **Kayıtlar** (Öğrenciler, Yetkinlikler, Sektörler, Firmalar, Stajlar; durakların altında kayıt sayıları), **Atamalar** ve **Raporlar**. Her durak bir sayfadır. Soldaki menü aynı üç hattı her sayfada gösterir.

![Ana sayfa](ekran-goruntuleri/akis-01-ana-sayfa.png)

### Adım 2 — Staj listesine geçin

Soldaki menüden ya da ana sayfadaki **Stajlar** durağından staj listesini açın.

Listede her stajın başlığı, firması, alanı, tarih aralığı ve durumu görünür. Deniz, **Alan** sütununda `backend` yazan ve **Durum** sütununda **Açık** olan stajlara bakar:

| Başlık | Firma | Durum |
|---|---|---|
| Backend Stajyeri | Örnek Yazılım A.Ş. | Açık |
| Backend Geliştirici Stajyeri | Pusula Ödeme Teknolojileri A.Ş. | Açık |
| Web Geliştirme Stajyeri | Karadeniz Kod Atölyesi Ltd. | **Kapalı** (geçmiş dönem) |

![Staj listesi](ekran-goruntuleri/akis-02-staj-listesi.png)

### Adım 3 — Stajın detayını açın

Listede **Backend Stajyeri** başlığına tıklayın.

Detay sayfasında stajın firması (Örnek Yazılım A.Ş.), firmanın sektörü (Yazılım) ve şehri (Ankara), alanı, tarih aralığı, durumu ve açıklaması görünür. Sektör bilgisi staja doğrudan yazılmaz; firma üzerinden gelir (`staj → firma → sektor`).

![Staj detayı](ekran-goruntuleri/akis-03-staj-detay.png)

### Adım 4 — Beklenen yetkinlikleri inceleyin

Aynı sayfanın **Beklenen yetkinlikler** bölümünde stajın istediği yetkinlikler, en yüksek düzeyden başlayarak listelenir:

| Yetkinlik | Kategori | Minimum düzey |
|---|---|---|
| SQL | Veri tabanı | 4 |
| PHP | Backend | 3 |
| Docker | DevOps | 2 |

Deniz şimdi bu beklentileri kendi yetkinlikleriyle karşılaştırmak ister. Bunu elle yapmasına gerek yoktur; sonraki iki adımda eşleştirme ekranı yapar.

### Adım 5 — Öğrenci listesinden eşleştirmeyi başlatın

Soldaki menüden **Öğrenciler** sayfasını açın.

Listede her öğrencinin numarası, adı soyadı, e-postası, bölümü, sınıfı ve kaç yetkinlik kaydı olduğu görünür. **Deniz Örnek (S0001)** satırındaki **Eşleştir** düğmesine basın.

![Öğrenci listesi](ekran-goruntuleri/akis-06-ogrenci-listesi.png)

### Adım 6 — Stajı seçip karşılaştırın

**Öğrenci – staj eşleştirme** ekranı açılır; **Öğrenci** listesinde Deniz Örnek seçili gelir. **Staj** listesinden **Backend Stajyeri**'ni seçin ve **Karşılaştır**'a basın.

> Ekrana menüdeki **Öğrenci–staj eşleştirme** bağlantısından da gelinebilir; o zaman öğrenci de listeden seçilir.

Ekranın üstünde özet görünür: **Karşılanan 1 · Yetersiz 1 · Bulunmayan 1**. Altındaki tabloda her beklenti için stajın istediği düzey, Deniz'in düzeyi, **düzey hattı** ve durum yazar. Düzey hattında dolu duraklar Deniz'in düzeyini, kalın halkalı durak stajın beklediği düzeyi gösterir:

| Yetkinlik | Staj bekliyor (min.) | Öğrencinin düzeyi | Durum |
|---|---|---|---|
| SQL | 4 | 2 | **Yetersiz**: kaydı var ama düzeyi düşük |
| PHP | 3 | 3 | **Karşılanan** |
| Docker | 2 | — | **Bulunmayan**: Deniz'de hiç kayıtlı değil |

![Öğrenci–staj eşleştirme](ekran-goruntuleri/akis-07-eslestirme.png)

**Sonuç:** Deniz, Backend Stajyeri pozisyonu için PHP'de yeterli olduğunu, SQL'i 2'den 4'e çıkarması ve Docker öğrenmesi gerektiğini görür.

## 3. Senaryo B — Firma temsilcisi yeni staj ekler

**Persona:** Ece (P-02), firma temsilcisi
**Amaç:** Firması için yeni bir staj pozisyonu tanımlamak
**İlgili:** US-04 · KS-02 (ilk adımlar)

### Adım 1 — Yeni staj formunu açın

Stajlar sayfasında **+ Yeni staj** düğmesine basın.

### Adım 2 — Formu eksik gönderin (hata mesajını görmek için)

Firma olarak **Örnek Yazılım A.Ş.**'yi seçin. Başlığı boş bırakın. Başlangıç tarihine `2027-07-10`, bitiş tarihine `2027-07-01` girin ve **Kaydet**'e basın.

Kayıt yapılmaz. Formun üstünde, solunda kırmızı şerit olan kutuda iki hata görünür:

- Başlık boş bırakılamaz.
- Bitiş tarihi başlangıç tarihinden önce olamaz.

Girilen diğer bilgiler formda kalır; yalnızca hatalı alanlar düzeltilir. Mesajların anlamı için: [hata mesajları](hata-mesajlari.md#4-staj-ekranları).

![Form hataları](ekran-goruntuleri/akis-04-staj-form-hata.png)

### Adım 3 — Düzeltip kaydedin

Başlığa `Mobil Uygulama Stajyeri`, alana `mobil` yazın. Bitiş tarihini `2027-08-29` yapın ve **Kaydet**'e basın.

Stajlar listesine dönülür. Üstte, solunda yeşil şerit olan kutuda **Staj eklendi.** yazar ve yeni staj listenin en üstünde görünür.

![Staj eklendi](ekran-goruntuleri/akis-05-staj-eklendi.png)

> Yeni stajın beklediği yetkinlikler **Staj beklentileri** ekranından (listede stajın satırındaki **Yetkinlikler** düğmesi) tanımlanır; tanımlanana kadar detay sayfasında "Bu staj için henüz beklenen yetkinlik tanımlanmamış." yazar.

**Sonuç:** Pozisyon veritabanına kaydedilir. Kurallara uymayan bilgi kaydedilmeden önce anlaşılır bir mesajla engellenir.

## 4. Senaryo C — Öğrenci bir sektöre ne kadar hazır olduğunu görür

**Persona:** Deniz (P-01)
**Amaç:** Tek bir stajla değil, Yazılım sektöründeki bütün stajların beklentileriyle kendini karşılaştırmak
**İlgili:** FR-13 · AC-13.1

### Adım 1 — Sektör listesinden karşılaştırmayı başlatın

Soldaki menüden **Sektörler** sayfasını açın.

Listede her sektörün adı, açıklaması ve kaç firması olduğu görünür. **Yazılım** satırındaki **Karşılaştır** düğmesine basın.

![Sektör listesi](ekran-goruntuleri/akis-08-sektor-listesi.png)

### Adım 2 — Öğrenciyi seçip karşılaştırın

**Öğrenci – sektör karşılaştırma** ekranı açılır; **Sektör** listesinde Yazılım seçili gelir. **Öğrenci** listesinden **Deniz Örnek (S0001)**'i seçin ve **Karşılaştır**'a basın.

Sektör beklentisi, her yetkinlik için sektördeki stajların istediği **en yüksek** minimum düzeydir. Yazılım sektöründeki stajların istediği 7 yetkinlik, en çok istenenden başlayarak listelenir. Özet: **Karşılanan 2 · Yetersiz 2 · Bulunmayan 3**.

| Yetkinlik | İsteyen staj sayısı | Sektör beklentisi | Deniz | Durum |
|---|---|---|---|---|
| Git | 3 | 3 | 2 | Yetersiz |
| Docker | 2 | 3 | — | Bulunmayan |
| HTML/CSS | 2 | 3 | 3 | Karşılanan |
| PHP | 2 | 3 | 3 | Karşılanan |
| SQL | 2 | 4 | 2 | Yetersiz |
| JavaScript | 1 | 3 | — | Bulunmayan |
| Python | 1 | 2 | — | Bulunmayan |

![Öğrenci–sektör karşılaştırma](ekran-goruntuleri/akis-09-sektor-karsilastirma.png)

**Sonuç:** Deniz, Yazılım sektörü için önce en çok istenen Git'i (3 stajda) ve SQL'i geliştirmesi, ardından Docker öğrenmesi gerektiğini görür. Hesaba sektördeki açık ve kapalı bütün stajlar dahildir.

## 5. Senaryo D — Staj koordinatörü yeni öğrenci kaydeder

**Persona:** Mert (P-03), staj koordinatörü
**Amaç:** Sisteme yeni bir öğrenci eklemek; aynı numarayla ikinci kayıt açılmasını önlemek
**İlgili:** US-01, FR-01 · GV-05 (sentetik veri)

### Adım 1 — Yeni öğrenci formunu açın

**Öğrenciler** sayfasında **+ Yeni öğrenci** düğmesine basın. Formun üstündeki not, yalnızca sentetik (kurgusal) veri girilmesi gerektiğini hatırlatır.

### Adım 2 — Var olan bir numarayla göndermeyi deneyin

Formu şöyle doldurup **Kaydet**'e basın:

| Alan | Değer |
|---|---|
| Öğrenci numarası | `S0001` |
| Ad / Soyad | `Ece` / `Örnekoğlu` |
| E-posta | `deniz.ornek@example.com` |
| Sınıf | `2` |

Kayıt yapılmaz. Numara ve e-posta Deniz Örnek'e ait olduğu için kırmızı şeritli kutuda iki hata birlikte görünür:

- "S0001" numaralı bir öğrenci zaten var. Farklı bir numara girin.
- "deniz.ornek@example.com" e-posta adresi başka bir öğrencide kayıtlı. Farklı bir adres girin.

Girilen bilgiler formda kalır. Mesajların anlamı için: [hata mesajları](hata-mesajlari.md#7-öğrenci-ekranları).

![Öğrenci formu: tekrar eden numara ve e-posta](ekran-goruntuleri/akis-10-ogrenci-form-hata.png)

### Adım 3 — Düzeltip kaydedin

Numarayı `S0010`, e-postayı `ece.ornekoglu@example.com`, bölümü `Yazılım Geliştirme` yapın ve **Kaydet**'e basın.

Öğrenciler listesine dönülür ve sayfanın üstünde yeşil şeritli kutuda **Öğrenci eklendi.** yazar. Sayfa aşağı kaydırıldığında S0010 numaralı Ece Örnekoğlu listenin sonunda görünür; henüz yetkinlik kaydı olmadığı için **Yetkinlik** sütununda 0 yazar.

![Öğrenci eklendi](ekran-goruntuleri/akis-11-ogrenci-eklendi.png)

**Sonuç:** Öğrenci kaydedilir. Aynı numara veya e-postayla ikinci kayıt açılamaz; kullanıcı nedenini açık bir mesajla görür.

## 6. Diğer ekranlar

Bu belgedeki senaryoların dışında kalan adımlar, teslim sürümünde hazır olan ekranlarla yapılır. Her birinin kullanımı ve ekran görüntüsü [kullanıcı kılavuzundadır](kullanici-kilavuzu.md):

| Adım | Ekran | Kılavuz |
|---|---|---|
| Öğrencinin yetkinliklerini ve düzeylerini girmesi (KS-01, US-02) | Öğrenci yetkinlikleri | 4.2 |
| Stajın beklediği yetkinlikleri tanımlama (KS-02, adım 3) | Staj beklentileri | 4.7 |
| Koordinatörün staj boşluk raporu (KS-04) | Boşluk raporu | 5.3 |
| Staj filtreleme ve talep raporu (KS-03, KS-04) | Staj filtre, Talep raporu | 5.4, 5.5 |

Yeni bir öğrencinin eklenmesinden boşluk raporuna kadar bütün döngünün canlı demo hâli: [sunum ve demo akışı](sunum-ve-demo.md), Bölüm 3.

## 7. Sürüm geçmişi

| Sürüm | Değişiklik |
|---|---|
| 1.0 | İlk sürüm: öğrenci senaryosu (ana sayfa → staj listesi → staj detayı → beklenen yetkinlikler) ve firma temsilcisi senaryosu (staj ekleme, form hataları). |
| 1.1 | Senaryo A, öğrenci listesinden başlayan **öğrenci–staj eşleştirme** adımlarıyla tamamlandı (elle karşılaştırma kaldırıldı). Senaryo C (öğrenci–sektör karşılaştırma) ve Senaryo D (yeni öğrenci, tekrar eden numara/e-posta) eklendi. Ana sayfa görüntüsü Hafta 3 menüsüyle yenilendi. |
| 1.2 | Hafta 4: "Henüz kapsanmayan adımlar" bölümü "Diğer ekranlar" olarak güncellendi; yetkinlik atama, boşluk raporu, filtre ve talep raporu kılavuza ve demo akışına bağlandı. |
| 1.3 | Yeni arayüz (PR #45, #49): 11 ekran görüntüsü yeniden alındı; ana sayfa, menü ve mesaj kutularının anlatımı güncellendi; Senaryo B'deki "beklenti ekranı henüz yok" notu düzeltildi (ekran PR #37 ile geldi) (Selin Özbay). |

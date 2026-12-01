# Staj ve Sektör Yetkinlik Haritası

## P2-10 — Kullanım Akışı

**Görev:** Issue #14 · **Rol:** Dokümantasyon/Sunum · **Hazırlayan:** Çağrı Aydemir
**Sürüm:** 1.0 — Hafta 2 ekranları (ana sayfa, stajlar, staj detayı, staj formu)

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
**İlgili:** US-04, US-06 · KS-03 (ilk adımları)

### Adım 1 — Ana sayfayı açın

Tarayıcıda uygulamanın adresini açın.

Ana sayfada projenin kısa açıklaması ve beş bölüm görünür: Öğrenciler, Yetkinlikler, Sektörler, Firmalar ve Stajlar. Her kartta o bölümdeki kayıt sayısı yazar. Sayfası henüz hazır olmayan bölümlerde "Bu bölüm hazırlanıyor." yazar.

![Ana sayfa](ekran-goruntuleri/akis-01-ana-sayfa.png)

### Adım 2 — Staj listesine geçin

Üst menüden veya Stajlar kartındaki **Stajlar sayfasına git** düğmesinden staj listesini açın.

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

Deniz bu tabloyu kendi düzeyleriyle karşılaştırır. Kendisinde SQL 2, PHP 3 var, Docker yok:

- **PHP:** 3 ≥ 3 → karşılanıyor
- **SQL:** 2 < 4 → yetersiz, geliştirilmeli
- **Docker:** profilinde yok → eksik

> Bu karşılaştırmayı Hafta 3'te yazılacak **yetkinlik eşleştirme ekranı** (P2-12) otomatik yapacaktır. O ekran gelince bu adım güncellenecektir.

**Sonuç:** Deniz, Backend Stajyeri pozisyonu için PHP'de yeterli olduğunu, SQL'i geliştirmesi ve Docker öğrenmesi gerektiğini görür.

## 3. Senaryo B — Firma temsilcisi yeni staj ekler

**Persona:** Ece (P-02), firma temsilcisi
**Amaç:** Firması için yeni bir staj pozisyonu tanımlamak
**İlgili:** US-04 · KS-02 (ilk adımlar)

### Adım 1 — Yeni staj formunu açın

Stajlar sayfasında **+ Yeni staj** düğmesine basın.

### Adım 2 — Formu eksik gönderin (hata mesajını görmek için)

Firma olarak **Örnek Yazılım A.Ş.**'yi seçin. Başlığı boş bırakın. Başlangıç tarihine `2027-07-10`, bitiş tarihine `2027-07-01` girin ve **Kaydet**'e basın.

Kayıt yapılmaz. Formun üstünde kırmızı kutuda iki hata görünür:

- Başlık boş bırakılamaz.
- Bitiş tarihi başlangıç tarihinden önce olamaz.

Girilen diğer bilgiler formda kalır; yalnızca hatalı alanlar düzeltilir. Mesajların anlamı için: [hata mesajları](hata-mesajlari.md#4-staj-ekranları).

![Form hataları](ekran-goruntuleri/akis-04-staj-form-hata.png)

### Adım 3 — Düzeltip kaydedin

Başlığa `Mobil Uygulama Stajyeri`, alana `mobil` yazın. Bitiş tarihini `2027-08-29` yapın ve **Kaydet**'e basın.

Stajlar listesine dönülür. Üstte yeşil kutuda **Staj eklendi.** yazar ve yeni staj listenin en üstünde görünür.

![Staj eklendi](ekran-goruntuleri/akis-05-staj-eklendi.png)

> Yeni stajın beklediği yetkinlikleri tanımlama ekranı henüz yoktur; detay sayfasında "Bu staj için henüz beklenen yetkinlik tanımlanmamış." yazar.

**Sonuç:** Pozisyon veritabanına kaydedilir. Kurallara uymayan bilgi kaydedilmeden önce anlaşılır bir mesajla engellenir.

## 4. Henüz kapsanmayan adımlar

Aşağıdaki adımlar ilgili ekranlar hazırlandığında bu belgeye eklenecektir:

| Adım | Görev |
|---|---|
| Öğrencinin kendi yetkinliklerini girmesi (KS-01) | Öğrenci ekranları |
| Yetkinlik sözlüğünü yönetme (KS-05) | Yetkinlik CRUD, Issue #12 |
| Stajın beklediği yetkinlikleri tanımlama (KS-02, adım 3) | Staj–yetkinlik ekranı |
| Otomatik yetkinlik boşluğu analizi (KS-03) | P2-12, Hafta 3 |
| Filtreleme ve raporlar (KS-03, KS-04) | P2-11, P2-12, Hafta 3 |

## 5. Sürüm geçmişi

| Sürüm | Değişiklik |
|---|---|
| 1.0 | İlk sürüm: öğrenci senaryosu (ana sayfa → staj listesi → staj detayı → beklenen yetkinlikler) ve firma temsilcisi senaryosu (staj ekleme, form hataları). |

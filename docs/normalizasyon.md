# Staj ve Sektör Yetkinlik Haritası

## P2-07 — Normalizasyon Analizi

**Görev:** Issue #12  
**Rol:** Analist  
**Hazırlayan:** Hilal Akça  
**Hafta:** 2  
**Sürüm:** 1.0

## 1. Amaç ve kapsam

Bu belge, sql/schema.sql dosyasında tanımlanan
7 tablo ve 33 alanın 1NF, 2NF ve 3NF kurallarına
uygunluğunu değerlendirmek amacıyla hazırlanmıştır.

Analizde veri-sozlugu.md belgesinin 7. bölümündeki
normalizasyon ön notları temel alınmıştır.

## 2. Normalizasyon kuralları

- 1NF: Alanlar atomik olmalı ve tekrarlayan
  gruplar bulunmamalıdır.
- 2NF: Tablo 1NF koşulunu sağlamalı ve anahtar
  olmayan alanlar aday anahtarın tamamına
  işlevsel olarak bağımlı olmalıdır.
- 3NF: Tablo 2NF koşulunu sağlamalı ve anahtar
  olmayan alanlar arasında geçişli bağımlılık
  bulunmamalıdır.

## 3. Tablo bazında normalizasyon analizi

### 3.1. sektor

- Birincil anahtar: sektor_id
- Alternatif aday anahtar: ad
- İşlevsel bağımlılıklar:
  - sektor_id → ad, aciklama
  - ad → sektor_id, aciklama

**1NF:** Her alan tek bir değer içerir.
Tekrarlayan sütun grupları bulunmaz.

**2NF:** Aday anahtarlar tek sütunludur.
Kısmi bağımlılık bulunmaz.

**3NF:** Açıklama sektörün kimliğine bağlıdır.
Anahtar olmayan alanlar arasında geçişli
bağımlılık bulunmaz.

### 3.2. yetkinlik

- Birincil anahtar: yetkinlik_id
- Alternatif aday anahtar: ad
- İşlevsel bağımlılıklar:
  - yetkinlik_id → ad, kategori, aciklama
  - ad → yetkinlik_id, kategori, aciklama

**1NF:** Yetkinlik adı, kategori ve açıklama
tek değerli alanlardır. Tekrarlayan grup yoktur.

**2NF:** Aday anahtarlar tek sütunludur.
Kısmi bağımlılık bulunmaz.

**3NF:** Kategori ve açıklama ilgili yetkinliğe
aittir. Tanımlanan iş kurallarında kategori
ile açıklama arasında işlevsel bağımlılık yoktur.

### 3.3. ogrenci

- Birincil anahtar: ogrenci_id
- Alternatif aday anahtarlar: ogrenci_no, email
- İşlevsel bağımlılıklar:
  - ogrenci_id → ogrenci_no, ad, soyad,
    email, bolum, sinif
  - ogrenci_no → ogrenci_id, ad, soyad,
    email, bolum, sinif
  - email → ogrenci_id, ogrenci_no, ad,
    soyad, bolum, sinif

**1NF:** Öğrenci bilgileri ayrı ve tek değerli
alanlarda saklanır. Yetkinlik listesi öğrenci
tablosunda tutulmaz.

**2NF:** Aday anahtarların tamamı tek sütunludur.
Kısmi bağımlılık bulunmaz.

**3NF:** Öğrenciye ait alanlar aday anahtarlara
bağlıdır. Tanımlanan iş kurallarına göre bölüm
ve sınıf arasında geçişli bağımlılık yoktur.

### 3.4. firma

- Birincil anahtar: firma_id
- Alternatif aday anahtar: ad
- Yabancı anahtar: sektor_id
- İşlevsel bağımlılıklar:
  - firma_id → ad, sektor_id, sehir, web_sitesi
  - ad → firma_id, sektor_id, sehir, web_sitesi

**1NF:** Firma bilgileri tek değerli alanlarda
saklanır. Tekrarlayan grup bulunmaz.

**2NF:** Aday anahtarlar tek sütunludur.
Kısmi bağımlılık bulunmaz.

**3NF:** Sektör adı ve açıklaması firma
tablosunda tekrar edilmez. Sektör bilgilerine
sektor_id yabancı anahtarı ile ulaşılır.
Böylece geçişli bağımlılık önlenir.

### 3.5. staj

- Birincil anahtar: staj_id
- Yabancı anahtar: firma_id
- İşlevsel bağımlılık:
  - staj_id → firma_id, baslik, aciklama,
    alan, baslangic_tarihi, bitis_tarihi, durum

**1NF:** Staj bilgileri tek değerli alanlarda
saklanır. Beklenen yetkinlikler ayrı bir
ilişki tablosunda tutulur.

**2NF:** Tanımlanan aday anahtar tek sütunludur.
Kısmi bağımlılık bulunmaz.

**3NF:** Firma ve sektör bilgileri staj
tablosunda tekrar edilmez. Firma bilgilerine
firma_id üzerinden ulaşılır. Tarih sırası
kısıtı tek başına işlevsel bağımlılık oluşturmaz.

### 3.6. ogrenci_yetkinlik

- Bileşik birincil anahtar:
  (ogrenci_id, yetkinlik_id)
- Yabancı anahtarlar:
  ogrenci_id, yetkinlik_id
- İşlevsel bağımlılık:
  - (ogrenci_id, yetkinlik_id) → duzey

**1NF:** Her kayıt bir öğrenci ile bir
yetkinlik arasındaki ilişkiyi temsil eder.
Tekrarlayan grup bulunmaz.

**2NF:** duzey alanı yalnızca ogrenci_id veya
yalnızca yetkinlik_id alanına bağlı değildir.
Bileşik anahtarın tamamına bağlıdır.

**3NF:** Anahtar olmayan tek alan duzey
olduğundan anahtar olmayan alanlar arasında
geçişli bağımlılık bulunmaz.

### 3.7. staj_yetkinlik

- Bileşik birincil anahtar:
  (staj_id, yetkinlik_id)
- Yabancı anahtarlar:
  staj_id, yetkinlik_id
- İşlevsel bağımlılık:
  - (staj_id, yetkinlik_id) → min_duzey

**1NF:** Her kayıt bir staj ile bir yetkinlik
arasındaki ilişkiyi temsil eder.
Tekrarlayan grup bulunmaz.

**2NF:** min_duzey alanı yalnızca staj_id
veya yalnızca yetkinlik_id alanına değil,
bileşik anahtarın tamamına bağlıdır.

**3NF:** Anahtar olmayan tek alan min_duzey
olduğundan geçişli bağımlılık bulunmaz.

## 4. Normalizasyon değerlendirme tablosu

| Tablo | Tekrarlayan grup | Kısmi bağımlılık | Geçişli bağımlılık | Sonuç |
|---|---|---|---|---|
| sektor | Yok | Yok | Yok | 3NF |
| yetkinlik | Yok | Yok | Yok | 3NF |
| ogrenci | Yok | Yok | Yok | 3NF |
| firma | Yok | Yok | Yok | 3NF |
| staj | Yok | Yok | Yok | 3NF |
| ogrenci_yetkinlik | Yok | Yok | Yok | 3NF |
| staj_yetkinlik | Yok | Yok | Yok | 3NF |

## 5. Veri tekrarlarının önlenmesi

| Olası tekrarlayan veri | Uygulanan çözüm |
|---|---|
| Firma kayıtlarında sektör adı ve açıklaması | sektor tablosu ve sektor_id |
| Staj kayıtlarında firma bilgileri | firma tablosu ve firma_id |
| Öğrencinin birden fazla yetkinliği | ogrenci_yetkinlik ara tablosu |
| Stajın birden fazla yetkinlik beklentisi | staj_yetkinlik ara tablosu |
| Yetkinlik adı ve açıklamasının tekrarı | Ortak yetkinlik tablosu |

## 6. Veri tutarlılığı ve açık noktalar

Aşağıdaki alanlar serbest metin olarak
tanımlanmıştır:

- yetkinlik.kategori
- ogrenci.bolum
- firma.sehir
- staj.alan

Bu alanlar mevcut iş kuralları kapsamında
3NF ihlali oluşturmaz. Ancak aynı değerin
farklı biçimlerde yazılması filtreleme ve
karşılaştırma sonuçlarını etkileyebilir.

Gerektiğinde kontrollü değer listeleri veya
ayrı referans tabloları ekipçe değerlendirilebilir.

## 7. Sonuç

Mevcut şema ve tanımlanan işlevsel bağımlılıklar
esas alındığında yedi tablonun tamamı 1NF,
2NF ve 3NF koşullarını sağlamaktadır.

Çoktan çoğa ilişkiler ara tablolar ile
çözülmüş, kısmi ve geçişli bağımlılıklar
önlenmiştir.

Mevcut iş kuralları kapsamında normalizasyon
nedeniyle ek bir tablo ayrıştırmasına ihtiyaç
bulunmamaktadır.

Bu değerlendirme şema ve veri sözlüğü
üzerinden yapılmıştır. Veritabanının çalışma
zamanı testleri ayrıca gerçekleştirilecektir.

## 8. Kaynaklar

- sql/schema.sql (Hafta 2, şema v1)
- docs/veri-sozlugu.md (Bölüm 6 ve 7)
- GitHub Issue #12
- P2-07 Normalizasyon Analizi görevi

## 9. Sürüm geçmişi

| Sürüm | Açıklama |
|---|---|
| 1.0 | Yedi tablo için 1NF, 2NF, 3NF ve işlevsel bağımlılık analizi hazırlandı. |

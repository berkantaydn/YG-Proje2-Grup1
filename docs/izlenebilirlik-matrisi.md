# Staj ve Sektör Yetkinlik Haritası

## P2-16 — Gereksinim–Test İzlenebilirlik Matrisi ve Final Testleri

**Görev:** Issue #35 (P2-16) · **Rol:** Test/Kalite · **Hazırlayan:** Selin Özbay  
**Sürüm:** 1.2 (Hafta 4, 08.12.2026: PR #44 düzeltmeleri doğrulandı ve kapandı; yeni arayüz sonrası regresyon)

Bu belge her gereksinimin hangi testle doğrulandığını ve sonucun ne olduğunu gösterir. Satırlar [`gereksinimler.md`](gereksinimler.md) sürüm 1.1'deki kabul kriterleridir (AC). Test kimlikleri ve ayrıntıları [`test-plani.md`](test-plani.md) belgesindedir; Hafta 4'te eklenen testler Bölüm 6.14 – 6.16'dadır.

**Sonuç kısaca:** 13 FR'nin 42 kabul kriterinin **42'si de geçti**. 9 NFR'nin 7'si geçti, 2'si kısmen geçti (NFR-01 ve NFR-09; ikisinin nedeni de aynı Türkçe ı/I sınırı). Testlerde bulunan son üç hata (#31 sayfa başındaki boş satır, #40 teknik raporda tekrar eden bölüm, #43 öğrenci adında rakam) PR #44 ile düzeltildi, yeniden test edilerek doğrulandı ve kapandı. Açık hata kaydı yok. Firma şehrindeki aynı sorun (UY-67) PR #42 ile düzeltildi. Geriye yalnızca bilinen Türkçe ı/I sınırı kalıyor.

## 1. Final test çalıştırması

| Bilgi | Değer |
|---|---|
| Tarih | 08.12.2026 |
| Kod | `main`, commit `7c6c11f` (PR #37, #38, #39 birleştikten sonra) |
| Ortam | XAMPP: MariaDB 10.4.32, PHP 8.2.12 |
| Kurulum | Depo boş bir klasöre klonlandı; `.env.example` → `.env`; veri tabanı silinip `sql/schema.sql` ve `sql/seed.sql` ile sıfırdan kuruldu (KR-04) |
| Yöntem | Ekranlara form ve adres çubuğu istekleri gönderildi; her istekten sonra ekrandaki mesaj ve veri tabanındaki satırlar ayrı ayrı kontrol edildi. Raporlar bağımsız yeniden hesaplamayla doğrulandı (Hafta 3'teki yöntem). |

| Test grubu | Kontrol | Sonuç |
|---|---|---|
| Temiz kurulum (KR-04) | 7 tablo, örnek veri 4/12/9/6/8/31/27, 25 sayfanın hepsi açılıyor, PHP uyarısı yok | Geçti |
| Veri tabanı kısıtları (DB-01 – DB-28, yeniden) | 30 kontrol, iki modda | Uygulama modunda 29/30, phpMyAdmin modunda 27/30; Hafta 2 ile aynı, aynı testler (DB-02, DB-14, DB-24) |
| Hafta 4 ekran testleri (UY-01 – UY-06, UY-42 – UY-66, GV-02b) | 34 test; çoğu birden fazla girdiyle | 33 geçti; UY-51b bilinen ı/I sınırı |
| Eski ekran testlerinin tekrarı (RG-01) | Hafta 1–3'ten 10 test | 10/10 aynı sonuç |
| Raporların bağımsız doğrulaması (RG-02) | 324 rapor kontrolü, 19.110 filtre kombinasyonu, talep raporu | 0 fark |
| Performans (PF-01, PF-02) | 100 öğrenci, 50 staj, 30 yetkinlik, 1000 ilişki; 9 sayfa × 5 deneme | En yavaşı 0,04 sn (hedef 2 sn); 16.150 rapor kontrolü ve 108.810 filtre kombinasyonu, 0 fark |
| Güvenli sorgu incelemesi (GV-04, yeniden) | 39 PHP dosyası (Hafta 3'te 28) | Kullanıcı girdisi hiçbir yerde SQL metnine eklenmiyor |
| Test sonunda veri (VB-01) | Satır sayıları | Başlangıçla aynı (4/12/9/6/8/31/27) |
| Yeni arayüz sonrası regresyon (RG-03) | PR #45 ve #49 birleştikten sonra final test seti | 35/36, sonuç değişmedi; hiçbir sayfada PHP uyarısı yok |

## 2. Fonksiyonel gereksinimler (FR) → testler

**Sonuç** sütunu: Geçti = testlerin hepsi beklenen sonucu verdi. Kanıt sütunundaki görseller `docs/ekran-goruntuleri/` altındadır.

| FR | AC | Kabul kriteri (kısa) | Testler | Sonuç | Kanıt |
|---|---|---|---|---|---|
| FR-01 Öğrenci profili | AC-01.1 | Geçerli öğrenci eklenir, listede görünür | UY-42 | Geçti | [akis-11-ogrenci-eklendi](ekran-goruntuleri/akis-11-ogrenci-eklendi.png) |
| | AC-01.2 | Bölüm güncellenir, listede görünür | UY-43, UY-45b | Geçti | test-plani 6.14 |
| | AC-01.3 | Silinen kayıt listeden kalkar | UY-46, DB-27 | Geçti | test-plani 6.14 |
| | AC-01.4 | Aynı numara veya e-posta reddedilir | UY-05, UY-45, DB-10, DB-11 | Geçti | [final-ogrenci-ayni-no-eposta](ekran-goruntuleri/final-ogrenci-ayni-no-eposta.png) |
| FR-02 Öğrenci yetkinlik | AC-02.1 | SQL 2 eklenip 4 yapılır, 4 görünür | UY-53 | Geçti | [ogrenci-yetkinlik-ata](ekran-goruntuleri/ogrenci-yetkinlik-ata.png) |
| | AC-02.2 | Kaldırılan atama görünmez | UY-55 | Geçti | [ogrenci-yetkinlik-kaldir](ekran-goruntuleri/ogrenci-yetkinlik-kaldir.png) |
| | AC-02.3 | Aynı yetkinlik ikinci kez atanamaz | UY-54, DB-15 | Geçti | [final-ayni-yetkinlik-ikinci-kez](ekran-goruntuleri/final-ayni-yetkinlik-ikinci-kez.png) |
| | AC-02.4 | Düzey 0 veya 6 reddedilir, saklanmaz | UY-03, DB-17a, DB-17b, DB-18, DB-23 | Geçti | [final-ogrenci-duzey-hatasi](ekran-goruntuleri/final-ogrenci-duzey-hatasi.png) |
| FR-03 Profil özeti | AC-03.1 | SQL 4 ve PHP 3 doğru düzeylerle görünür | UY-56 | Geçti | test-plani 6.15 |
| | AC-03.2 | Yetkinliği olmayan öğrenci için açıklayıcı mesaj | UY-57 | Geçti | test-plani 6.15 |
| FR-04 Yetkinlik sözlüğü | AC-04.1 | Yeni yetkinlik listelenir | UY-22 | Geçti | test-plani 6.8 |
| | AC-04.2 | Kategori güncellemesi görünür | UY-23 | Geçti | test-plani 6.8 |
| | AC-04.3 | Kullanımdaki yetkinlik silinmez, mesaj verilir | UY-24, DB-26, RG-01 | Geçti | test-plani 6.8 |
| | AC-04.4 | Aynı adlı ikinci yetkinlik eklenemez | UY-19, DB-12, RG-01 | Geçti (bilinen sınır: UY-20, ı/I) | test-plani 6.8 |
| FR-05 Sektör | AC-05.1 | Sektör eklenir, açıklaması güncellenir | UY-49 | Geçti | test-plani 6.14 |
| | AC-05.2 | Bağlı firması olan sektör silinmez | UY-06, DB-25 | Geçti | [final-sektor-silinemez](ekran-goruntuleri/final-sektor-silinemez.png) |
| | AC-05.3 | Firması olmayan sektör silinir | UY-50 | Geçti | test-plani 6.14 |
| FR-06 Firma | AC-06.1 | Firma eklenir, şehir güncellenir | UY-13, UY-67 | Geçti (UY-67 düzeltmesi PR #42) | [firma-listesi](ekran-goruntuleri/firma-listesi.png) |
| | AC-06.2 | Olmayan sektörle kayıt reddedilir | UY-08, DB-06, RG-01 | Geçti | test-plani 6.7 |
| | AC-06.3 | Stajı olmayan firma silinir | UY-14 | Geçti | test-plani 6.7 |
| | AC-06.4 | Stajı olan firma silinince stajları da silinir; önce onay istenir | UY-15, DB-28 | Geçti | test-plani 6.7 |
| FR-07 Staj | AC-07.1 | Staj eklenir, durum kapalı yapılır, listede görünür | UY-64 | Geçti | test-plani 6.16 |
| | AC-07.2 | Silinen staj listeden kalkar | UY-66 | Geçti | test-plani 6.16 |
| | AC-07.3 | Ters tarih reddedilir | UY-04, DB-22, RG-01 | Geçti | test-plani 6.6 |
| | AC-07.4 | Durum yalnızca açık/kapalı | UY-65, DB-21 | Geçti | test-plani 6.16 |
| FR-08 Staj yetkinlik | AC-08.1 | SQL min 3 eklenip 4 yapılır, 4 görünür | UY-59 | Geçti | [staj-yetkinlik-guncelle](ekran-goruntuleri/staj-yetkinlik-guncelle.png) |
| | AC-08.2 | 6 değeri reddedilir | UY-60, DB-19 | Geçti | [staj-yetkinlik-hata-duzey](ekran-goruntuleri/staj-yetkinlik-hata-duzey.png) |
| | AC-08.3 | Kaldırılan beklenti görünmez | UY-62 | Geçti | test-plani 6.15 |
| | AC-08.4 | Aynı yetkinlik aynı staja ikinci kez eklenemez | UY-61, DB-16 | Geçti | test-plani 6.15 |
| FR-09 Öğrenci–staj boşluk analizi | AC-09.1 | Yetersiz / karşılanan / bulunmayan doğru | RP-01, UY-32, RG-01 | Geçti | [akis-07-eslestirme](ekran-goruntuleri/akis-07-eslestirme.png) |
| | AC-09.2 | Eksikler ayrı satırlarda | RP-02 (72 eşleşme), PF-02 (5000 eşleşme) | Geçti | test-plani 6.11 |
| | AC-09.3 | Beklentisiz staj için açıklayıcı mesaj | UY-34 | Geçti | test-plani 6.11 |
| FR-10 Filtreleme | AC-10.1 | Bütün seçili koşulları sağlayan stajlar | RP-10 (19.110 kombinasyon), UY-38, PF-02 | Geçti | test-plani 6.12 |
| | AC-10.2 | Filtre temizlenince liste eski haline döner | UY-38 | Geçti | test-plani 6.12 |
| | AC-10.3 | Sektör seçilince yalnızca o sektörün stajları | RP-10, UY-38 | Geçti | test-plani 6.12 |
| | AC-10.4 | Sonuç yoksa "sonuç bulunamadı" | UY-39 | Geçti | test-plani 6.12 |
| FR-11 Talep raporu | AC-11.1 | Talep sayısına göre azalan | RP-11, UY-40, PF-02 | Geçti | test-plani 6.12 |
| | AC-11.2 | Eşitlikte ad sırası, her seferinde aynı | RP-11 | Geçti | test-plani 6.12 |
| FR-12 Staj boşluk raporu | AC-12.1 | SQL 2 olan ve SQL kaydı olmayan öğrenci eksik görünür | RP-05 | Geçti | test-plani 6.11 |
| | AC-12.2 | SQL 4 olan öğrenci eksik görünmez | RP-05, UY-37 | Geçti | test-plani 6.11 |
| FR-13 Sektör karşılaştırma | AC-13.1 | Sektör beklentisi en yüksek minimum düzey; durumlar doğru | RP-03, RP-04, UY-35, PF-02 | Geçti | [akis-09-sektor-karsilastirma](ekran-goruntuleri/akis-09-sektor-karsilastirma.png) |
| | AC-13.2 | Stajı olmayan sektör için açıklayıcı mesaj | UY-36 | Geçti | test-plani 6.11 |

**Özet:** 42 / 42 kabul kriteri geçti. Her kriterin en az bir ekran (UY) veya rapor (RP) testi vardır; 13'ü ayrıca veri tabanı katmanında (DB) sınanmıştır.

## 3. Fonksiyonel olmayan gereksinimler (NFR) → testler

| NFR | Testler | Sonuç | Açıklama |
|---|---|---|---|
| NFR-01 Veri bütünlüğü | DB-01 – DB-24, UY-11, UY-21, UY-44, VB-01 | Kısmen geçti | Uygulama modunda 30 kontrolden 29'u geçti. Kalan DB-14: "YAZILIM" ile "Yazılım" farklı sayılıyor (bilinen ı/I sınırı, `sema-v1.md` karar 3). |
| NFR-02 İlişkisel silme | DB-25 – DB-28, UY-06, UY-15, UY-24, UY-46, UY-66 | Geçti | Bağlı kaydı olan sektör ve yetkinlik silinmiyor; öğrenci, firma ve staj silinince bağlı kayıtlar da siliniyor. |
| NFR-03 Performans ve doğruluk | PF-01, PF-02 | Geçti | Hedef veri hacmiyle (100/50/30/1000) 9 sayfanın her biri 5 denemede en çok 0,04 sn. Sonuçlar bağımsız hesapla aynı. |
| NFR-04 Girdi doğrulama | UY-01 – UY-05, UY-07 – UY-68 | Geçti | Boş alan, hatalı e-posta, geçersiz düzey ve sınıf, ters tarih, geçersiz kimlik: hepsinde anlaşılır mesaj, kayıt yok. Şehirde rakam (UY-67) PR #42 ile; sayfa başı (UY-41, #31) ve öğrenci adında rakam (UY-68, #43) PR #44 ile düzeldi ve yeniden test edildi. |
| NFR-05 Veri gizliliği | GV-05 | Geçti | Bütün örnek veri sentetik. E-posta yalnızca öğrenci yönetim ekranında görünüyor, raporlarda yok ([`veri-guvenligi.md`](veri-guvenligi.md)). |
| NFR-06 Güvenli sorgu | GV-01 – GV-04, GV-02b, UY-58, UY-63 | Geçti | 39 dosyanın kod incelemesi; formlara ve adres çubuğuna yazılan SQL enjeksiyonu denemelerinin hepsi reddedildi ya da düz metin olarak saklandı. |
| NFR-07 Kurulabilirlik | KR-01 – KR-04 | Geçti | Boş veri tabanında `schema.sql` + `seed.sql` hatasız; README adımlarıyla temiz klondan uygulama çalıştı. |
| NFR-08 Normalizasyon | NR-01 | Geçti | [`normalizasyon.md`](normalizasyon.md) her tablo için 1NF–3NF değerlendirmesi, bağımlılıklar ve serbest metin alanları açık noktası içeriyor; şema bununla uyumlu. |
| NFR-09 Karakter kodlaması | TR-01, UY-42, UY-49, DB-14, UY-20, UY-51b | Kısmen geçti | Türkçe karakterler ekleme, listeleme ve güncellemede bozulmuyor. Büyük harf karşılaştırmasında ı/I sınırı: "YAZILIM", "TAKIM ÇALIŞMASI" ikinci kayıt olarak eklenebiliyor. |

## 4. Bulgular ve hata kayıtları

| Bulgu | Test | Durum |
|---|---|---|
| `staj-filtre.php` ve `src/staj_filtre.php` `<?php`'den önce boş satırla başlıyor | UY-41 | **Düzeltildi ve kapandı: PR #44** (#31). Tampon kapalı sunucuda yeniden test edildi: yanıt `<!DOCTYPE` ile başlıyor, uyarı yok. |
| Türkçe ı/I büyük harf karşılaştırması | DB-14, UY-20, UY-51b | Bilinen sınır; ekip kararıyla issue açılmadı (`sema-v1.md` karar 3). Hafta 4'te sektör ekranında da aynı sonuç görüldü. |
| `docs/teknik-rapor-icerik.md` Bölüm 9 başlığı üç, içeriği iki kez yazılmış | Belge incelemesi | **Düzeltildi ve kapandı: PR #44** (#40). Bölüm 9 ve 9.1 birer kez kaldı, PR tablosu yerinde. |
| Firma şehri `12345` gibi rakam ve işaretleri kabul ediyordu | UY-67 | **Düzeltildi: PR #42** (Firma ekranı Test/Kalite rolünün kodu). Dalında yeniden test edildi, geçti; `main`'e birleşince geçerli. |
| Öğrenci ad, soyad ve bölüm alanları rakam ve işaret kabul ediyor (`12345`, `!!!`) | UY-68 | **Düzeltildi ve kapandı: PR #44** (#43). 12 hatalı girdi reddedildi, 14 geçerli girdi (Türkçe adlar dahil) kabul edildi; örnek verideki 9 öğrenci yeni kurala uyuyor. |
| `docs/ekran-goruntuleri/yetkinlik ekleme.png` adında boşluk var ve hiçbir belgede kullanılmıyor | Belge incelemesi | Öneri: yeniden adlandırılıp kullanım akışına bağlanması ya da silinmesi. Hata değil. |
| `veri-guvenligi.md` "e-posta hiçbir ekranda gösterilmez" diyordu; öğrenci listesi artık e-postayı gösteriyor | GV-05 yeniden | Bu PR'da düzeltildi (`veri-guvenligi.md` sürüm 1.1). Yönetim ekranında göstermek FR-01 için gerekli; raporlarda gösterilmiyor. |

Önceki haftaların hata kayıtları (#15, #16, #17, #21, #22) düzeltildi, doğrulandı ve kapandı ([`test-plani.md`](test-plani.md) Bölüm 7).

## 5. Bireysel katkı özeti — Selin Özbay (Test/Kalite)

Projede test ve kalite sorumlusu olarak çalıştım. Hafta 1'de test planının iskeletini ve ilk negatif test fikirlerini hazırladım (Issue #1). Hafta 2'de 28 veri tabanı kısıt testini phpMyAdmin'de tek tıkla çalışan bir betiğe (`sql/test-kisit.sql`) dönüştürüp iki SQL modunda çalıştırdım, Firma ekranlarını yazdım ve bütün ekranları test ettim (Issue #13, #16, PR #18, #23). Hafta 3'te ekibin rapor ve filtre ekranlarını, onların sorgularını kullanmadan bağımsız olarak doğruladım (324 rapor kontrolü, 19.110 filtre kombinasyonu) ve 28 PHP dosyasını güvenli sorgu açısından inceleyip veri güvenliği notunu yazdım (Issue #28, PR #32). Hafta 4'te uygulamayı sıfırdan kurup bütün ekranları yeniden test ettim, performansı hedef veri hacmiyle ölçtüm ve bu izlenebilirlik matrisini hazırladım (Issue #35). Bulduğum hataları issue olarak açtım (#15, #16, #17, #21, #22, #31, #40, #43) ve düzeltildikten sonra yeniden test ederek kapattım. Ekip arkadaşlarımın PR'larını test sonuçlarıyla birlikte inceledim. Son olarak uygulamanın arayüzünü "hat haritası" fikriyle yeniden tasarladım: ortak stil dosyası, düzey hattı ve gündüz/gece görünümü (PR #45, #49); kullanıcı kılavuzu ve kullanım akışındaki ekran görüntülerini yeni arayüzle yeniden aldım.

| Kanıt | Katkı |
|---|---|
| [PR #18](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/18) | Şema kısıt testleri (`sql/test-kisit.sql`) ve Firma CRUD |
| [PR #23](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/23) | Hafta 2 doğrulaması: kurulum, örnek veri, Yetkinlik ve staj detay testleri |
| [PR #32](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/32) | Hafta 3: eşleştirme, filtre ve rapor testleri, veri güvenliği notu |
| Issue #15, #16, #17, #21, #22, #31, #40, #43 | Testlerde ve incelemelerde bulunan hatalar |
| [PR #42](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/42) | Firma şehri doğrulaması (UY-67) |
| [PR #44](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/44) incelemesi | #31, #40, #43 düzeltmelerinin yeniden testi |
| Bu belge (Issue #35) | Final testleri ve izlenebilirlik matrisi |
| [PR #45](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/45), [PR #49](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/49) | Arayüz tasarımı: hat haritası, düzey hattı, gündüz/gece, renkler |
| [PR #46](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/46) | PR #44 düzeltmelerinin doğrulanması |

## 6. Kaynaklar

- [`gereksinimler.md`](gereksinimler.md) sürüm 1.1 (FR, AC, NFR kimlikleri), [`test-plani.md`](test-plani.md) sürüm 1.4, [`veri-guvenligi.md`](veri-guvenligi.md) sürüm 1.1, [`normalizasyon.md`](normalizasyon.md).
- `sql/schema.sql`, `sql/seed.sql`, `sql/test-kisit.sql`; `src/`, `public/` (`main`, commit `7c6c11f`).
- Dört Haftalık Eylem Planı, P2-16 ve Bölüm 5 (izlenebilirlik örneği); GitHub Issue #35.

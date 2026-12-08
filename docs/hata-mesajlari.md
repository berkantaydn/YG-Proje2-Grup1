# Staj ve Sektör Yetkinlik Haritası

## P2-10 — Hata Mesajları

**Görev:** Issue #14 · **Rol:** Dokümantasyon/Sunum · **Hazırlayan:** Çağrı Aydemir
**Sürüm:** 1.3 — Hafta 3: bütün CRUD ekranları (staj, firma, sektör, öğrenci, yetkinlik), yetkinlik atama, eşleştirme, filtre ve rapor ekranları

## 1. Amaç

Bu belge, uygulamanın ekranlarında görülebilecek bütün hata ve uyarı mesajlarını listeler. Her mesaj için **hangi durumda çıktığı** ve **kullanıcının ne yapması gerektiği** yazılmıştır. Mesaj metinleri koddakiyle birebir aynıdır.

Yeni bir ekran veya mesaj eklendiğinde bu belge de güncellenmelidir.

## 2. Mesajlar nasıl gösterilir?

| Tür | Görünüm | Ne zaman? |
|---|---|---|
| Form hatası | Formun üstünde **kırmızı kutu**; birden fazla hata varsa alt alta listelenir | Kaydet'e basıldığında girilen bilgi kurallara uymuyorsa. Form boşaltılmaz, kullanıcı yalnızca hatalı alanı düzeltir. |
| İşlem sonucu | Sayfanın üstünde **yeşil** (başarılı) veya **kırmızı** (başarısız) kutu | Ekleme, güncelleme veya silme sonrası başka sayfaya yönlendirildiğinde. Sayfa yenilenince kaybolur. |
| Onay penceresi | Tarayıcının açılır penceresi (Tamam / İptal) | Silme düğmesine basıldığında, kayıt silinmeden önce. |
| Bilgi | Düz metin | Liste boşsa veya bir bölüm henüz hazır değilse. |

**Güvenlik notu:** Veritabanının teknik hata metni (tablo adı, SQL ayrıntısı) kullanıcıya gösterilmez. `src/hata.php` teknik ayrıntıyı sunucu günlüğüne yazar (XAMPP: `C:\xampp\apache\logs\error.log`), kullanıcıya ise aşağıdaki anlaşılır mesajı verir. Tek istisna, kurulum aracı olan bağlantı testi sayfasıdır (Bölüm 11).

## 3. Veritabanı hata mesajları (`src/hata.php`)

Bu mesajlar bütün ekranlarda ortaktır. Uygulamanın kendi denetimleri (Bölüm 4) çoğu hatayı daha veritabanına gitmeden yakalar; bu mesajlar ikinci güvenlik katmanıdır.

| Kod | Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|---|
| 1062 | Bu kayıt zaten var; aynı değer ikinci kez girilemez. | Benzersiz olması gereken bir değer tekrar girildi: aynı firma, sektör veya yetkinlik adı; aynı öğrenci numarası veya e-posta; bir öğrenciye aynı yetkinliğin ikinci kez eklenmesi. Büyük/küçük harf ve ç/c, ş/s, ö/o farkları aynı sayılır ("SQL" = "sql", "Ödeme" = "odeme"). **Dikkat:** ı ile i farklı sayılır; "Yazılım" varken "Yazilim" ayrı bir kayıt olarak eklenebilir. | Listede o kaydın zaten olup olmadığına bakın. Varsa yenisini eklemek yerine mevcut kaydı düzenleyin; yoksa farklı bir ad girin. |
| 1451 | Bu kayıt başka kayıtlarla ilişkili olduğu için silinemez. Önce bağlı kayıtları kaldırın. | Kullanımdaki bir kayıt silinmek istendi: firması olan bir **sektör** ya da bir öğrenciye veya staja bağlı bir **yetkinlik**. | Önce bağlı kayıtları kaldırın ya da başka bir kayda bağlayın (ör. firmaları başka sektöre taşıyın), sonra silmeyi tekrar deneyin. |
| 1452 | Seçilen bağlı kayıt bulunamadı (geçersiz ilişki). | Formda seçilen firma, sektör veya yetkinlik bu arada başka biri tarafından silinmiş. | Sayfayı yenileyin ve açılır listeden güncel bir kayıt seçin. |
| 1048 / 1364 | Zorunlu bir alan boş bırakılamaz. | `*` işaretli zorunlu bir alan boş gönderildi. | `*` işaretli bütün alanları doldurun. |
| 1406 | Girilen değer alan için çok uzun. | Bir metin, alanın izin verdiği uzunluğu aştı. | Metni kısaltın. Sınırlar Bölüm 4'teki tabloda ve [veri sözlüğünde](veri-sozlugu.md) yazılıdır. |
| 1264 / 3819 / 4025 | Girilen değer izin verilen aralığın dışında. | Bir kısıt kuralı bozuldu: düzey 1–5 dışında, sınıf 1–6 dışında, durum açık/kapalı dışında ya da bitiş tarihi başlangıçtan önce (3819 MySQL'in, 4025 MariaDB'nin CHECK kodudur). 1264 ise sayının sütun tipinin sınırını aşmasıdır (ör. sınıfa 300 ya da eksi bir sayı yazılması). Formlar bu değerleri veritabanına gitmeden yakalar. | Değeri izin verilen aralıkta girin. |
| Diğer | Veritabanı işlemi tamamlanamadı. Bilgileri kontrol edip tekrar deneyin. | Yukarıdakilerin dışındaki her durum. En sık nedeni **veritabanına hiç bağlanılamamasıdır**: MySQL çalışmıyor, şema içe aktarılmamış ya da `.env` bilgileri yanlış. | Önce sayfayı yenileyin. Hata sürerse ana sayfadaki **bağlantı testi** sayfasını açın (Bölüm 11) ve README'deki [Sık karşılaşılan hatalar](../README.md#sık-karşılaşılan-hatalar) bölümüne bakın. |

## 4. Staj ekranları

### 4.1. Staj formu (`staj-form.php`) — form denetimleri

Kaynak: `src/staj.php` içindeki `staj_dogrula()`.

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| Firma seçmelisiniz. | Firma listesinde "— Firma seçin —" seçili bırakıldı. | Listeden bir firma seçin. |
| Başlık boş bırakılamaz. | Başlık alanı boş ya da yalnızca boşluk. | Pozisyon başlığını yazın (ör. "Backend Stajyeri"). |
| Başlık en fazla 150 karakter olabilir. | Başlık 150 karakteri aştı. | Başlığı kısaltın; ayrıntıları Açıklama alanına yazın. |
| Alan en fazla 80 karakter olabilir. | Alan 80 karakteri aştı. | Kısa bir alan adı yazın (ör. backend, veri, mobil). |
| Başlangıç tarihi geçerli bir tarih olmalıdır. | Tarih takvimde olmayan bir gün ya da YYYY-AA-GG dışında bir biçim. | Tarihi takvim düğmesinden seçin. |
| Bitiş tarihi geçerli bir tarih olmalıdır. | Aynı durum, bitiş tarihi için. | Tarihi takvim düğmesinden seçin. |
| Bitiş tarihi başlangıç tarihinden önce olamaz. | İki tarih de dolu ve bitiş, başlangıçtan önce. | Tarihleri kontrol edin; bitiş, başlangıçla aynı gün veya sonrası olmalı. |
| Durum açık veya kapalı olmalıdır. | Durum listesinde geçersiz bir değer gönderildi (normal kullanımda çıkmaz). | Sayfayı yenileyip Durum listesinden seçim yapın. |

Tarihler isteğe bağlıdır; boş bırakılırsa hata vermez.

### 4.2. Staj formu — sayfa düzeyindeki mesajlar

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| Staj eklemek için önce bir firma eklemelisiniz. *(Firmalar sayfasına git)* | Veritabanında hiç firma yok; form gösterilmez. | Bağlantıya tıklayıp önce bir firma ekleyin. |
| Staj kaydı bulunamadı. | Düzenlenmek istenen staj artık yok (silinmiş ya da adresteki `id` yanlış). Kullanıcı Stajlar listesine yönlendirilir. | Listeden güncel bir kaydı seçin. |
| ✅ Staj eklendi. / ✅ Staj güncellendi. | İşlem başarılı. | — |

### 4.3. Staj silme (`staj-sil.php`)

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| *Onay penceresi:* Bu staj kaydı ve bağlı yetkinlik beklentileri silinecek. Emin misiniz? | Listede **Sil** düğmesine basıldı. Staj silinirse ona bağlı beklenen yetkinlikler de silinir. | Emin değilseniz **İptal**'e basın. |
| Geçersiz kayıt. | Silme isteği geçerli bir staj kimliği içermiyor (normal kullanımda çıkmaz). | Stajlar listesinden tekrar deneyin. |
| Silinecek kayıt bulunamadı. | Staj zaten silinmiş (ör. iki sekmeden aynı anda silindi). | Listeyi yenileyin. |
| ✅ Staj silindi. | İşlem başarılı. | — |

### 4.4. Staj listesi ve detayı (`staj.php`, `staj-detay.php`)

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| Henüz staj kaydı yok. | Veritabanında staj yok. | **+ Yeni staj** ile kayıt ekleyin ya da örnek veriyi yükleyin. |
| Geçersiz kayıt. | Detay adresindeki `id` sayı değil. Kullanıcı Stajlar listesine yönlendirilir. | Listeden bir staja tıklayın. |
| Staj kaydı bulunamadı. | Detayı açılmak istenen staj yok. Kullanıcı Stajlar listesine yönlendirilir. | Listeden güncel bir staja tıklayın. |
| Bu staj için henüz beklenen yetkinlik tanımlanmamış. | Stajın `staj_yetkinlik` kaydı yok. Hata değil, bilgidir. | — |

## 5. Firma ekranları

Firma ekranları Selin Özbay'ın PR #18'iyle (Issue #13) eklenmiştir. Kaynak: `src/firma.php`, `public/firma*.php`.

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| Firma adı boş bırakılamaz. | Ad alanı boş. | Firma adını yazın. |
| Firma adı en fazla 150 karakter olabilir. | Ad 150 karakteri aştı. | Adı kısaltın. |
| Sektör seçmelisiniz. | Sektör seçilmedi. | Listeden bir sektör seçin. |
| Şehir en fazla 80 karakter olabilir. | Şehir 80 karakteri aştı. | Şehir adını kısaltın. |
| Şehir yalnızca harflerden oluşmalıdır (boşluk, nokta, kesme işareti ve tire kullanılabilir). | Şehir alanına rakam veya başka işaret yazıldı (ör. `12345`, `06 Ankara`). | Şehir adını harflerle yazın (ör. İstanbul, Afyon-Karahisar). |
| Web sitesi en fazla 200 karakter olabilir. | Adres 200 karakteri aştı. | Daha kısa bir adres girin. |
| Web sitesi http:// veya https:// ile başlayan geçerli bir adres olmalıdır. | Adres `http://` veya `https://` ile başlamıyor ya da geçersiz. | Adresi `https://` ile başlayacak şekilde yazın. |
| Firma eklemek için önce bir sektör eklemelisiniz. *(Sektörler sayfasına git)* | Veritabanında hiç sektör yok. | Önce bir sektör ekleyin. |
| Firma kaydı bulunamadı; silinmiş olabilir. | Düzenlenmek istenen firma yok. | Listeden güncel bir kaydı seçin. |
| "…" adıyla kayıtlı bir firma zaten var. Farklı bir ad girin. | Aynı adla ikinci firma eklendi (UNIQUE, kod 1062). | Mevcut firmayı düzenleyin ya da farklı ad girin. |
| *Onay penceresi* (bağlı staj sayısını gösterir) | Firma **Sil** düğmesine basıldı. Firma silinirse **bağlı bütün stajlar da silinir** (CASCADE). | Pencerede yazan staj sayısını kontrol edin. |
| ✅ Firma silindi. / ✅ Firma ve bağlı N staj silindi. | İşlem başarılı; ikincisi bağlı stajlar da silindiyse çıkar. | — |

## 6. Sektör ekranları

Kaynak: `src/sektor.php`, `public/sektor*.php` (Issue #29).

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| Sektör adı boş bırakılamaz. | Ad alanı boş ya da yalnızca boşluk. | Sektör adını yazın (ör. "Sağlık Bilişimi"). |
| Sektör adı en fazla 100 karakter olabilir. | Ad 100 karakteri aştı. | Adı kısaltın; ayrıntıyı Açıklama alanına yazın. |
| Açıklama en fazla 255 karakter olabilir. | Açıklama 255 karakteri aştı. | Açıklamayı kısaltın. |
| "…" adıyla kayıtlı bir sektör zaten var. Farklı bir ad girin. | Aynı adla ikinci sektör eklenmek ya da bir sektörün adı başka bir sektörün adı yapılmak istendi (UNIQUE, kod 1062). Büyük/küçük harf farkı aynı sayılır ("yazılım" = "Yazılım"). | Listede o sektör zaten varsa onu kullanın; yoksa farklı bir ad girin. |
| Sektör kaydı bulunamadı; silinmiş olabilir. | Düzenlenmek istenen sektör artık yok. Kullanıcı Sektörler listesine yönlendirilir. | Listeden güncel bir kaydı seçin. |
| **Bu sektöre bağlı N firma olduğu için silinemez. Önce bu firmaları başka bir sektöre taşıyın veya silin.** | Firması olan bir sektörde **Sil**'e basıldı (RESTRICT). Sektör silinmez, hiçbir veri kaybolmaz. Listedeki **Firma** sütunu bağlı firma sayısını gösterir. | Firmalar sayfasında o firmaları **Düzenle** ile başka bir sektöre taşıyın ya da silin; sonra sektörü yeniden silmeyi deneyin. |
| *Onay penceresi:* "…" sektörü silinecek. Emin misiniz? | Firması olmayan bir sektörde **Sil**'e basıldı. | Emin değilseniz **İptal**'e basın. |
| Geçersiz kayıt. / Silinecek kayıt bulunamadı. | Silme isteği geçerli bir kimlik içermiyor ya da sektör zaten silinmiş. | Listeyi yenileyip tekrar deneyin. |
| Henüz sektör kaydı yok. | Veritabanında sektör yok. | **+ Yeni sektör** ile ekleyin. |
| ✅ Sektör eklendi. / ✅ Sektör güncellendi. / ✅ Sektör silindi. | İşlem başarılı. | — |

## 7. Öğrenci ekranları

Kaynak: `src/ogrenci.php`, `public/ogrenci*.php` (Issue #29). Formun üstündeki not, yalnızca sentetik veri girilmesi gerektiğini hatırlatır (NFR-05).

### 7.1. Öğrenci formu (`ogrenci-form.php`)

Biçim denetimleri tek seferde yapılır; birden fazla hata varsa hepsi birlikte listelenir. Biçim doğruysa numara ve e-posta tekrarı denetlenir; ikisi de tekrar ediyorsa iki mesaj birlikte görünür.

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| Öğrenci numarası boş bırakılamaz. | Numara alanı boş. | Numarayı yazın (ör. S0010). |
| Öğrenci numarası en fazla 20 karakter olabilir. | Numara 20 karakteri aştı. | Numarayı kısaltın. |
| Ad boş bırakılamaz. / Soyad boş bırakılamaz. | Ad veya soyad boş. | İkisini de doldurun. |
| Ad en fazla 50 karakter olabilir. / Soyad en fazla 50 karakter olabilir. | Ad veya soyad 50 karakteri aştı. | Kısaltın. |
| E-posta boş bırakılamaz. | E-posta boş. | E-posta adresini yazın. |
| E-posta en fazla 100 karakter olabilir. | E-posta 100 karakteri aştı. | Daha kısa bir adres girin. |
| E-posta geçerli bir adres olmalıdır (ör. ad.soyad@example.com). | Adreste `@` yok ya da biçimi geçersiz. Tarayıcı da göndermeden önce uyarabilir. | Adresi `ad.soyad@example.com` biçiminde yazın. |
| Bölüm en fazla 100 karakter olabilir. | Bölüm 100 karakteri aştı. | Kısaltın. |
| Ad yalnızca harf, boşluk, tire, kesme işareti ve nokta içerebilir; rakam ve diğer işaretler kullanılamaz. | Ad rakamla ya da işaretle başlıyor veya `@ ! # $ % < > ;` gibi izin verilmeyen karakter içeriyor (ör. `Ali1`, `@@@`). Ad harfle başlamalıdır. | Adı yalnızca harflerle yazın (ör. Ayşe Nur, Çağrı, O'Brien). |
| Soyad yalnızca harf, boşluk, tire, kesme işareti ve nokta içerebilir; rakam ve diğer işaretler kullanılamaz. | Aynı durum, soyad için. | Soyadı yalnızca harflerle yazın (ör. Öztürk-Kaya). |
| Bölüm yalnızca harf, boşluk ve - . ' & / ( ) , işaretlerini içerebilir; rakam kullanılamaz. | Bölüm rakam ya da izin verilmeyen işaret içeriyor (ör. `Bilgisayar 2`, `!!!`). Bölüm boş bırakılabilir. | Bölüm adını harflerle yazın (ör. Elektrik-Elektronik Mühendisliği (İngilizce)). |
| Sınıf 1 ile 6 arasında bir sayı olmalıdır. | Sınıf 0, 7, negatif, ondalıklı ya da sayı değil. Tarayıcı da 1–6 dışını göndermeden önce uyarabilir. Sınıf boş bırakılabilir. | 1–6 arasında bir tam sayı girin ya da boş bırakın. |
| "…" numaralı bir öğrenci zaten var. Farklı bir numara girin. | Numara başka bir öğrencide kayıtlı (UNIQUE, kod 1062). Büyük/küçük harf farkı aynı sayılır ("s0001" = "S0001"). Düzenlemede öğrencinin kendi numarası sorun çıkarmaz. | Öğrenciler listesinde numarayı kontrol edin; kayıt zaten varsa onu düzenleyin. |
| "…" e-posta adresi başka bir öğrencide kayıtlı. Farklı bir adres girin. | E-posta başka bir öğrencide kayıtlı (UNIQUE, kod 1062). | Farklı bir adres girin. |
| Öğrenci kaydı bulunamadı; silinmiş olabilir. | Düzenlenmek istenen öğrenci artık yok. Kullanıcı Öğrenciler listesine yönlendirilir. | Listeden güncel bir kaydı seçin. |
| ✅ Öğrenci eklendi. / ✅ Öğrenci güncellendi. | İşlem başarılı. | — |

### 7.2. Öğrenci silme ve liste (`ogrenci-sil.php`, `ogrenci.php`)

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| *Onay penceresi:* "Ad Soyad" ve N yetkinlik kaydı silinecek. Emin misiniz? | Yetkinlik kaydı olan bir öğrencide **Sil**'e basıldı. Öğrenci silinirse yetkinlik kayıtları da silinir (CASCADE). Yetkinliği yoksa pencere yalnızca öğrencinin silineceğini söyler. | Emin değilseniz **İptal**'e basın. |
| ✅ Öğrenci ve N yetkinlik kaydı silindi. / ✅ Öğrenci silindi. | İşlem başarılı; ilki bağlı yetkinlik kayıtları da silindiyse çıkar. | — |
| Geçersiz kayıt. / Silinecek kayıt bulunamadı. | Silme isteği geçerli bir kimlik içermiyor ya da öğrenci zaten silinmiş. | Listeyi yenileyip tekrar deneyin. |
| Henüz öğrenci kaydı yok. | Veritabanında öğrenci yok. | **+ Yeni öğrenci** ile ekleyin. |

## 8. Yetkinlik ekranları

Kaynak: `src/yetkinlik.php`, `public/yetkinlik*.php` (Issue #12, Hilal Akça).

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| Yetkinlik adı boş bırakılamaz. | Ad boş. | Yetkinlik adını yazın (ör. SQL). |
| Yetkinlik adı en fazla 100 karakter olabilir. | Ad 100 karakteri aştı. | Kısaltın. |
| Kategori en fazla 50 karakter olabilir. | Kategori 50 karakteri aştı. | Kısaltın. |
| Açıklama en fazla 255 karakter olabilir. | Açıklama 255 karakteri aştı. | Kısaltın. |
| Bu kayıt zaten var; aynı değer ikinci kez girilemez. | Aynı adla ikinci yetkinlik (Bölüm 3, kod 1062). | Mevcut yetkinliği kullanın ya da farklı ad girin. |
| **Bu yetkinlik öğrenci veya staj kayıtlarında kullanıldığı için silinemez.** | Bir öğrencide ya da bir stajın beklentisinde kayıtlı olan yetkinlik silinmek istendi (RESTRICT, kod 1451). | Önce o kayıtlardan yetkinliği kaldırın. |
| *Onay penceresi:* Bu yetkinliği silmek istediğinizden emin misiniz? | **Sil**'e basıldı. | Emin değilseniz **İptal**'e basın. |
| Yetkinlik kaydı bulunamadı. / Geçersiz yetkinlik kimliği. | Kayıt artık yok ya da kimlik geçersiz. | Listeden tekrar seçin. |
| ✅ Yetkinlik eklendi. / güncellendi. / silindi. | İşlem başarılı. | — |

## 9. Eşleştirme, filtre ve rapor ekranları

Kaynak: `src/eslestirme.php`, `public/eslestirme.php`, `public/sektor-karsilastirma.php`, `public/bosluk-raporu.php` (Issue #25, Berkant Aydın) ve `public/staj-filtre.php`, `public/talep-raporu.php` (P2-11, Hilal Akça). Bu ekranlar yalnızca okur; veri değiştirmez. Ayrıntı: [eşleştirme ve raporlar](eslestirme-raporlari.md), [sorgu örnekleri](sorgu-ornekleri.md).

| Ekran | Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|---|
| Eşleştirme | Karşılaştırma için hem öğrenci hem staj seçmelisiniz. | **Karşılaştır**'a yalnızca biri seçilerek basıldı. | İki listeden de seçim yapın. |
| Sektör karşılaştırma | Karşılaştırma için hem öğrenci hem sektör seçmelisiniz. | Aynı durum, sektör ekranında. | İki listeden de seçim yapın. |
| Boşluk raporu | Rapor için bir staj seçmelisiniz. | Staj seçilmeden rapor istendi. | Bir staj seçin. |
| Üçü de | Geçersiz seçim. Listeden … seçin. | Adres çubuğundaki kimlik sayı değil (ör. `abc`, `1 OR 1=1`). | Seçimi listeden yapın. |
| Üçü de | Seçilen öğrenci / staj / sektör bulunamadı. | Kayıt bu arada silinmiş ya da adresteki kimlik yok. | Sayfayı yenileyip listeden seçin. |
| Eşleştirme, boşluk raporu | Bu staj için henüz beklenen yetkinlik tanımlanmamış; karşılaştırma yapılamıyor. / … rapor oluşturulamıyor. | Stajın `staj_yetkinlik` kaydı yok. Hata değil, bilgidir. | Başka bir staj seçin. |
| Sektör karşılaştırma | Bu sektörde henüz staj ya da beklenen yetkinlik tanımlanmamış; karşılaştırma yapılamıyor. | Sektörde staj yok ya da stajların beklentisi yok. | Başka bir sektör seçin. |
| Boşluk raporu | Eksiği olan öğrenci yok. | O yetkinlikte bütün öğrenciler beklentiyi karşılıyor. Hata değil, bilgidir. | — |
| Staj filtreleme | Geçersiz filtre değeri. | Adres çubuğundaki yetkinlik, firma veya sektör kimliği sayı değil ya da minimum düzey 1–5 dışında (ör. `min_duzey=9`). | Filtreleri sayfadaki listelerden seçin. |
| Staj filtreleme | Geçersiz alan. | Adresteki alan değeri listede olmayan bir değer (ör. `' OR 1=1`). | Alanı listeden seçin. |
| Staj filtreleme, talep raporu | Sonuç bulunamadı. | Seçilen filtrelere uyan staj ya da raporda gösterilecek yetkinlik yok (ör. Yazılım sektörü + oyun alanı). Hata değil, bilgidir. | Filtrelerin bir kısmını kaldırın. |

## 10. Yetkinlik atama ekranları (FR-02, FR-08)

Kaynak: `src/yetkinlik_atama.php` (Issue #33, Berkant Aydın).

Ekranlar: `public/staj-yetkinlik.php` (stajın beklediği yetkinlikler) ve `public/ogrenci-yetkinlik.php` (öğrencinin yetkinlikleri). Bunlar projedeki çoktan çoğa ilişkilerin (staj_yetkinlik, ogrenci_yetkinlik) uygulama içinden yönetildiği yerlerdir.

| Durum | Kullanıcıya gösterilen mesaj |
|---|---|
| Düzey boş | Düzey boş bırakılamaz; 1 ile 5 arasında bir sayı girin. |
| Düzey 1–5 dışında / sayı değil | Düzey 1 ile 5 arasında bir tam sayı olmalıdır. |
| Aynı yetkinlik ikinci kez eklenmek istenirse | Bu yetkinlik zaten ekli; ikinci kez eklenemez. Düzeyini aşağıdaki listeden güncelleyebilirsiniz. |
| Yetkinlik seçilmedi | Eklemek için bir yetkinlik seçmelisiniz. |
| Olmayan staj/öğrenci | Staj (Öğrenci) kaydı bulunamadı. |
| Olmayan yetkinlik | Seçilen bağlı kayıt bulunamadı (geçersiz ilişki). |
| Başarılı işlemler | Yetkinlik beklentisi eklendi / Minimum düzey güncellendi / Yetkinlik beklentisi kaldırıldı (öğrencide: atandı / Düzey güncellendi / atama kaldırıldı). |

Değişiklikler yalnızca POST ile yapılır, işlemden sonra sayfa yeniden açılır (PRG). Testler: 64 otomatik kontrol, AC-02.1–02.4 ve AC-08.1–08.4 dahil.

## 11. Ana sayfa, menü ve bağlantı testi

| Ekran | Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|---|
| Ana sayfa | Veritabanı işlemi tamamlanamadı... Kurulumu kontrol etmek için bağlantı testi sayfasını açın. | Kayıt sayıları okunamadı; genellikle veritabanına bağlanılamıyor. | Bağlantıya tıklayıp bağlantı testini açın. |
| Ana sayfa | Bu bölüm hazırlanıyor. | Bölümün sayfası henüz yazılmamış. Hata değil, bilgidir. Hafta 3 itibarıyla beş bölümün de sayfası olduğundan görünmez. | — |
| Üst menü | *(hazırlanıyor)* etiketi | Menüdeki bir sayfa henüz yok. Hafta 3 itibarıyla görünmez. | — |
| Bağlantı testi | Bağlantı hatası: *(teknik metin)* | Veritabanına bağlanılamadı. Bu sayfa kurulum aracı olduğu için teknik metni gösterir. | Metne göre README'deki [Sık karşılaşılan hatalar](../README.md#sık-karşılaşılan-hatalar) tablosuna bakın. |
| Bağlantı testi | Henüz tablo yok. `sql/schema.sql` dosyasını phpMyAdmin'den içe aktarın. | Bağlantı var ama şema kurulmamış. | README'deki kurulum adımı 4'ü uygulayın. |

## 12. Sürüm geçmişi


| Sürüm | Değişiklik |
|---|---|
| 1.0 | İlk sürüm: ortak veritabanı mesajları, staj ekranları, staj detay, firma ekranları, ana sayfa ve bağlantı testi. |
| 1.1 | Sektör ve öğrenci ekranları (#29), yetkinlik ekranları (#12), eşleştirme ve rapor ekranları (#25), staj filtreleme ve talep raporu (P2-11) eklendi. 1264 hata kodu (DB-23) eklendi. Ana sayfa ve menü bölümü güncellendi. |
| 1.2 | Yetkinlik atama ekranları (#33, Berkant Aydın) Bölüm 10 olarak eklendi; PR #29 ile birleştirme sırasında bölümler yeniden numaralandı. |
| 1.3 | Firma şehri doğrulama mesajı (PR #42, Selin Özbay) eklendi. |

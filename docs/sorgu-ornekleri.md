# SQL Sorgu Örnekleri

## P2-11 — JOIN sorguları ve staj filtreleme

İlgili görev: Issue #27
İlgili gereksinimler: FR-10, FR-11

## 1. Sektöre göre staj filtreleme

```sql
SELECT s.baslik, f.ad AS firma_ad,
       sk.ad AS sektor_ad, s.alan
FROM staj s
JOIN firma f ON f.firma_id = s.firma_id
JOIN sektor sk ON sk.sektor_id = f.sektor_id
WHERE sk.ad = 'Yazılım';
```

Amaç: Yazılım sektöründeki stajları listelemek.

Beklenen sonuç: 4 staj.
Gerçekleşen sonuç: 4 staj.
Test durumu: Başarılı.

## 2. Sektör ve alan filtreleme

```sql
SELECT s.baslik, f.ad AS firma_ad,
       sk.ad AS sektor_ad, s.alan
FROM staj s
JOIN firma f ON f.firma_id = s.firma_id
JOIN sektor sk ON sk.sektor_id = f.sektor_id
WHERE sk.ad = 'Yazılım'
AND s.alan = 'backend';
```

Amaç: Birden fazla filtreyi AND mantığıyla uygulamak.

Beklenen sonuç: 2 staj.
Gerçekleşen sonuç: 2 staj.
Test durumu: Başarılı.

## 3. Yetkinlik ve minimum düzey filtreleme

```sql
SELECT s.baslik, y.ad, sy.min_duzey
FROM staj s
JOIN staj_yetkinlik sy
    ON sy.staj_id = s.staj_id
JOIN yetkinlik y
    ON y.yetkinlik_id = sy.yetkinlik_id
WHERE y.ad = 'SQL'
AND sy.min_duzey >= 3;
```

Amaç: SQL yetkinliği için minimum düzeyi
3 ve üzeri olan stajları listelemek.

Beklenen sonuç: 4 staj.
Gerçekleşen sonuç: 4 staj.
Test durumu: Başarılı.

Listelenen stajlar:

- Backend Geliştirici Stajyeri (3)
- Backend Stajyeri (4)
- Full Stack Stajyeri (3)
- Veri Analizi Stajyeri (4)

SQL düzeyi 2 olan Bulut Altyapı Stajyeri
sonuçlara dahil edilmemiştir.

## 4. Yetkinlik talep raporu

```sql
SELECT y.yetkinlik_id, y.ad, y.kategori,
       COUNT(DISTINCT sy.staj_id) AS staj_sayisi
FROM yetkinlik y
LEFT JOIN staj_yetkinlik sy
    ON sy.yetkinlik_id = y.yetkinlik_id
GROUP BY y.yetkinlik_id, y.ad, y.kategori
ORDER BY staj_sayisi DESC, y.ad ASC;
```

Amaç: Yetkinlikleri talep eden farklı staj
sayısına göre sıralamak.

Eşitlik durumunda yetkinlik adına göre
alfabetik sıralama yapılır.

Test sonucu:

| Yetkinlik | Talep eden staj sayısı |
|---|---:|
| SQL | 5 |
| Git | 4 |
| PHP | 4 |
| HTML/CSS | 3 |
| Docker | 2 |
| JavaScript | 2 |
| Python | 2 |
| C# | 1 |
| İngilizce | 1 |
| REST API | 1 |
| Takım Çalışması | 1 |
| Veri Analizi | 1 |

Toplam 12 yetkinlik listelenmiştir.

SQL yetkinliğinin 5 farklı staj tarafından
talep edildiği phpMyAdmin üzerinden doğrulanmıştır.

## 5. Filtreleme test senaryoları

| Test | Beklenen sonuç | Gerçekleşen sonuç | Durum |
|---|---|---|---|
| Filtresiz listeleme | 8 staj | 8 staj | Başarılı |
| Yazılım sektörü | 4 staj | 4 staj | Başarılı |
| Yazılım + backend | 2 staj | 2 staj | Başarılı |
| SQL + minimum düzey 3 | 4 staj | 4 staj | Başarılı |
| Beş filtrenin birlikte kullanılması | 1 staj | 1 staj | Başarılı |
| Uyumsuz firma ve sektör | Sonuç bulunamadı | Sonuç bulunamadı | Başarılı |
| Geçersiz firma_id=abc | Hata mesajı | Geçersiz filtre değeri | Başarılı |
| Filtreleri temizleme | 8 staj | 8 staj | Başarılı |
| Staj detay bağlantısı | Detay sayfası | Detay sayfası | Başarılı |

## 6. Güvenlik

- PDO prepare ve execute kullanılır.
- Sayısal filtre parametreleri doğrulanır.
- Geçersiz filtre değerleri reddedilir.
- Sorgular salt okunurdur.
- Birden fazla filtre AND mantığıyla uygulanır.
- Yetkinlik ve minimum düzey koşulları aynı
  yetkinlik kaydı üzerinde değerlendirilir.
- Kullanıcı girdileri doğrudan SQL sorgusuna
  eklenmemelidir.

## 7. İlgili dosyalar

- src/staj_filtre.php
- public/staj-filtre.php
- src/yetkinlik_raporu.php
- public/talep-raporu.php
- docs/gereksinimler.md
- docs/sorgu-ornekleri.md

## 8. Test kanıtları

Test ekran görüntüleri docs/ekran-goruntuleri/
klasöründe saklanır.

## 9. Sonuç

Staj filtreleme ve yetkinlik talep raporu
için gerçekleştirilen arayüz testleri başarılıdır.

SQL yetkinliğinin talep sayısı veritabanı
üzerinden doğrulanmıştır.

Görev ekip incelemesine ve onayına sunulacaktır.
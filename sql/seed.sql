-- P2-08: Sentetik başlangıç verileri (Issue #12)
-- schema.sql sonrasında boş tablolarda çalıştırılır.

SET NAMES utf8mb4;
USE staj_yetkinlik;

SET SESSION sql_mode = CONCAT_WS(',', NULLIF(@@SESSION.sql_mode, ''), 'STRICT_ALL_TABLES');

START TRANSACTION;

-- 1. SEKTOR (4 kayıt)

INSERT INTO sektor (sektor_id, ad, aciklama) VALUES
(1, 'Yazılım', 'Yazılım geliştirme ve bilişim hizmetleri'),
(2, 'Finans Teknolojileri', 'Bankacılık ve ödeme sistemleri yazılımları'),
(3, 'Oyun', 'Dijital oyun geliştirme'),
(4, 'E-Ticaret', 'Çevrim içi satış ve pazar yeri platformları');

-- 2. YETKINLIK (12 kayıt)

INSERT INTO yetkinlik (yetkinlik_id, ad, kategori, aciklama) VALUES
(1, 'SQL', 'Veri tabanı', 'İlişkisel veri tabanı sorgulama'),
(2, 'PHP', 'Backend', 'Sunucu taraflı web geliştirme'),
(3, 'JavaScript', 'Frontend', 'Tarayıcı tarafı programlama'),
(4, 'HTML/CSS', 'Frontend', 'Web sayfası yapısı ve biçimlendirme'),
(5, 'Docker', 'DevOps', 'Konteyner tabanlı dağıtım'),
(6, 'Git', 'Araç', 'Sürüm kontrolü ve ekip içi kod paylaşımı'),
(7, 'Python', 'Backend', 'Genel amaçlı programlama ve betik yazımı'),
(8, 'C#', 'Oyun', 'Unity ile oyun programlama'),
(9, 'Veri Analizi', 'Veri', 'Veriden özet, rapor ve çıkarım üretme'),
(10, 'REST API', 'Backend', 'Web servis tasarımı ve kullanımı'),
(11, 'Takım Çalışması', 'Kişisel', 'Ekip içinde iş birliği ve iletişim'),
(12, 'İngilizce', 'Kişisel', 'Teknik belge okuma ve yazışma');

-- 3. OGRENCI (9 kayıt)

INSERT INTO ogrenci (ogrenci_id, ogrenci_no, ad, soyad, email, bolum, sinif) VALUES
(1, 'S0001', 'Deniz', 'Örnek', 'deniz.ornek@example.com', 'Yazılım Geliştirme', 3),
(2, 'S0002', 'Ada', 'Deneme', 'ada.deneme@example.com', 'Yazılım Geliştirme', 3),
(3, 'S0003', 'Efe', 'Kurgu', 'efe.kurgu@example.com', 'Bilgisayar Mühendisliği', 4),
(4, 'S0004', 'Elif', 'Taslak', 'elif.taslak@example.com', 'Yazılım Geliştirme', 2),
(5, 'S0005', 'Kaan', 'Model', 'kaan.model@example.com', 'Bilgisayar Mühendisliği', 3),
(6, 'S0006', 'Zeynep', 'Prototip', 'zeynep.prototip@example.com', 'Yönetim Bilişim Sistemleri', 2),
(7, 'S0007', 'Can', 'Pilot', 'can.pilot@example.com', 'Yazılım Geliştirme', 1),
(8, 'S0008', 'Defne', 'Sentetik', 'defne.sentetik@example.com', 'Yazılım Geliştirme', 4),
(9, 'S0009', 'Arda', 'Demo', 'arda.demo@example.com', 'Bilgisayar Mühendisliği', 1);

-- 4. FIRMA (6 kayıt)

INSERT INTO firma (firma_id, ad, sektor_id, sehir, web_sitesi) VALUES
(1, 'Örnek Yazılım A.Ş.', 1, 'Ankara', 'https://www.ornek-yazilim.example'),
(2, 'Kuzey Bulut Bilişim Ltd.', 1, 'İstanbul', 'https://www.kuzey-bulut.example'),
(3, 'Pusula Ödeme Teknolojileri A.Ş.', 2, 'İstanbul', 'https://www.pusula-odeme.example'),
(4, 'Liman Oyun Stüdyosu', 3, 'İzmir', 'https://www.liman-oyun.example'),
(5, 'Atlas Pazar E-Ticaret A.Ş.', 4, 'Bursa', 'https://www.atlas-pazar.example'),
(6, 'Karadeniz Kod Atölyesi Ltd.', 1, 'Trabzon', 'https://www.karadeniz-kod.example');

-- 5. STAJ (8 kayıt)

INSERT INTO staj (staj_id, firma_id, baslik, aciklama, alan, baslangic_tarihi, bitis_tarihi, durum) VALUES
(1, 1, 'Backend Stajyeri', 'Web servisleri ve veri tabanı katmanı geliştirme', 'backend', '2027-06-14', '2027-08-13', 'acik'),
(2, 1, 'Frontend Stajyeri', 'Kullanıcı arayüzü ekranları geliştirme', 'frontend', '2027-06-14', '2027-08-13', 'acik'),
(3, 2, 'Bulut Altyapı Stajyeri', 'Konteyner ve dağıtım süreçlerine destek', 'devops', '2027-07-01', '2027-08-30', 'acik'),
(4, 3, 'Veri Analizi Stajyeri', 'Ödeme verilerinden rapor üretme', 'veri', '2027-06-21', '2027-09-17', 'acik'),
(5, 3, 'Backend Geliştirici Stajyeri', 'Ödeme API''leri geliştirme', 'backend', '2027-07-05', '2027-09-03', 'acik'),
(6, 4, 'Oyun Programlama Stajyeri', 'Unity ile oynanış mekaniği geliştirme', 'oyun', '2027-06-28', '2027-08-27', 'acik'),
(7, 5, 'Full Stack Stajyeri', 'Satıcı yönetim paneli geliştirme', 'fullstack', '2027-06-14', '2027-09-10', 'acik'),
(8, 6, 'Web Geliştirme Stajyeri', 'Kurumsal web siteleri geliştirme (geçmiş dönem)', 'backend', '2026-07-01', '2026-08-28', 'kapali');

-- 6. OGRENCI_YETKINLIK (31 kayıt)

INSERT INTO ogrenci_yetkinlik (ogrenci_id, yetkinlik_id, duzey) VALUES
(1, 1, 2),
(1, 2, 3),
(1, 4, 3),
(1, 6, 2),
(2, 3, 4),
(2, 4, 4),
(2, 6, 3),
(2, 1, 2),
(3, 7, 4),
(3, 1, 4),
(3, 9, 3),
(3, 12, 4),
(4, 8, 3),
(4, 6, 2),
(4, 11, 4),
(4, 12, 2),
(5, 5, 2),
(5, 6, 3),
(5, 7, 3),
(5, 1, 3),
(6, 1, 3),
(6, 2, 2),
(6, 4, 3),
(6, 3, 2),
(7, 4, 2),
(8, 2, 4),
(8, 1, 4),
(8, 10, 3),
(8, 5, 2),
(8, 12, 3),
(8, 6, 3);

-- 7. STAJ_YETKINLIK (27 kayıt)

INSERT INTO staj_yetkinlik (staj_id, yetkinlik_id, min_duzey) VALUES
(1, 1, 4),
(1, 2, 3),
(1, 5, 2),
(2, 3, 3),
(2, 4, 3),
(2, 6, 2),
(3, 5, 3),
(3, 6, 3),
(3, 7, 2),
(3, 1, 2),
(4, 1, 4),
(4, 7, 3),
(4, 9, 3),
(5, 2, 3),
(5, 10, 3),
(5, 1, 3),
(5, 12, 3),
(6, 8, 3),
(6, 6, 2),
(6, 11, 3),
(7, 2, 2),
(7, 3, 3),
(7, 1, 3),
(7, 4, 2),
(8, 2, 2),
(8, 4, 2),
(8, 6, 1);

COMMIT;

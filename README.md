# Emsal Karar Arama ve Yönetim Platformu

Bu proje, avukatların emsal karar arayabileceği, aboneliklerini yönetebileceği ve ofis süreçlerini tek panel üzerinden takip edebileceği SaaS mimarisine sahip bir PHP uygulamasıdır.

## Kurulum

1. Depoyu sunucunuza kopyalayın ve içeriğini `public_html` dizininize çıkarın.
2. `database/schema.sql` dosyasını MySQL veritabanınıza import edin.
3. `config/database.php` dosyasında veritabanı bilgilerinizi güncelleyin.
4. PayTR bilgilerinizi `.env` üzerinden veya sunucu ortam değişkenleri ile (`PAYTR_MERCHANT_ID`, `PAYTR_MERCHANT_KEY`, `PAYTR_MERCHANT_SALT`) tanımlayın.
5. Sunucunuzda günlük olarak `php cron/crawler.php` çalışacak şekilde cron job oluşturun.

## Varsayılan Giriş Bilgileri

- **Admin**: `admin@emsalplatform.com` / `Admin123!`

## Özellikler

- Emsal karar arama motoru (cURL + DOMDocument ile crawler)
- PayTR abonelik ödemeleri ve havale yönetimi
- Favori kararlar, arama geçmişi, PDF çıktı alma
- Ofis paneli: duruşma takibi, görev yönetimi, notlar
- Admin paneli: kullanıcı/ödeme yönetimi, istatistik dashboard, crawler logları

## Güvenlik

- PDO ile hazırlıklı sorgular
- `password_hash` ile şifre saklama
- CSRF koruması gereken formlarda token kontrolü

## Gereksinimler

- PHP 8+
- MySQL 8+
- cURL eklentisi
- Cron kullanım izni (crawler için)

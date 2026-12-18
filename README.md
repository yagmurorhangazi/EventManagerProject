# Event Manager

Etkinlik yayınlamak ve etkinliklere kaydolmak için geliştirilmiş bir web uygulaması. Organizatörler etkinliklerini yönetir ve katılımcı listesini indirir; katılımcılar etkinlikleri arar, kaydolur ve kayıtlarını iptal eder; yöneticiler kategorileri ve kullanıcıları yönetir. Üye olan herkes onay beklemeden etkinlik oluşturabilir.

**Teknolojiler:** Laravel 13, PHP 8.5 (en az 8.4.1), Bootstrap 5.3, Vite 8, Laravel Fortify, Pest, Larastan (seviye 6), Pint. Geliştirmede SQLite veya MySQL, canlıda MySQL.

**İçindekiler:** [Ekran görüntüleri](#ekran-görüntüleri) · [Kurulum](#kurulum) · [Demo hesaplar](#demo-hesaplar) · [Roller ve kurallar](#roller-ve-kurallar) · [Veritabanı](#veritabanı) · [Klasör yapısı](#klasör-yapısı) · [SOLID ve DRY](#solid-ve-dry-bu-projede-nerede) · [Güvenlik](#güvenlik) · [Testler](#testler) · [Canlıya alma](#canlıya-alma-ubuntu-2604-lts) · [Bilinen sınırlar](#bilinen-sınırlar)

## Ekran görüntüleri

| Etkinlik listesi | Etkinlik sayfası |
|---|---|
| ![Arama, kategori ve tarih filtreli etkinlik listesi](docs/screenshots/events.png) | ![Kayıtlı bir katılımcının gördüğü etkinlik sayfası](docs/screenshots/event.png) |

| Organizatörün etkinlikleri | Katılımcı listesi ve CSV |
|---|---|
| ![Durum ve doluluk oranlarıyla organizatörün etkinlikleri](docs/screenshots/manage-events.png) | ![Bir etkinliğin katılımcı listesi](docs/screenshots/attendees.png) |

<details>
<summary>Üye kaydı ve telefon görünümü</summary>

<img src="docs/screenshots/register.png" alt="Katılımcı ya da organizatör seçilen üye kaydı formu" width="600">

<img src="docs/screenshots/mobile.png" alt="Etkinlik sayfasının telefondaki görünümü" width="300">

</details>

## Kurulum

**Gerekenler**

- PHP 8.4.1 veya üstü. Eklentiler: `ctype`, `dom`, `fileinfo`, `mbstring`, `openssl`, `tokenizer`, `xml` ve `pdo_sqlite` ya da `pdo_mysql`. Testler için ayrıca `gd`.
- Composer 2
- Node.js 22.13 veya üstü

```bash
git clone DEPO_ADRESI event-manager   # DEPO_ADRESI yerine bu deponun adresi
cd event-manager
composer setup            # paketler, .env, uygulama anahtarı, SQLite veritabanı, ön yüz
php artisan db:seed       # kategoriler, demo hesaplar ve örnek etkinlikler
composer dev              # sunucu, kuyruk, günlükler ve Vite
```

Uygulama <http://localhost:8000> adresinde açılır.

**MySQL ile çalışmak için** boş bir veritabanı oluştur, `.env` içindeki `DB_CONNECTION` değerini `mysql` yap, altındaki `DB_*` satırlarını doldur ve `php artisan migrate --seed` çalıştır.

**E-postalar** varsayılan olarak `storage/logs/laravel.log` dosyasına yazılır ve kuyruktan gider; kuyruğu `composer dev` çalıştırır. Tarayıcıda görmek için [Mailpit](https://mailpit.axllent.org) çalıştırıp `.env` içinde `MAIL_MAILER=smtp` yap.

> Proje XAMPP'ın `htdocs` klasöründe duruyorsa kökteki `.htaccess`, Apache'nin `.env` gibi dosyaları sunmasını engeller. Uygulama Apache adresinden değil `composer dev` ile açılır.

| Komut | Ne yapar |
|---|---|
| `composer dev` | Geliştirme ortamını başlatır |
| `composer check` | Pint, Larastan ve testleri art arda çalıştırır |
| `composer format` | Kodu Pint ile biçimlendirir |
| `composer coverage` | Kapsam raporunu `coverage/index.html` dosyasına yazar, %80'in altında hata verir |

## Demo hesaplar

`php artisan db:seed` ile oluşur. Şifresi herkesçe bilindiği için `APP_ENV=production` iken oluşturulmaz.

| Rol | E-posta | Şifre |
|---|---|---|
| Yönetici | `admin@example.com` | `password` |
| Organizatör | `organizer@example.com` | `password` |
| Katılımcı | `attendee@example.com` | `password` |

## Roller ve kurallar

| Rol | Yapabildikleri |
|---|---|
| Ziyaretçi | Yayındaki etkinlikleri listeler, arar ve filtreler |
| Katılımcı | Etkinliğe kaydolur, kaydını iptal eder, isterse tek tıkla organizatör olur |
| Organizatör | Katılımcının yaptıklarına ek olarak kendi etkinliklerini yönetir, katılımcıları görür ve CSV indirir |
| Yönetici | Tüm etkinlikleri, kategorileri ve kullanıcıları yönetir |

- **Hesap türü** üye olurken seçilir: katılımcı ya da organizatör. Yöneticilik formla alınamaz, yalnızca başka bir yönetici verebilir.
- **Paylaşım:** Yayındaki her etkinliğin sayfasında kopyalanabilir bir bağlantı vardır. Bağlantıyı açan ziyaretçi üye olup e-postasını doğruladığında aynı etkinliğe geri döner.
- **Kayıt** yalnızca yayındaki, başlamamış ve yeri olan etkinliğe alınır. E-postasını doğrulamamış kullanıcı kaydolamaz.
- **Son yer** için aynı anda gelen istekler veritabanı kilidiyle sıraya girer; kapasite aşılamaz, aynı kişi iki kez kaydolamaz.
- **Kapasite** kayıtlı kişi sayısının altına indirilemez.
- **Durum** taslak → yayında → iptal sırasıyla değişir, geri dönmez. Taslaklar yetkisi olmayanlara 404 döner.
- **Adres (slug)** başlıktan bir kez üretilir. Başlık değişse de aynı kalır, böylece paylaşılmış bağlantılar kırılmaz.
- **Silme** geri alınabilir türdendir (soft delete). İçinde etkinlik olan kategori silinemez.
- **E-posta** şu durumlarda gider: kayıt, kayıt iptali, etkinliğin iptali veya silinmesi.

## Veritabanı

```mermaid
erDiagram
    users ||--o{ events : "düzenler"
    categories ||--o{ events : "gruplar"
    users ||--o{ registrations : "kaydolur"
    events ||--o{ registrations : "kayıt alır"

    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at "nullable"
        string password
        string role "admin, organizer, attendee"
        timestamp deleted_at "nullable"
    }
    categories {
        bigint id PK
        string name
        string slug UK
        string description "nullable"
        timestamp deleted_at "nullable"
    }
    events {
        bigint id PK
        bigint organizer_id FK
        bigint category_id FK
        string title
        string slug UK
        text description
        string venue
        string address
        datetime starts_at
        datetime ends_at
        int capacity
        string cover_image_path "nullable"
        string status "draft, published, cancelled"
        timestamp deleted_at "nullable"
    }
    registrations {
        bigint id PK
        bigint event_id FK "user_id ile birlikte unique"
        bigint user_id FK
        datetime cancelled_at "nullable, doluysa kayıt iptal"
    }
```

Her tabloda ayrıca `created_at` ve `updated_at` vardır. Laravel'in kendi tabloları (oturum, önbellek, kuyruk, şifre sıfırlama) çizimde yer almaz.

İptal edilen kayıt silinmez, `cancelled_at` dolar. Kişi yeniden kaydolursa aynı satır açılır; böylece `(event_id, user_id)` unique index'i çift kayda karşı son güvence olarak kalır.

## Klasör yapısı

```
app/
  Actions/         Her biri tek bir iş yapan sınıflar: etkinliğe kaydol, etkinliği iptal et ...
  Contracts/       ImageStorage interface'i
  Enums/           Roller ve etkinlik durumları
  Exceptions/      Kullanıcıya uyarı olarak gösterilen iş kuralı ihlalleri
  Http/
    Controllers/   İsteği alır, Action'ı çağırır, yanıtı döndürür (Admin/ ve Manage/ alt klasörleri)
    Requests/      Doğrulama kuralları
  Models/          İlişkiler ve yeniden kullanılan sorgular (scope)
  Notifications/   Kuyruktan giden e-postalar
  Policies/        Kimin neyi yapabileceği
  Services/        CSV üretimi, görsel saklama, slug üretimi
lang/tr/           Ekranda görünen tüm metinler
resources/views/   Sayfalar; components/ altında ortak Blade bileşenleri
tests/
  Unit/            Action, servis ve enum testleri
  Feature/         HTTP üzerinden sayfa, yetki ve doğrulama testleri
  Concurrency/     Aynı anda kayıt testi (MySQL gerektirir)
```

Bir isteğin yolu, "Kayıt ol" düğmesi örneğiyle:

1. [`routes/web.php`](routes/web.php) giriş, doğrulanmış e-posta ve istek sınırını denetler.
2. [`RegistrationController`](app/Http/Controllers/RegistrationController.php) yetkiyi [`EventPolicy`](app/Policies/EventPolicy.php) sınıfına sorar ve Action'ı çağırır.
3. [`RegisterForEventAction`](app/Actions/Registrations/RegisterForEventAction.php) etkinlik satırını kilitler, kuralları denetler, kaydı yazar ve bildirimi kuyruğa bırakır.
4. Kural ihlali varsa [`BusinessRuleException`](app/Exceptions/BusinessRuleException.php) kullanıcıyı geldiği sayfaya uyarıyla geri gönderir.

## SOLID ve DRY bu projede nerede?

### S: Tek sorumluluk

Etkinliğe kaydolma işi dört sınıfa bölünmüştür ve her birinin değişmek için tek bir nedeni vardır:

| Sınıf | Sorumluluğu |
|---|---|
| [`RegistrationController`](app/Http/Controllers/RegistrationController.php) | HTTP isteği ve yanıtı |
| [`EventPolicy`](app/Policies/EventPolicy.php) | Yetki |
| [`RegisterForEventAction`](app/Actions/Registrations/RegisterForEventAction.php) | Kapasite, çift kayıt ve tarih kuralları |
| [`RegistrationConfirmedNotification`](app/Notifications/RegistrationConfirmedNotification.php) | E-postanın içeriği |

Aynı ayrım CSV'de de var: [`AttendeeController`](app/Http/Controllers/Manage/AttendeeController.php) indirmeyi başlatır, dosyanın biçimini yalnızca [`AttendeeCsvExporter`](app/Services/AttendeeCsvExporter.php) bilir.

### O: Genişlemeye açık, değişikliğe kapalı

- **Yeni bir iş kuralı**, `BusinessRuleException` sınıfından türeyen küçük bir sınıf demektir (örnek: [`EventFullException`](app/Exceptions/EventFullException.php)). Uyarıya çevirme işi üst sınıfta olduğu için controller'lara dokunulmaz.
- **Yeni bir e-posta**, [`QueuedMailNotification`](app/Notifications/QueuedMailNotification.php) sınıfından türer. Kuyruk, yeniden deneme ve "işlem geri alınırsa gönderme" davranışı hazır gelir.
- **Görselleri S3'e taşımak** için `ImageStorage` interface'ini uygulayan yeni bir sınıf yazılır ve [`AppServiceProvider`](app/Providers/AppServiceProvider.php) içinde tek satır değişir.

### L: Yerine geçebilirlik

[`ImageStorage`](app/Contracts/ImageStorage.php) bekleyen kod, gerçek uygulama ile sahtesi arasındaki farkı bilmez. Uygulama [`PublicDiskImageStorage`](app/Services/PublicDiskImageStorage.php) ile, [`EventActionsTest`](tests/Unit/Actions/EventActionsTest.php) ise diske hiç dokunmayan [`InMemoryImageStorage`](tests/Support/InMemoryImageStorage.php) ile çalışır; Action'larda tek satır değişmez.

### I: Küçük ve amaca uygun interface

`ImageStorage` yalnızca uygulamanın ihtiyaç duyduğu üç metodu içerir: `store`, `delete`, `url`. Action'lar, onlarca metodu olan Laravel dosya sistemi interface'ine bağımlı değildir.

### D: Soyutlamaya bağımlılık

[`CreateEventAction`](app/Actions/Events/CreateEventAction.php), [`UpdateEventAction`](app/Actions/Events/UpdateEventAction.php) ve [`EventCover`](app/View/Components/EventCover.php) kurucularında somut sınıfı değil `ImageStorage` interface'ini ister. Hangi sınıfın verileceğine yalnızca `AppServiceProvider` karar verir.

### DRY

| Tekrarlanmayan bilgi | Tek yeri | Kullanıldığı yerler |
|---|---|---|
| Etkinlik formunun kuralları | [`EventRequest`](app/Http/Requests/Event/EventRequest.php) | `StoreEventRequest`, `UpdateEventRequest` |
| Kategori formunun kuralları | [`CategoryRequest`](app/Http/Requests/Category/CategoryRequest.php) | `StoreCategoryRequest`, `UpdateCategoryRequest` |
| Ad, e-posta ve şifre kuralları | [`AccountValidationRules`](app/Actions/Fortify/AccountValidationRules.php) | Dört Fortify Action'ı |
| "Yayında", "yaklaşan", "etkin kayıt" tanımları | [`Event`](app/Models/Event.php) ve [`Registration`](app/Models/Registration.php) scope'ları | Ana sayfa, liste, panel, Action'lar |
| Katılımcılara iptal haberi | [`NotifyAttendeesOfCancellationAction`](app/Actions/Events/NotifyAttendeesOfCancellationAction.php) | Etkinlik iptali ve silme |
| Benzersiz slug üretimi | [`SlugGenerator`](app/Services/SlugGenerator.php) | Etkinlikler ve kategoriler |
| Etkinlik tablosu | [`event-table`](resources/views/components/event-table.blade.php) | Panel, organizatör ve yönetici ekranları |
| Form alanının etiketi ve hata mesajı | [`form/field`](resources/views/components/form/field.blade.php) | `input`, `select`, `textarea` bileşenleri |

### Bilerek eklenmeyenler

- **Repository katmanı yok.** Eloquent zaten bu işi görür; ortak sorgular scope'larda toplanır.
- **Her servise interface yok.** `SlugGenerator` ve `AttendeeCsvExporter` için ikinci bir uygulama beklenmiyor. `ImageStorage` ise S3'e geçişte ve testlerde gerçekten değişiyor.
- **DTO yok.** Form Request'in `validated()` çıktısı bu ölçekte yeterli.

Doğrulama kuralları Form Request sınıflarındadır. Tek istisna üye kaydı, profil ve şifre işlemleridir: Fortify bu Action'lara Form Request değil dizi gönderdiği için doğrulama Action'ın içinde, ortak `AccountValidationRules` trait'iyle yapılır.

## Güvenlik

- **Yetki** yalnızca Policy sınıflarında tanımlıdır; controller ve Form Request'ler onlara sorar.
- **İstek sınırı:** Giriş, üye kaydı, şifre sıfırlama ve etkinlik kaydı sınırlıdır ([`FortifyServiceProvider`](app/Providers/FortifyServiceProvider.php), [`AppServiceProvider`](app/Providers/AppServiceProvider.php)).
- **Oturum:** Şifre değişince diğer cihazlardaki oturumlar kapanır.
- **Yüklenen görseller:** Yalnızca JPG, PNG ve WebP, en fazla 2 MB. Türe dosyanın içeriğinden bakılır, dosya adı rastgele üretilir.
- **Rol ataması:** `role` alanı `$fillable` dışındadır. Üye kaydı yalnızca katılımcı ve organizatör rollerini kabul eder; formu değiştirip `admin` gönderen biri doğrulama hatası alır ([`CreateNewUser`](app/Actions/Fortify/CreateNewUser.php)).
- **CSV:** `=` veya `+` gibi karakterlerle başlayan adlar Excel'de formül olarak çalışmaz.
- **Canlı ortam:** `migrate:fresh` gibi veri silen komutlar `APP_ENV=production` iken çalışmaz.

## Testler

```bash
composer test        # tüm testler, SQLite belleğinde
composer coverage    # kapsam raporuyla birlikte (PCOV veya Xdebug gerekir)
```

Satır kapsamı %100, kabul sınırı %80'dir.

**Eşzamanlılık testi** ([`RegistrationRaceTest`](tests/Concurrency/RegistrationRaceTest.php)) 3 kişilik bir etkinliğe 10 ayrı süreçten aynı anda kayıt gönderir ve tam 3 kaydın alındığını doğrular. SQLite satır kilidini desteklemediği için SQLite'ta atlanır. MySQL'de çalıştırmak için **boş ve ayrı** bir veritabanı kullan; testler içindeki tabloları siler:

```bash
mysql -u root -e "CREATE DATABASE event_manager_test"
DB_CONNECTION=mysql DB_DATABASE=event_manager_test DB_USERNAME=root DB_PASSWORD= vendor/bin/pest
```

**GitHub Actions** ([`ci.yml`](.github/workflows/ci.yml)) `main` dalına her gönderimde ve her pull request'te çalışır:

| İş | Denetlediği |
|---|---|
| Pint ve Larastan | Kod biçimi ve tip hataları |
| Testler | PHP 8.4 ve 8.5 ile SQLite, PHP 8.5 ile MySQL 8.4 (eşzamanlılık testi dahil) |
| Canlı ortam denemesi | Geliştirme paketleri olmadan kurulum, ön yüz derlemesi, `php artisan optimize` ve sayfaların yanıtı |

## Canlıya alma (Ubuntu 26.04 LTS)

Gereken PHP 8.5, MySQL 8.4, Nginx ve Node.js 22 sürümlerinin hepsi Ubuntu 26.04'ün kendi deposunda vardır. Ubuntu 24.04'ün deposunda PHP 8.3 bulunduğu için bu adımlar orada çalışmaz. Sunucuda 2 GB bellek önerilir.

Komutlarda şunları kendi değerlerinle değiştir:

| Örnek değer | Yerine yazılacak |
|---|---|
| `etkinlik.example.com` | Sunucunun IP adresine yönlendirilmiş alan adın |
| `DEPO_ADRESI` | Git deposunun adresi |
| `VERITABANI_SIFRESI` | `openssl rand -hex 24` komutunun ürettiği şifre |

### 1. Kullanıcı, paketler ve güvenlik duvarı

`root` olarak bağlanıp yetkili bir kullanıcı aç, sonraki tüm adımları onunla yap:

```bash
adduser deploy
usermod -aG sudo deploy
su - deploy
```

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server supervisor git unzip composer nodejs npm \
  php8.5-fpm php8.5-cli php8.5-mysql php8.5-mbstring php8.5-xml php8.5-curl php8.5-zip \
  certbot python3-certbot-nginx

sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw enable
```

### 2. Veritabanı

`sudo mysql` ile MySQL'i aç ve uygulamaya yalnızca kendi veritabanına yetkili bir kullanıcı oluştur:

```sql
CREATE DATABASE event_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'event_manager'@'localhost' IDENTIFIED BY 'VERITABANI_SIFRESI';
GRANT ALL PRIVILEGES ON event_manager.* TO 'event_manager'@'localhost';
EXIT;
```

### 3. Kod

```bash
sudo mkdir -p /var/www/event-manager
sudo chown deploy:deploy /var/www/event-manager
git clone DEPO_ADRESI /var/www/event-manager
cd /var/www/event-manager

composer install --no-dev --optimize-autoloader
npm ci && npm run build
cp .env.example .env
php artisan key:generate
```

`nano .env` ile şu satırları düzenle. `DB_*` satırlarının başındaki `#` işaretini kaldır:

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://etkinlik.example.com

LOG_STACK=daily
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event_manager
DB_USERNAME=event_manager
DB_PASSWORD=VERITABANI_SIFRESI

SESSION_SECURE_COOKIE=true

MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME="posta kullanıcı adın"
MAIL_PASSWORD="posta şifren"
MAIL_FROM_ADDRESS="etkinlik@example.com"
```

> `APP_DEBUG=true` canlıda kalırsa hata sayfaları kodu ve ortam bilgilerini herkese gösterir.

### 4. İzinler, tablolar ve önbellek

PHP, kuyruk ve zamanlayıcı `www-data` kullanıcısıyla çalışır. Yalnızca `storage` ve `bootstrap/cache` klasörlerine yazabilir, `.env` dosyasını yalnızca okuyabilir:

```bash
sudo chown -R deploy:www-data storage bootstrap/cache .env
sudo chmod -R g+rwX storage bootstrap/cache
sudo find storage bootstrap/cache -type d -exec chmod g+s {} +
sudo chmod 640 .env

php artisan storage:link
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan db:seed --force    # canlıda yalnızca kategorileri ekler
sudo -u www-data php artisan optimize           # config, rota, olay ve view önbelleği
```

`storage:link`, yüklenen kapak görsellerini `public/storage` adresinden erişilir yapar. `.env` her değiştiğinde `optimize` yeniden çalıştırılmalıdır.

### 5. Nginx ve HTTPS

`sudo nano /etc/nginx/sites-available/event-manager` ile dosyayı oluştur:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name etkinlik.example.com;
    root /var/www/event-manager/public;

    index index.php;
    charset utf-8;
    server_tokens off;

    # 2 MB'lık kapak görseli, Nginx'in 1 MB'lık varsayılan sınırına takılmasın.
    client_max_body_size 8m;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    # Yalnızca index.php çalışır; başka bir yere konmuş PHP dosyası çalıştırılmaz.
    location ~ ^/index\.php(/|$) {
        fastcgi_pass unix:/run/php/php8.5-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/event-manager /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx
sudo certbot --nginx --redirect -d etkinlik.example.com
```

Certbot sertifikayı alır, HTTP isteklerini HTTPS'e yönlendirir ve sertifikayı süresi dolmadan yeniler.

### 6. Kuyruk (Supervisor)

E-postalar kuyruktan gider; bu süreç çalışmazsa hiçbiri gönderilmez. `sudo nano /etc/supervisor/conf.d/event-manager.conf`:

```ini
[program:event-manager-worker]
command=php /var/www/event-manager/artisan queue:work --sleep=3 --tries=3 --max-time=3600
user=www-data
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
stopwaitsecs=90
redirect_stderr=true
stdout_logfile=/var/log/supervisor/event-manager-worker.log
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl status    # event-manager-worker RUNNING görünmeli
```

### 7. Zamanlanmış işler (cron)

Süresi dolmuş şifre sıfırlama bağlantılarını ve bir haftadan eski başarısız işleri her gece temizler:

```bash
echo '* * * * * www-data cd /var/www/event-manager && php artisan schedule:run > /dev/null 2>&1' \
  | sudo tee /etc/cron.d/event-manager
```

### 8. İlk yönetici hesabı

Siteye normal bir kullanıcı gibi üye ol ve e-postanı doğrula. Sonra kendi adresinle şu komutu çalıştır:

```bash
php artisan tinker --execute="App\Models\User::where('email', 'sen@example.com')->sole()->forceFill(['role' => 'admin'])->save();"
```

Sonraki yetkiler **Yönetim → Kullanıcılar** ekranından verilir. Doğrulama e-postası gelmediyse `sudo -u www-data php artisan queue:failed` ve `storage/logs` klasörüne bak; neden çoğunlukla `MAIL_*` ayarlarıdır.

### Yeni sürüm yayınlamak

```bash
cd /var/www/event-manager
sudo -u www-data php artisan down --retry=60
git pull --ff-only
composer install --no-dev --optimize-autoloader
npm ci && npm run build
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan optimize
sudo -u www-data php artisan queue:restart
sudo -u www-data php artisan up
```

`queue:restart` gereklidir: kuyruk süreci yeniden başlamazsa eski kodu çalıştırmaya devam eder. `https://etkinlik.example.com/up` adresi uygulama ayaktaysa 200 döner ve izleme araçlarına verilebilir.

**Yedek:** Veritabanını (`sudo mysqldump event_manager`) ve `storage/app/public` klasörünü düzenli olarak sunucu dışına kopyala.

## Bilinen sınırlar

- **PostgreSQL ile sınanmadı.** Testler SQLite ve MySQL'de çalışır.
- **SQLite'ta arama**, Türkçe harflerde büyük-küçük harf ayrımı yapar: "şenlik" araması "ŞENLİK" başlığını bulmaz. MySQL bunu bulur; orada yalnızca noktasız "ı" ile büyük "I" eşleşmez ("ışık", "IŞIK" başlığını bulmaz).
- **Ters vekil (Cloudflare, yük dengeleyici) arkasında** Laravel'in `trustProxies` ayarı eklenmelidir. Aksi hâlde istek sınırı tüm ziyaretçileri tek IP adresi sanar.

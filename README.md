# Portfolio - UAS Praktikum Pemrograman Web Lanjut

Aplikasi portfolio berbasis Laravel 12 untuk menampilkan project yang pernah saya kerjakan.

- Nama: Muhammad Rasyid | NIM: 25/566545/SV/27093
- Domain: Portfolio (entitas utama: projects)

## Fitur
- Halaman publik: daftar project dengan search, filter kategori, sorting, dan pagination
- Detail project dengan galeri gambar
- Form kontak dengan rate limit (throttle:3,1) dan notifikasi lewat queue
- Panel admin di `/post/*` (login, CRUD project, upload thumbnail dan galeri, pesan masuk, dashboard)
- REST API untuk projects, categories, dan tags
- Cache untuk data publik, queue worker, dan Feature Test

## Instalasi (lokal)
```bash
git clone [URL-REPO]
cd [nama-folder]
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
# atur DB_* di .env, lalu:
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
php artisan queue:work   # terminal lain
```
Pastikan `QUEUE_CONNECTION=database` di `.env`.

## Akun Admin Contoh
- Email: [email admin hasil seed/buatan]
- Password: [password contoh]

## Endpoint API
| Method | Endpoint | Keterangan |
| ------ | -------- | ---------- |
| GET | /api/projects | Daftar project |
| GET | /api/projects/{slug} | Detail project |
| GET | /api/categories | Daftar kategori |
| GET | /api/tags | Daftar tag |

## Testing
```bash
php artisan test
```

## Deployment (Docker Compose)
Aplikasi dikemas dengan Docker Compose dengan tiga service: `app` (Apache + PHP 8.3 + Laravel), `queue` (worker `php artisan queue:work`), dan `db` (MariaDB 11.4).

Aplikasi sempat dideploy ke server praktikum. Saat pembuatan video UAS server tersebut tidak dapat diakses, sehingga demo Docker Compose dilakukan di laptop (`http://localhost:8014`).

### Menjalankan dengan Docker
```bash
git clone [URL-REPO]
cd [nama-folder]
cp .env.example .env
# isi .env production: APP_ENV=production, APP_DEBUG=false,
# DB_CONNECTION=mariadb, DB_HOST=db, DB_DATABASE, DB_USERNAME,
# DB_PASSWORD, DB_ROOT_PASSWORD, QUEUE_CONNECTION=database
docker compose up -d --build
docker compose exec -u www-data app php artisan migrate --force
docker compose exec -u www-data app php artisan db:seed --force
docker compose exec -u www-data app php artisan optimize
```
Buka `http://localhost:8014`. Cek status service dengan `docker compose ps`.

### Deploy ulang
`git pull`, `docker compose up -d --build`, `docker compose exec -u www-data app php artisan migrate --force`, lalu `... optimize`.

## ERD
```mermaid
erDiagram
    CATEGORIES ||--o{ PROJECTS : memiliki
    PROJECTS ||--o{ PROJECT_IMAGES : memiliki
    PROJECTS }o--o{ TAGS : berlabel
    CATEGORIES { bigint id PK
        string name
        string slug }
    PROJECTS { bigint id PK
        bigint category_id FK
        string title
        string slug
        string thumbnail
        text description
        string status
        date project_date }
    TAGS { bigint id PK
        string name }
    CONTACTS { bigint id PK
        string name
        string email
        text message }
```## ERD

```mermaid
erDiagram
    CATEGORIES |o--o{ PROJECTS : "mengelompokkan"
    PROJECTS ||--o{ PROJECT_IMAGES : "memiliki galeri"
    PROJECTS ||--o{ PROJECT_TECHNOLOGY : "pivot"
    TECHNOLOGIES ||--o{ PROJECT_TECHNOLOGY : "pivot"
    PROJECTS ||--o{ PROJECT_SKILL : "pivot"
    SKILLS ||--o{ PROJECT_SKILL : "pivot"

    CATEGORIES {
        bigint id PK
        varchar name UK
        varchar slug UK
        timestamp created_at
        timestamp updated_at
    }

    PROJECTS {
        bigint id PK
        bigint category_id FK
        varchar title
        varchar slug UK
        varchar short_description
        mediumtext description
        enum status
        date project_date
        boolean is_featured
        varchar image
        varchar thumbnail
        varchar project_url
        varchar repository_url
        timestamp created_at
        timestamp updated_at
    }

    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        varchar image
        varchar caption
        timestamp created_at
        timestamp updated_at
    }

    TECHNOLOGIES {
        bigint id PK
        varchar name UK
        varchar slug UK
        timestamp created_at
        timestamp updated_at
    }

    PROJECT_TECHNOLOGY {
        bigint project_id PK,FK
        bigint technology_id PK,FK
    }

    SKILLS {
        bigint id PK
        varchar name UK
        varchar level
        timestamp created_at
        timestamp updated_at
    }

    PROJECT_SKILL {
        bigint project_id PK,FK
        bigint skill_id PK,FK
    }

    CONTACTS {
        bigint id PK
        varchar name
        varchar email
        varchar subject
        text message
        boolean is_read
        timestamp created_at
        timestamp updated_at
    }

    EXPERIENCES {
        bigint id PK
        varchar period
        varchar title
        text description
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    EDUCATIONS {
        bigint id PK
        varchar period
        varchar title
        text description
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    POSTS {
        bigint id PK
        varchar title
        text description
        enum status
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    USERS {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password
        varchar role
        varchar profile_photo
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }
```

## Video UAS
- Video: https://youtu.be/_zIibyOoDLo

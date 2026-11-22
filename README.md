# Simple E-Learning Platform

Aplikasi web e-learning sederhana yang dibangun menggunakan Laravel dan Livewire. Platform ini menyediakan dua role, Admin dan Student, untuk mengelola course, materi pembelajaran berbasis video, serta memantau progres belajar student.

## Features

### Authentication & Authorization
- Login dan autentikasi pengguna.
- Role Admin dan Student.
- Pembatasan akses halaman berdasarkan role.

### Admin
- Dashboard statistik.
- CRUD Course.
- Mengatur status course Draft atau Published.
- CRUD Lesson.
- Mengatur urutan lesson.
- Upload video materi pembelajaran.
- Status video (Uploading, Ready, Failed).

### Student
- Dashboard student.
- Melihat katalog course yang dipublikasikan.
- Melihat detail course dan daftar lesson.
- Enrollment course.
- Menonton video lesson.
- Menandai lesson sebagai selesai.
- Melihat progres belajar.
- Status course otomatis Completed ketika semua lesson selesai.
- Certificate of Completion.
- Print atau simpan sertifikat sebagai PDF.

## Tech Stack

| Technology | Description |
|---|---|
| PHP 8.5 | Backend programming language |
| Laravel 13 | Web application framework |
| Livewire 4 | Reactive user interface |
| Blade | View templating |
| MySQL | Database |
| Tailwind CSS | UI styling |

## System Design

### Arsitektur Sistem

Aplikasi menggunakan arsitektur monolith Laravel dengan tampilan reactive Livewire.
Permintaan HTTP diproses oleh Laravel Router dan Middleware, kemudian diteruskan ke
Livewire component atau controller. Data disimpan pada MySQL, sedangkan file video
lesson disimpan pada local storage Laravel.

```mermaid
flowchart LR
    Browser["Browser"]

    subgraph Laravel["Laravel Application"]
        Router["Route & Middleware"]
        Auth["Authentication & Role Guard"]
        Livewire["Livewire Components"]
        Eloquent["Eloquent ORM"]
    end

    MySQL[("MySQL Database")]
    LocalStorage[("Local Storage<br/>Lesson Videos")]

    Browser -->|"HTTP Request"| Router
    Router --> Auth
    Auth --> Livewire
    Livewire --> Eloquent
    Eloquent --> MySQL
    Livewire -->|"Upload / Read Video"| LocalStorage
```

### Komponen Utama

| Komponen | Tanggung Jawab |
|---|---|
| Laravel Router | Memetakan route, middleware autentikasi, dan middleware role. |
| Livewire | Menangani CRUD course dan lesson serta interaksi halaman student secara reactive. |
| Eloquent ORM | Mengelola relasi dan operasi database. |
| Role Middleware | Membatasi akses route Admin dan Student. |
| Video Route | Melindungi akses video berdasarkan autentikasi, enrollment, course, lesson, dan status video. |
| MySQL | Menyimpan pengguna, course, lesson, enrollment, dan progres lesson. |
| Local Storage | Menyimpan file video pada filesystem server. |

### Alur Pembelajaran Student

```mermaid
sequenceDiagram
    actor Student
    participant App as Livewire Application
    participant DB as MySQL
    participant Storage as Local Storage

    Student->>App: Membuka katalog course
    App->>DB: Ambil course berstatus published
    DB-->>App: Daftar course
    App-->>Student: Tampilkan katalog

    Student->>App: Enrollment course
    App->>DB: Simpan CourseEnrollment
    DB-->>App: Enrollment berhasil

    Student->>App: Buka lesson dan minta video
    App->>DB: Validasi enrollment dan lesson
    App->>Storage: Baca file jika video_status ready
    Storage-->>App: File video
    App-->>Student: Stream video melalui protected route

    Student->>App: Tandai lesson selesai
    App->>DB: Simpan LessonProgress
    App->>DB: Hitung lesson selesai dan total lesson
    DB-->>App: Data progres
    App-->>Student: Tampilkan progres atau sertifikat
```

### Alur Pengelolaan Course dan Lesson

```mermaid
sequenceDiagram
    actor Admin
    participant App as Livewire Application
    participant DB as MySQL
    participant Storage as Local Storage

    Admin->>App: Buat atau ubah course
    App->>App: Validasi judul, slug, deskripsi, dan status
    App->>DB: Simpan data course
    DB-->>App: Course tersimpan
    App-->>Admin: Tampilkan daftar course

    Admin->>App: Simpan lesson (video wajib saat membuat, opsional saat mengedit)
    App->>App: Validasi data lesson dan format/ukuran video
    opt Video baru dipilih
        App->>Storage: Simpan file video
        Storage-->>App: Kembalikan path file
    end
    App->>DB: Simpan data lesson dan urutan
    DB-->>App: Lesson tersimpan
    App-->>Admin: Tampilkan daftar lesson

    Admin->>App: Ubah urutan atau hapus lesson
    App->>DB: Perbarui urutan atau hapus lesson
    DB-->>App: Perubahan tersimpan
    App-->>Admin: Perbarui daftar lesson
```

### UI/UX Halaman

Dokumentasi ini merangkum UI yang sudah diimplementasikan, bukan mockup halaman
yang belum tersedia.

| Halaman | Pola tampilan |
|---|---|
| Admin: daftar course/lesson | Tabel untuk pengelolaan, label status, dan aksi yang mudah ditemukan. |
| Admin: form course/lesson | Form satu kolom dengan label, validasi dekat field, serta aksi simpan dan batal. |
| Student: katalog course | Kartu course dalam grid yang menyesuaikan lebar layar. |
| Student: detail course | Informasi course, tombol enrollment, daftar materi, dan ringkasan progres. |
| Student: pemutar lesson | Video player, progres, tombol selesai, dan daftar lesson dalam satu alur belajar. |

Wireframe berikut merangkum struktur halaman inti yang sudah tersedia:

```text
ADMIN / DAFTAR COURSE
+------------------------------------------------------+
| Courses                         [+ Tambah Course]    |
| Kelola course pembelajaran                         |
+------------------------------------------------------+
| No. | Title | Slug | Status | Edit | Lessons | Hapus |
| ...                                                ...|
+------------------------------------------------------+
|                         Pagination                   |
+------------------------------------------------------+

STUDENT / PEMUTAR LESSON
+------------------------------------------------------+
| <- Course              Judul lesson                 |
| Deskripsi lesson (opsional)                         |
+------------------------------------------------------+
| Progress pembelajaran: jumlah lesson + progress bar |
+------------------------------------------------------+
|                                                      |
|                  Video player 16:9                  |
|                                                      |
+------------------------------------------------------+
| [Tandai Lesson Selesai]                             |
+------------------------------------------------------+
| Materi course: daftar lesson dan status selesai     |
+------------------------------------------------------+
```

Prinsip visual yang digunakan:

- **Warna:** permukaan netral/putih dan teks gelap; aksen biru atau indigo untuk
  aksi dan navigasi, hijau untuk status sukses/selesai, serta merah untuk aksi
  hapus atau error.
- **Typography:** Instrument Sans sebagai font sans-serif utama; judul memakai
  ukuran dan ketebalan lebih besar daripada teks pendukung.
- **Spacing dan komponen:** jarak berbasis utility Tailwind, dengan form, kartu,
  tabel, tombol, label status, dan notifikasi sebagai pola utama.
- **Responsive behavior:** katalog berubah dari satu kolom ke dua lalu tiga kolom
  (`md` dan `lg`); konten memakai batas lebar maksimum dan padding layar. Tabel
  course mendukung scroll horizontal pada layar sempit. Tabel lesson belum
  memiliki wrapper scroll horizontal khusus. Pemutar video memakai rasio 16:9.
- **Tema:** beberapa halaman student mendukung kelas dark mode; konsistensi tema
  gelap belum diterapkan merata ke seluruh halaman Admin.

### Penghitungan Progres dan Sertifikat

Progres dihitung dari jumlah lesson yang memiliki record `LessonProgress` dengan
`completed_at` untuk user dan course yang bersangkutan.

```text
Progres (%) = Jumlah lesson completed / Jumlah seluruh lesson × 100
```

Course dianggap selesai jika memiliki minimal satu lesson dan seluruh lesson telah
memiliki status completed. Status course selesai dan data sertifikat dihitung pada
saat aplikasi membacanya; tidak disimpan sebagai status tambahan pada tabel
`course_enrollments`.

### Keamanan dan Kontrol Akses

- Semua route Admin dan Student memerlukan autentikasi.
- Route Admin hanya dapat diakses oleh user dengan `role = admin`.
- Route Student hanya dapat diakses oleh user dengan `role = student`.
- Password disimpan menggunakan mekanisme hashing Laravel.
- URL video tidak bersifat public dan dilayani melalui route yang memeriksa:
  - course berstatus `published`;
  - lesson dimiliki oleh course yang diminta;
  - `video_status = ready`;
  - student terdaftar pada course;
  - file video tersedia pada local storage.
- Enrollment bersifat unik untuk kombinasi `user_id` dan `course_id`.
- Progres lesson bersifat unik untuk kombinasi `user_id` dan `lesson_id`.

## Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ COURSE_ENROLLMENTS : "mendaftar"
    COURSES ||--o{ COURSE_ENROLLMENTS : "memiliki"
    COURSES ||--o{ LESSONS : "memiliki"
    USERS ||--o{ LESSON_PROGRESS : "memiliki"
    LESSONS ||--o{ LESSON_PROGRESS : "dicatat"

    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        enum role "admin | student"
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    COURSES {
        bigint id PK
        string title
        string slug UK
        text description
        string thumbnail
        enum status "draft | published"
        timestamp created_at
        timestamp updated_at
    }

    LESSONS {
        bigint id PK
        bigint course_id FK
        string title
        text description
        string video_path
        enum video_status "uploading | ready | failed"
        integer sort_order
        timestamp created_at
        timestamp updated_at
    }

    COURSE_ENROLLMENTS {
        bigint id PK
        bigint user_id FK
        bigint course_id FK
        timestamp enrolled_at
        timestamp created_at
        timestamp updated_at
    }

    LESSON_PROGRESS {
        bigint id PK
        bigint user_id FK
        bigint lesson_id FK
        timestamp completed_at
        timestamp created_at
        timestamp updated_at
    }
```

### Relasi Data

| Relasi | Kardinalitas | Keterangan |
|---|---:|---|
| User ke CourseEnrollment | 1:N | Satu user dapat mendaftar ke banyak course. |
| Course ke CourseEnrollment | 1:N | Satu course dapat memiliki banyak student. |
| Course ke Lesson | 1:N | Satu course memiliki banyak lesson, diurutkan menggunakan `sort_order`. |
| User ke LessonProgress | 1:N | Satu user dapat menyelesaikan banyak lesson. |
| Lesson ke LessonProgress | 1:N | Satu lesson dapat diselesaikan oleh banyak user. |

Kombinasi `user_id + course_id` pada `course_enrollments` dan kombinasi
`user_id + lesson_id` pada `lesson_progress` dibuat unik untuk mencegah duplikasi
enrollment dan duplikasi catatan penyelesaian lesson.

## Requirements

Pastikan perangkat sudah memiliki:

- PHP 8.5 atau versi kompatibel
- Composer
- MySQL
- Node.js dan NPM
- Git

## Installation

### 1. Clone repository

```bash
git clone <repository-url>
```

Masuk ke direktori project:

```bash
cd eLearning
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Konfigurasi environment

Salin file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi database

Sesuaikan konfigurasi database pada file `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eLearning
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan database username dan password dengan environment lokal masing-masing.

### 5. Migrasi dan seeding

```bash
php artisan migrate --seed
```

Perintah tersebut akan membuat struktur database dan data demo yang diperlukan.

### 6. Jalankan aplikasi

Terminal pertama:

```bash
php artisan serve
```

Terminal kedua:

```bash
npm run dev
```

Buka aplikasi melalui:

```text
http://127.0.0.1:8000
```

## Demo Accounts

Data akun demo yang tersedia setelah seeding:

### Admin

- Email: `admin@elearning.test`
- Password: `password123`

### Student

- Email: `student@elearning.test`
- Password: `password123`

## Application Workflow

### Admin Workflow

1. Login sebagai Admin.
2. Membuat course.
3. Mengatur deskripsi dan status publikasi course.
4. Menambahkan lesson ke course.
5. Mengunggah video lesson.
6. Mengatur urutan lesson.

### Student Workflow

1. Login sebagai Student.
2. Melihat katalog course.
3. Membuka detail course.
4. Melakukan enrollment.
5. Mengakses lesson.
6. Menonton video.
7. Menandai lesson selesai.
8. Memantau progres course.
9. Menyelesaikan seluruh lesson.
10. Membuka dan mencetak Certificate of Completion.

## Video Storage

Video lesson disimpan menggunakan local storage.

Akses video dilakukan melalui route aplikasi yang melakukan validasi terhadap:

- Authentication
- Role Student
- Enrollment course
- Course dan lesson yang sesuai
- Status video Ready
- Keberadaan file video

Video tidak disajikan melalui public URL secara langsung.

## Course Progress

Progres pembelajaran dihitung berdasarkan lesson yang telah diselesaikan oleh student.

```text
Course Progress = Completed Lessons / Total Lessons × 100%
```

Status course:

- In Progress — student belum menyelesaikan seluruh lesson.
- Completed — seluruh lesson telah diselesaikan.

Course tanpa lesson tidak dianggap selesai.

## Certificate of Completion

Student dapat mengakses sertifikat setelah menyelesaikan seluruh lesson dalam course.

Sertifikat menampilkan:

- Nama student
- Nama course
- Tanggal penyelesaian
- Nomor sertifikat

Sertifikat dapat dicetak atau disimpan menjadi PDF melalui fitur print browser.

## Technical Notes & Limitations

- Aplikasi menggunakan local storage untuk penyimpanan video.
- Video ditujukan untuk kebutuhan demo dan penggunaan lokal.
- Tidak menggunakan Redis, Queue Worker, FFmpeg, HLS, atau video transcoding.
- PDF certificate menggunakan fitur Print browser.
- Sistem sertifikat belum menggunakan verifikasi sertifikat eksternal.
- Belum menggunakan cloud/object storage untuk video.

## Project Purpose

Project ini dibuat sebagai Technical Assessment Web Developer untuk mengimplementasikan aplikasi e-learning sederhana dengan fokus pada fitur utama, struktur kode yang terorganisir, autentikasi, role authorization, pengelolaan course, video lesson, dan student learning progress.

<?php

$output = __DIR__ . '/Dokumentasi_Lengkap_Syafira_App.doc';

$html = <<<'HTML'
<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="utf-8">
<meta name="ProgId" content="Word.Document">
<meta name="Generator" content="Microsoft Word 15">
<title>Dokumentasi Lengkap Aplikasi Syafira App</title>
<style>
@page Section1 { margin: 1.7cm; }
div.Section1 { page: Section1; }
body { font-family: Aptos, Calibri, Arial, sans-serif; font-size: 10.5pt; color: #222222; line-height: 1.25; }
h1 { color: #1F4E79; font-size: 18pt; border-bottom: 1px solid #4472C4; padding-bottom: 5px; page-break-after: avoid; }
h2 { color: #4472C4; font-size: 13pt; page-break-after: avoid; }
h3 { color: #70AD47; font-size: 11.5pt; page-break-after: avoid; }
table { border-collapse: collapse; width: 100%; margin: 8px 0 14px; }
th { background: #4472C4; color: #FFFFFF; font-weight: bold; }
th, td { border: 1px solid #8FAADC; padding: 6px; vertical-align: top; }
.key { background: #D9EAF7; font-weight: bold; }
.approved { background: #E2F0D9; }.pending { background: #FFF2CC; }.rejected { background: #FCE4D6; }
.code { font-family: Consolas, monospace; font-size: 8.5pt; background: #F3F6F9; border: 1px solid #D9E2F3; padding: 8px; white-space: pre-wrap; }
.cover { text-align: center; margin-top: 110pt; }.cover h1 { border: none; font-size: 27pt; }.cover h2 { color: #2E7D32; font-size: 30pt; }
.footer { text-align: center; color: #777777; font-size: 9pt; }
.small { font-size: 9pt; }
</style>
</head>
<body><div class="Section1">

<div class="cover">
<h1>DOKUMENTASI LENGKAP SISTEM</h1>
<h2>SYAFIRA APP</h2>
<p style="font-size:14pt">Aplikasi Monitoring dan Pelaporan Progres Pekerjaan</p>
<p style="margin-top:70pt">Platform: Laravel 12 + Inertia.js + React<br>Versi dokumen: 1.0<br>Tanggal: 28 November 2026</p>
</div>
<p style="page-break-before:always"></p>

<h1>1. Identitas dan Ruang Lingkup Dokumen</h1>
<table>
<tr><td class="key" width="25%">Nama Sistem</td><td>Syafira App</td></tr>
<tr><td class="key">Framework Backend</td><td>Laravel 12</td></tr>
<tr><td class="key">Frontend</td><td>React melalui Inertia.js</td></tr>
<tr><td class="key">Tujuan</td><td>Melakukan monitoring proyek, pencatatan progres pekerjaan, validasi laporan, serta pembuatan laporan PDF.</td></tr>
<tr><td class="key">Sumber Analisis</td><td>Route, Controller, Migration, Model, dan Seeder pada workspace aplikasi.</td></tr>
</table>

<h1>2. Alur Bisnis</h1>
<h2>2.1 Gambaran Umum</h2>
<p>Sistem membagi pengguna menjadi tiga peran utama: Admin, Site Manager, dan Pimpinan. Setiap peran memiliki tanggung jawab berbeda, tetapi saling terhubung melalui data proyek, item pekerjaan, laporan progres, status laporan, dan foto progres.</p>

<table>
<tr><th>Urutan</th><th>Pelaku</th><th>Proses</th><th>Hasil</th></tr>
<tr><td>1</td><td>Admin</td><td>Mengelola pengguna, role, proyek, dan item pekerjaan.</td><td>Data master proyek siap digunakan.</td></tr>
<tr><td>2</td><td>Admin</td><td>Menetapkan seorang Site Manager pada proyek.</td><td>Proyek masuk ke daftar proyek Site Manager.</td></tr>
<tr><td>3</td><td>Site Manager</td><td>Membuat laporan progres untuk item pekerjaan proyek.</td><td>Laporan dibuat dengan status pending.</td></tr>
<tr><td>4</td><td>Site Manager</td><td>Mengunggah foto dan menambah catatan progres.</td><td>Dokumentasi lapangan tersimpan.</td></tr>
<tr><td>5</td><td>Pimpinan</td><td>Memeriksa dan memutuskan laporan.</td><td>Laporan approved atau rejected.</td></tr>
<tr><td>6</td><td>Pimpinan</td><td>Memantau keseluruhan progres serta mencetak laporan.</td><td>Monitoring dan laporan PDF tersedia.</td></tr>
</table>

<h2>2.2 Siklus Hidup Laporan</h2>
<table>
<tr><th>Status</th><th>Kondisi</th><th>Hak Perubahan</th></tr>
<tr class="pending"><td>pending</td><td>Laporan baru atau telah diedit dan menunggu validasi Pimpinan.</td><td>Site Manager dapat mengubah atau menghapus.</td></tr>
<tr class="approved"><td>approved</td><td>Laporan diterima dan digunakan sebagai progres resmi.</td><td>Site Manager tidak dapat mengubah atau menghapus.</td></tr>
<tr class="rejected"><td>rejected</td><td>Laporan ditolak Pimpinan.</td><td>Site Manager dapat memperbaiki, lalu status kembali pending.</td></tr>
</table>
<p style="text-align:center;font-size:14pt"><b>pending ─ Approved ─▶ approved</b><br><b>pending/rejected ─ Rejected ─▶ rejected ─ Edit ─▶ pending</b></p>

<h2>2.3 Alur Login</h2>
<ol>
<li>Pengguna membuka halaman login atau registrasi.</li>
<li>Sistem memvalidasi kredensial pengguna.</li>
<li>Session diregenerasi setelah autentikasi berhasil.</li>
<li>Nilai role_id digunakan untuk menentukan dashboard tujuan.</li>
<li>role_id 1 diarahkan ke Admin, 2 ke Site Manager, dan 3 ke Pimpinan.</li>
</ol>

<h2>2.4 Proses Bisnis per Peran</h2>
<h3>Admin</h3>
<ol>
<li>Kelola akun pengguna beserta role.</li>
<li>Buat, ubah, atau hapus proyek.</li>
<li>Tetapkan Site Manager pada proyek.</li>
<li>Buat, ubah, atau hapus item pekerjaan.</li>
<li>Pantau seluruh proyek dan laporan.</li>
</ol>

<h3>Site Manager</h3>
<ol>
<li>Melihat proyek yang memiliki site_manager_id sama dengan ID pengguna login.</li>
<li>Melihat item pekerjaan pada proyek ditugaskan.</li>
<li>Membuat laporan dengan persentase, tanggal, catatan, dan foto.</li>
<li>Mengubah atau menghapus laporan yang belum approved.</li>
<li>Melihat riwayat laporan miliknya.</li>
</ol>

<h3>Pimpinan</h3>
<ol>
<li>Melihat ringkasan proyek dan rata-rata progres laporan approved.</li>
<li>Memantau seluruh proyek beserta item dan laporan.</li>
<li>Menyetujui atau menolak laporan progres.</li>
<li>Menyaring dan mencetak laporan progres dalam PDF.</li>
</ol>

<p style="page-break-before:always"></p>
<h1>3. Daftar Modul dan Route</h1>
<table>
<tr><th>Modul</th><th>Fungsi</th><th>Route Utama</th><th>Metode</th></tr>
<tr><td>Autentikasi</td><td>Login, registrasi, lupa password, verifikasi email, logout.</td><td>/login, /register, /logout</td><td>GET/POST</td></tr>
<tr><td>Profil</td><td>Lihat, ubah, dan hapus profil.</td><td>/profile</td><td>GET/PATCH/DELETE</td></tr>
<tr><td>Dashboard Admin</td><td>Ringkasan data admin.</td><td>/admin/dashboard</td><td>GET</td></tr>
<tr><td>Manajemen Pengguna</td><td>CRUD pengguna dan role.</td><td>/admin/users</td><td>GET/POST/PUT/DELETE</td></tr>
<tr><td>Manajemen Proyek</td><td>CRUD proyek dan penetapan Site Manager.</td><td>/admin/projects</td><td>GET/POST/PUT/DELETE</td></tr>
<tr><td>Manajemen Item Pekerjaan</td><td>CRUD item pekerjaan pada proyek.</td><td>/admin/work-items</td><td>GET/POST/PUT/DELETE</td></tr>
<tr><td>Monitoring Admin</td><td>Melihat seluruh relasi proyek dan laporan.</td><td>/admin/monitoring</td><td>GET</td></tr>
<tr><td>Dashboard Site Manager</td><td>Ringkasan proyek ditugaskan.</td><td>/site-manager/dashboard</td><td>GET</td></tr>
<tr><td>Proyek Saya</td><td>Melihat proyek milik Site Manager login.</td><td>/site-manager/my-projects</td><td>GET</td></tr>
<tr><td>Laporan Progres</td><td>CRUD laporan dan foto progres.</td><td>/site-manager/progress-reports</td><td>GET/POST/PUT/DELETE</td></tr>
<tr><td>Riwayat Laporan</td><td>Lihat semua laporan milik pengguna login.</td><td>/site-manager/report-history</td><td>GET</td></tr>
<tr><td>Dashboard Pimpinan</td><td>Ringkasan dan keputusan laporan.</td><td>/pimpinan/dashboard</td><td>GET/PUT</td></tr>
<tr><td>Monitoring Pimpinan</td><td>Melihat seluruh proyek secara real-time.</td><td>/pimpinan/monitoring-proyek</td><td>GET</td></tr>
<tr><td>Cetak Laporan</td><td>Menampilkan dan mencetak laporan PDF.</td><td>/pimpinan/cetak-laporan</td><td>GET</td></tr>
</table>

<h1>4. Struktur Tabel dan Skema Migration Laravel 12</h1>
<h2>4.1 Tabel roles</h2>
<p>Sumber: <span class="code">2026_09_28_070717_create_roles_table.php</span></p>
<table>
<tr><th>Kolom</th><th>Tipe</th><th>Sifat</th><th>Deskripsi</th></tr>
<tr><td>id</td><td>bigint UNSIGNED</td><td>Primary key, auto increment</td><td>ID role.</td></tr>
<tr><td>name</td><td>varchar(255)</td><td>Required</td><td>Nama role: admin, site_manager, pimpinan.</td></tr>
<tr><td>created_at</td><td>timestamp</td><td>Nullable</td><td>Waktu dibuat.</td></tr>
<tr><td>updated_at</td><td>timestamp</td><td>Nullable</td><td>Waktu diperbarui.</td></tr>
</table>

<h2>4.2 Tabel users</h2>
<p>Sumber: migration users bawaan Laravel.</p>
<table>
<tr><th>Kolom</th><th>Tipe</th><th>Sifat</th><th>Deskripsi</th></tr>
<tr><td>id</td><td>bigint UNSIGNED</td><td>Primary key</td><td>ID pengguna.</td></tr>
<tr><td>name</td><td>varchar(255)</td><td>Required</td><td>Nama pengguna.</td></tr>
<tr><td>email</td><td>varchar(255)</td><td>Unique, required</td><td>Email login.</td></tr>
<tr><td>email_verified_at</td><td>timestamp</td><td>Nullable</td><td>Waktu verifikasi email.</td></tr>
<tr><td>password</td><td>varchar(255)</td><td>Required</td><td>Password hasil hash.</td></tr>
<tr><td>role_id</td><td>bigint UNSIGNED</td><td>Foreign key</td><td>Relasi ke roles; cascade delete.</td></tr>
<tr><td>remember_token</td><td>varchar(100)</td><td>Nullable</td><td>Token sesi ingat login.</td></tr>
<tr><td>created_at/updated_at</td><td>timestamp</td><td>Nullable</td><td>Audit waktu.</td></tr>
</table>

<h2>4.3 Tabel projects</h2>
<p>Sumber: <span class="code">2026_09_28_070808_create_projects_table.php</span></p>
<table>
<tr><th>Kolom</th><th>Tipe</th><th>Sifat</th><th>Deskripsi</th></tr>
<tr><td>id</td><td>bigint UNSIGNED</td><td>Primary key</td><td>ID proyek.</td></tr>
<tr><td>nama_proyek</td><td>varchar(255)</td><td>Required</td><td>Nama proyek.</td></tr>
<tr><td>lokasi</td><td>varchar(255)</td><td>Required</td><td>Lokasi proyek.</td></tr>
<tr><td>tanggal_mulai</td><td>date</td><td>Required</td><td>Tanggal dimulai.</td></tr>
<tr><td>estimasi_penyelesaian</td><td>date</td><td>Required</td><td>Estimasi selesai.</td></tr>
<tr><td>site_manager_id</td><td>bigint UNSIGNED</td><td>Foreign key</td><td>Relasi ke users; cascade delete.</td></tr>
<tr><td>created_at/updated_at</td><td>timestamp</td><td>Nullable</td><td>Audit waktu.</td></tr>
</table>

<h2>4.4 Tabel work_items</h2>
<p>Sumber: <span class="code">2026_09_28_070852_create_work_items_table.php</span></p>
<table>
<tr><th>Kolom</th><th>Tipe</th><th>Sifat</th><th>Deskripsi</th></tr>
<tr><td>id</td><td>bigint UNSIGNED</td><td>Primary key</td><td>ID item pekerjaan.</td></tr>
<tr><td>project_id</td><td>bigint UNSIGNED</td><td>Foreign key</td><td>Relasi ke projects; cascade delete.</td></tr>
<tr><td>nama_item</td><td>varchar(255)</td><td>Required</td><td>Nama item pekerjaan.</td></tr>
<tr><td>deskripsi</td><td>text</td><td>Nullable</td><td>Penjelasan pekerjaan.</td></tr>
<tr><td>created_at/updated_at</td><td>timestamp</td><td>Nullable</td><td>Audit waktu.</td></tr>
</table>

<h2>4.5 Tabel progress_reports</h2>
<p>Sumber: <span class="code">2026_09_28_070934_create_progress_reports_table.php</span></p>
<table>
<tr><th>Kolom</th><th>Tipe</th><th>Sifat</th><th>Deskripsi</th></tr>
<tr><td>id</td><td>bigint UNSIGNED</td><td>Primary key</td><td>ID laporan.</td></tr>
<tr><td>work_item_id</td><td>bigint UNSIGNED</td><td>Foreign key</td><td>Relasi ke work_items; cascade delete.</td></tr>
<tr><td>user_id</td><td>bigint UNSIGNED</td><td>Foreign key</td><td>Relasi ke users sebagai pelapor; cascade delete.</td></tr>
<tr><td>tanggal_laporan</td><td>date</td><td>Required</td><td>Tanggal pelaporan.</td></tr>
<tr><td>persentase_progres</td><td>decimal(5,2)</td><td>Required</td><td>Persentase 0–100.</td></tr>
<tr><td>catatan</td><td>text</td><td>Nullable</td><td>Catatan lapangan.</td></tr>
<tr><td>status</td><td>enum</td><td>Default pending</td><td>pending, approved, atau rejected.</td></tr>
<tr><td>created_at/updated_at</td><td>timestamp</td><td>Nullable</td><td>Audit waktu.</td></tr>
</table>

<h2>4.6 Tabel progress_photos</h2>
<p>Sumber: <span class="code">2026_09_28_071015_create_progress_photos_table.php</span></p>
<table>
<tr><th>Kolom</th><th>Tipe</th><th>Sifat</th><th>Deskripsi</th></tr>
<tr><td>id</td><td>bigint UNSIGNED</td><td>Primary key</td><td>ID foto.</td></tr>
<tr><td>progress_report_id</td><td>bigint UNSIGNED</td><td>Foreign key</td><td>Relasi ke progress_reports; cascade delete.</td></tr>
<tr><td>path_foto</td><td>varchar(255)</td><td>Required</td><td>Lokasi file foto.</td></tr>
<tr><td>created_at/updated_at</td><td>timestamp</td><td>Nullable</td><td>Audit waktu.</td></tr>
</table>

<h2>4.7 Ringkasan Foreign Key</h2>
<table>
<tr><th>Tabel</th><th>Kolom Foreign Key</th><th>Merujuk</th><th>On Delete</th></tr>
<tr><td>users</td><td>role_id</td><td>roles.id</td><td>Cascade</td></tr>
<tr><td>projects</td><td>site_manager_id</td><td>users.id</td><td>Cascade</td></tr>
<tr><td>work_items</td><td>project_id</td><td>projects.id</td><td>Cascade</td></tr>
<tr><td>progress_reports</td><td>work_item_id</td><td>work_items.id</td><td>Cascade</td></tr>
<tr><td>progress_reports</td><td>user_id</td><td>users.id</td><td>Cascade</td></tr>
<tr><td>progress_photos</td><td>progress_report_id</td><td>progress_reports.id</td><td>Cascade</td></tr>
</table>

<p style="page-break-before:always"></p>
<h1>5. Model Laravel 12</h1>
<h2>5.1 Role</h2>
<p>Lokasi: <b>app/Models/Role.php</b></p>
<div class="code">class Role extends Model
{
    protected $guarded = [];

    public function users()
    {
        return $this-&gt;hasMany(User::class);
    }
}</div>

<h2>5.2 User</h2>
<p>Lokasi: <b>app/Models/User.php</b></p>
<div class="code">class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = [];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' =&gt; 'datetime', 'password' =&gt; 'hashed'];
    }

    public function role()
    {
        return $this-&gt;belongsTo(Role::class, 'role_id');
    }

    public function projects()
    {
        return $this-&gt;hasMany(Project::class, 'site_manager_id');
    }
}</div>

<h2>5.3 Project</h2>
<p>Lokasi: <b>app/Models/Project.php</b></p>
<div class="code">class Project extends Model
{
    protected $guarded = [];

    public function siteManager()
    {
        return $this-&gt;belongsTo(User::class, 'site_manager_id');
    }

    public function workItems()
    {
        return $this-&gt;hasMany(WorkItem::class, 'project_id');
    }
}</div>

<h2>5.4 WorkItem</h2>
<p>Lokasi: <b>app/Models/WorkItem.php</b></p>
<div class="code">class WorkItem extends Model
{
    protected $guarded = [];

    public function project()
    {
        return $this-&gt;belongsTo(Project::class, 'project_id');
    }

    public function progressReports()
    {
        return $this-&gt;hasMany(ProgressReport::class, 'work_item_id');
    }
}</div>

<h2>5.5 ProgressReport</h2>
<p>Lokasi: <b>app/Models/ProgressReport.php</b></p>
<div class="code">class ProgressReport extends Model
{
    protected $guarded = [];

    public function workItem()
    {
        return $this-&gt;belongsTo(WorkItem::class, 'work_item_id');
    }

    public function user()
    {
        return $this-&gt;belongsTo(User::class, 'user_id');
    }

    public function progressPhotos()
    {
        return $this-&gt;hasMany(ProgressPhoto::class, 'progress_report_id');
    }
}</div>

<h2>5.6 ProgressPhoto</h2>
<p>Lokasi: <b>app/Models/ProgressPhoto.php</b></p>
<div class="code">class ProgressPhoto extends Model
{
    protected $guarded = [];

    public function progressReport()
    {
        return $this-&gt;belongsTo(ProgressReport::class);
    }
}</div>

<p style="page-break-before:always"></p>
<h1>6. Relasi Model</h1>
<table>
<tr><th>Model Utama</th><th>Relasi</th><th>Model Terkait</th><th>Foreign Key</th><th>Kardinalitas</th></tr>
<tr><td>Role</td><td>hasMany</td><td>User</td><td>users.role_id</td><td>1 role memiliki banyak user.</td></tr>
<tr><td>User</td><td>belongsTo</td><td>Role</td><td>role_id</td><td>Banyak user memiliki satu role.</td></tr>
<tr><td>User</td><td>hasMany</td><td>Project</td><td>projects.site_manager_id</td><td>1 Site Manager menangani banyak proyek.</td></tr>
<tr><td>Project</td><td>belongsTo</td><td>User</td><td>site_manager_id</td><td>Banyak proyek ditangani satu Site Manager.</td></tr>
<tr><td>Project</td><td>hasMany</td><td>WorkItem</td><td>work_items.project_id</td><td>1 proyek memiliki banyak item pekerjaan.</td></tr>
<tr><td>WorkItem</td><td>belongsTo</td><td>Project</td><td>project_id</td><td>Banyak item milik satu proyek.</td></tr>
<tr><td>WorkItem</td><td>hasMany</td><td>ProgressReport</td><td>progress_reports.work_item_id</td><td>1 item memiliki banyak laporan.</td></tr>
<tr><td>ProgressReport</td><td>belongsTo</td><td>WorkItem</td><td>work_item_id</td><td>Banyak laporan untuk satu item.</td></tr>
<tr><td>ProgressReport</td><td>belongsTo</td><td>User</td><td>user_id</td><td>Banyak laporan dibuat satu Site Manager.</td></tr>
<tr><td>ProgressReport</td><td>hasMany</td><td>ProgressPhoto</td><td>progress_photos.progress_report_id</td><td>1 laporan memiliki banyak foto.</td></tr>
<tr><td>ProgressPhoto</td><td>belongsTo</td><td>ProgressReport</td><td>progress_report_id</td><td>Banyak foto milik satu laporan.</td></tr>
</table>

<h2>6.1 Diagram Relasi</h2>
<div class="code">Role 1 ────────&lt; User 1 ────────&lt; Project 1 ────────&lt; WorkItem 1 ────────&lt; ProgressReport 1 ────────&lt; ProgressPhoto
                         │                                              │
                         └──────────────────────────────────────────────┘
                        Pelapor (progress_reports.user_id)</div>

<h1>7. Seeder Model</h1>
<h2>7.1 Urutan Eksekusi DatabaseSeeder</h2>
<ol>
<li>RoleSeeder</li>
<li>UserSeeder</li>
<li>ProjectSeeder</li>
<li>WorkItemSeeder</li>
<li>ProgressReportSeeder</li>
<li>ProgressPhotoSeeder</li>
</ol>

<h2>7.2 DatabaseSeeder</h2>
<div class="code">public function run(): void
{
    $this-&gt;call([
        RoleSeeder::class,
        UserSeeder::class,
        ProjectSeeder::class,
        WorkItemSeeder::class,
        ProgressReportSeeder::class,
        ProgressPhotoSeeder::class,
    ]);
}</div>

<h2>7.3 RoleSeeder</h2>
<table>
<tr><th>Data</th><th>Role ID</th></tr>
<tr><td>admin</td><td>1</td></tr>
<tr><td>site_manager</td><td>2</td></tr>
<tr><td>pimpinan</td><td>3</td></tr>
</table>

<h2>7.4 UserSeeder</h2>
<table>
<tr><th>Nama</th><th>Email</th><th>Role ID</th><th>Password Awal</th></tr>
<tr><td>Administrator</td><td>admin@resvara.com</td><td>1</td><td>password123</td></tr>
<tr><td>Budi Santoso</td><td>sitemanager@resvara.com</td><td>2</td><td>password123</td></tr>
<tr><td>Direktur Utama</td><td>pimpinan@resvara.com</td><td>3</td><td>password123</td></tr>
</table>

<h2>7.5 ProjectSeeder</h2>
<table>
<tr><th>Field</th><th>Nilai</th></tr>
<tr><td>Nama proyek</td><td>Pembangunan Gedung Perkantoran Baru</td></tr>
<tr><td>Lokasi</td><td>Jl. Sudirman, Jakarta Pusat</td></tr>
<tr><td>Tanggal mulai</td><td>2026-10-01</td></tr>
<tr><td>Estimasi penyelesaian</td><td>2027-08-31</td></tr>
<tr><td>Site Manager</td><td>User ID 2, Budi Santoso</td></tr>
</table>

<h2>7.6 WorkItemSeeder</h2>
<table>
<tr><th>ID</th><th>Project ID</th><th>Nama Item</th><th>Deskripsi</th></tr>
<tr><td>1</td><td>1</td><td>Pekerjaan Persiapan &amp; Pengukuran</td><td>Pembersihan lahan dan pengukuran bowplank.</td></tr>
<tr><td>2</td><td>1</td><td>Pekerjaan Pondasi</td><td>Penggalian dan pengecoran pondasi tapak.</td></tr>
</table>

<h2>7.7 ProgressReportSeeder</h2>
<table>
<tr><th>ID</th><th>Work Item</th><th>User</th><th>Tanggal</th><th>Progres</th><th>Status</th></tr>
<tr><td>1</td><td>1</td><td>2</td><td>2026-10-05</td><td>100.00%</td><td>pending</td></tr>
<tr><td>2</td><td>2</td><td>2</td><td>2026-10-15</td><td>45.50%</td><td>pending</td></tr>
</table>

<h2>7.8 ProgressPhotoSeeder</h2>
<table>
<tr><th>Progress Report ID</th><th>Path Foto</th></tr>
<tr><td>1</td><td>uploads/progres/lahan_bersih.jpg</td></tr>
<tr><td>2</td><td>uploads/progres/galian_pondasi.jpg</td></tr>
</table>

<h1>8. Contoh Perintah Laravel</h1>
<div class="code">php artisan migrate
php artisan db:seed
php artisan migrate:fresh --seed
php artisan route:list</div>

<h1>9. Temuan Implementasi dan Rekomendasi</h1>
<ul>
<li>Tambahkan middleware khusus role pada route Admin, Site Manager, dan Pimpinan agar user tidak dapat melewati prefix dengan role salah.</li>
<li>Tambahkan pemeriksaan kepemilikan laporan pada update dan delete agar laporan milik Site Manager lain tidak dapat diakses.</li>
<li>Pertimbangkan menambahkan filter status approved pada laporan PDF jika laporan PDF hanya boleh berisi laporan resmi.</li>
<li>Tambahkan index pada kolom pencarian dan foreign key jika volume data meningkat.</li>
<li>Gunakan database transaction pada operasi yang melibatkan data induk dan foto.</li>
<li>Gunakan storage disk public atau private secara konsisten pada seeder dan proses unggah foto.</li>
</ul>

<h1>10. Kesimpulan</h1>
<p>Syafira App terdiri atas enam entitas inti: Role, User, Project, WorkItem, ProgressReport, dan ProgressPhoto. Alur utamanya dimulai dari Admin yang menyiapkan data, dilanjutkan Site Manager yang melaporkan progres, dan diakhiri Pimpinan yang memvalidasi serta mencetak laporan. Dokumen ini dapat digunakan sebagai acuan pengembangan, basis data, pengujian, implementasi, dan pelatihan pengguna.</p>

<div class="footer">Dokumentasi Lengkap Syafira App | 28 November 2026</div>
</div></body></html>
HTML;

file_put_contents($output, "\xEF\xBB\xBF" . $html);
echo $output;

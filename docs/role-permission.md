# Dokumentasi Role dan Permission

Dokumen ini menjelaskan sistem role dan permission yang dipakai di project Bimbel Multi-Tenant berdasarkan kode yang sudah dibuat.

## Tujuan

Role dan permission dipakai untuk mengatur:

- user boleh membuka menu apa;
- user boleh mengakses route apa;
- akses tetap terpisah antar tenant;
- role bawaan seperti admin, tutor, siswa, dan orang tua bisa dipakai di modul berikutnya.

Contoh:

- Admin Bimbel boleh mengelola cabang.
- Siswa tidak boleh membuka halaman master data cabang.
- Super Admin punya semua permission secara global.

## Struktur Database

Sistem akses memakai 4 tabel utama.

### `roles`

Menyimpan daftar role.

Kolom penting:

| Kolom | Fungsi |
| --- | --- |
| `id` | ID role |
| `tenant_id` | ID tenant pemilik role. Bisa `null` untuk role global |
| `name` | Nama role yang tampil ke user |
| `slug` | Kode role yang dipakai di kode |
| `description` | Keterangan role |
| `is_system` | Penanda role bawaan sistem |

Contoh data:

| tenant_id | name | slug |
| --- | --- | --- |
| null | Super Admin | `super-admin` |
| 1 | Admin Bimbel | `admin-bimbel` |
| 1 | Tutor | `tutor` |
| 1 | Siswa | `siswa` |
| 1 | Orang Tua | `orang-tua` |

Role dengan `tenant_id = null` adalah role global.
Role dengan `tenant_id` berisi angka hanya berlaku untuk tenant tersebut.

### `permissions`

Menyimpan daftar izin yang bisa diberikan ke role.

Kolom penting:

| Kolom | Fungsi |
| --- | --- |
| `id` | ID permission |
| `name` | Nama permission |
| `slug` | Kode permission yang dipakai di route/menu |
| `group_name` | Grup modul permission |
| `description` | Keterangan permission |

Contoh data:

| name | slug | group_name |
| --- | --- | --- |
| Dashboard | `dashboard.view` | dashboard |
| Kelola User | `users.manage` | akses |
| Kelola Cabang | `branches.manage` | master-data |
| Kelola Siswa | `students.manage` | master-data |

### `permission_role`

Tabel pivot untuk menghubungkan role dengan permission.

Artinya:

```text
role admin-bimbel punya permission branches.manage
```

Relasinya disimpan sebagai:

```text
role_id + permission_id
```

### `role_user`

Tabel pivot untuk menghubungkan user dengan role.

Artinya:

```text
user arif punya role admin-bimbel
```

Relasinya disimpan sebagai:

```text
role_id + user_id
```

## Relasi Antar Tabel

Gambaran besarnya:

```text
tenants
  └── users
        └── role_user
              └── roles
                    └── permission_role
                          └── permissions
```

Dalam kalimat:

1. User berada di dalam tenant.
2. User punya satu atau lebih role.
3. Role punya satu atau lebih permission.
4. Permission menentukan route/menu yang boleh dibuka.

## File Penting

| File | Fungsi |
| --- | --- |
| `database/migrations/2026_06_08_000004_create_role_permission_tables.php` | Membuat tabel `roles`, `permissions`, `permission_role`, `role_user` |
| `app/Models/Role.php` | Model role dan relasinya ke permission/user |
| `app/Models/Permission.php` | Model permission dan relasinya ke role |
| `app/Models/User.php` | Method cek role dan permission user |
| `app/Http/Middleware/EnsureUserHasPermission.php` | Middleware untuk membatasi akses route |
| `database/seeders/RolePermissionSeeder.php` | Membuat role dan permission bawaan |
| `resources/views/partials/sidebar.blade.php` | Menampilkan menu berdasarkan permission |
| `routes/web.php` | Memasang middleware permission ke route |

## Role Bawaan

Role bawaan dibuat di `RolePermissionSeeder`.

### `super-admin`

Scope: global, `tenant_id = null`.

Role ini mendapat semua permission.

Dipakai untuk akses global lintas tenant.

### `admin-bimbel`

Scope: per tenant.

Role ini mendapat permission utama untuk mengelola tenant bimbel.

Permission yang sekarang diberikan:

```text
dashboard.view
tenants.manage
users.manage
branches.manage
students.manage
parents.manage
tutors.manage
programs.manage
classes.manage
schedules.view
schedules.manage
attendance.manage
attendance.view
billing.manage
billing.view
learning.manage
learning.view
reports.view
```

### `tutor`

Scope: per tenant.

Permission:

```text
dashboard.view
schedules.view
attendance.manage
learning.manage
reports.view
```

### `siswa`

Scope: per tenant.

Permission:

```text
dashboard.view
schedules.view
attendance.self
billing.view
learning.view
```

### `orang-tua`

Scope: per tenant.

Permission:

```text
dashboard.view
schedules.view
attendance.view
billing.view
learning.view
```

## Cara User Mendapat Role

User mendapat role lewat method `assignRole()` di model `User`.

File:

```text
app/Models/User.php
```

Contoh:

```php
$user->assignRole('admin-bimbel');
```

Method ini akan mencari role:

- slug role sesuai parameter;
- role global dengan `tenant_id = null`; atau
- role tenant sesuai `tenant_id` user.

Setelah ditemukan, role disimpan ke tabel `role_user`.

## Cara Cek Role User

Gunakan:

```php
$user->hasRole('admin-bimbel');
```

Return:

```text
true / false
```

Contoh:

```php
if ($user->hasRole('admin-bimbel')) {
    // user adalah admin tenant
}
```

## Cara Cek Permission User

Gunakan:

```php
$user->hasPermission('branches.manage');
```

Return:

```text
true / false
```

Cara kerjanya:

1. Ambil semua role milik user.
2. Batasi role global atau role tenant user.
3. Cek apakah salah satu role punya permission yang diminta.

Contoh:

```php
if ($user->hasPermission('users.manage')) {
    // boleh mengelola user
}
```

## Middleware Permission

Middleware ada di:

```text
app/Http/Middleware/EnsureUserHasPermission.php
```

Alias middleware didaftarkan di:

```text
bootstrap/app.php
```

Aliasnya:

```php
'permission' => EnsureUserHasPermission::class
```

Cara pakai di route:

```php
Route::get('/admin/user-access', [UserAccessController::class, 'index'])
    ->middleware('permission:users.manage')
    ->name('admin.user-access.index');
```

Artinya:

```text
Hanya user yang punya permission users.manage yang boleh membuka route ini.
```

Kalau user tidak punya permission, aplikasi akan menampilkan error `403 Forbidden`.

## Contoh Route yang Sudah Dilindungi

### Role dan Permission

```php
Route::get('/admin/user-access', [UserAccessController::class, 'index'])
    ->middleware('permission:users.manage')
    ->name('admin.user-access.index');
```

Butuh permission:

```text
users.manage
```

### Cabang

```php
Route::resource('/master-data/branches', BranchController::class)
    ->except('show')
    ->middleware('permission:branches.manage')
    ->names('master-data.branches');
```

Butuh permission:

```text
branches.manage
```

## Menu Sidebar

Menu di sidebar juga memakai permission.

File:

```text
resources/views/partials/sidebar.blade.php
```

Contoh konfigurasi menu:

```php
[
    'label' => 'Cabang',
    'icon' => 'bi-buildings',
    'route' => 'master-data.branches.index',
    'active' => 'master-data.branches.*',
    'permission' => 'branches.manage',
],
```

Kode pengecekan:

```blade
@continue(isset($menu['permission']) && ! auth()->user()?->hasPermission($menu['permission']))
```

Artinya:

```text
Kalau menu punya permission dan user tidak punya permission itu, menu tidak ditampilkan.
```

Jadi route dan sidebar sama-sama dilindungi:

- route mencegah akses langsung dari URL;
- sidebar menyembunyikan menu yang tidak boleh dipakai.

## Register User Baru

Saat user register, sistem membuat tenant dan user.

File:

```text
app/Services/AuthenticationService.php
```

Alurnya:

1. Buat tenant dari `tenant_name`.
2. Buat user pertama di tenant tersebut.
3. Jalankan `RolePermissionSeeder`.
4. Berikan role `admin-bimbel` ke user tersebut.

Kode penting:

```php
app(RolePermissionSeeder::class)->run();
$user->assignRole('admin-bimbel');
```

Jadi user pertama setiap tenant otomatis menjadi admin tenant.

## Cara Menambahkan Permission Baru

Misalnya ingin menambahkan permission:

```text
rooms.manage
```

Langkahnya:

1. Buka `database/seeders/RolePermissionSeeder.php`.
2. Tambahkan permission ke array `$permissions`.

Contoh:

```php
['Kelola Ruangan', 'rooms.manage', 'akademik'],
```

3. Tambahkan slug permission itu ke role yang boleh mengakses.

Contoh untuk `admin-bimbel`:

```php
'rooms.manage',
```

4. Jalankan seeder:

```bash
php artisan db:seed --class=RolePermissionSeeder
```

5. Gunakan middleware di route:

```php
Route::resource('/master-data/rooms', RoomController::class)
    ->middleware('permission:rooms.manage');
```

6. Tambahkan menu sidebar:

```php
[
    'label' => 'Ruangan',
    'icon' => 'bi-door-open',
    'route' => 'master-data.rooms.index',
    'active' => 'master-data.rooms.*',
    'permission' => 'rooms.manage',
],
```

## Cara Memberi Role ke User Lewat Tinker

Contoh memberi role admin ke user:

```bash
php artisan tinker
```

Lalu:

```php
$user = App\Models\User::where('email', 'admin@example.com')->first();
$user->assignRole('admin-bimbel');
```

Contoh memberi role super admin:

```php
$user = App\Models\User::where('email', 'admin@example.com')->first();
$user->assignRole('super-admin');
```

## Cara Mengecek Role User di MySQL

Query:

```sql
SELECT
    users.id,
    users.name,
    users.email,
    tenants.name AS tenant,
    GROUP_CONCAT(roles.slug ORDER BY roles.slug SEPARATOR ', ') AS roles
FROM users
LEFT JOIN tenants ON tenants.id = users.tenant_id
LEFT JOIN role_user ON role_user.user_id = users.id
LEFT JOIN roles ON roles.id = role_user.role_id
GROUP BY users.id, users.name, users.email, tenants.name;
```

## Cara Mengecek Permission User di MySQL

Query:

```sql
SELECT
    users.email,
    roles.slug AS role,
    permissions.slug AS permission
FROM users
JOIN role_user ON role_user.user_id = users.id
JOIN roles ON roles.id = role_user.role_id
JOIN permission_role ON permission_role.role_id = roles.id
JOIN permissions ON permissions.id = permission_role.permission_id
WHERE users.email = 'admin@example.com'
ORDER BY roles.slug, permissions.slug;
```

## Catatan Multi-Tenant

Role tenant dibuat per tenant.

Contoh:

```text
Tenant A punya role admin-bimbel sendiri.
Tenant B punya role admin-bimbel sendiri.
```

Walaupun slug sama-sama `admin-bimbel`, datanya berbeda karena `tenant_id` berbeda.

Ini penting supaya perubahan akses di satu tenant tidak otomatis mengubah tenant lain.

## Ringkasan Alur Akses

Contoh user membuka menu Cabang:

1. User login.
2. Sidebar mengecek `auth()->user()->hasPermission('branches.manage')`.
3. Kalau punya permission, menu Cabang tampil.
4. User klik `/master-data/branches`.
5. Route menjalankan middleware `permission:branches.manage`.
6. Middleware memanggil `$user->hasPermission('branches.manage')`.
7. Kalau true, halaman dibuka.
8. Kalau false, tampil `403 Forbidden`.

## Status Saat Ini

Permission yang sudah aktif dipakai:

| Permission | Dipakai untuk |
| --- | --- |
| `users.manage` | Halaman Role & Permission |
| `branches.manage` | CRUD Cabang |

Permission lain sudah disiapkan untuk modul berikutnya:

| Permission | Rencana modul |
| --- | --- |
| `students.manage` | Master data siswa |
| `parents.manage` | Master data orang tua |
| `tutors.manage` | Master data tutor |
| `programs.manage` | Program dan mapel |
| `classes.manage` | Ruangan dan kelas |
| `schedules.manage` | Jadwal dan sesi |
| `attendance.manage` | Presensi |
| `billing.manage` | Tagihan dan pembayaran |
| `learning.manage` | Materi, tugas, ujian |
| `reports.view` | Dashboard dan laporan |

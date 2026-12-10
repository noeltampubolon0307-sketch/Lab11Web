<?php
// index.php - FRONT CONTROLLER sekaligus ROUTER.
// Semua request masuk lewat file ini (didukung .htaccess), lalu diarahkan ke modul.
session_start();
ob_start();   // agar redirect (header) tetap bisa dipanggil dari dalam modul

// true  : URL ringkas /user/tambah (butuh mod_rewrite + .htaccess)
// false : URL /index.php/user/tambah (tanpa rewrite)
const USE_REWRITE = true;

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Helper.php";
require_once __DIR__ . "/class/Auth.php";      // Praktikum 11

// Membaca path, contoh: /user/tambah -> ["user", "tambah"]
$path     = $_SERVER["PATH_INFO"] ?? "/user/index";
$segments = array_values(array_filter(explode("/", trim($path, "/")), "strlen"));
$module   = $segments[0] ?? "user";
$page     = $segments[1] ?? "index";

// WHITELIST route: hanya route di daftar ini yang boleh dimuat.
$routes = [
    "user/index"  => ["file" => __DIR__ . "/module/user/index.php",  "title" => "Daftar Pengguna"],
    "user/tambah" => ["file" => __DIR__ . "/module/user/tambah.php", "title" => "Tambah Pengguna"],
    "user/ubah"   => ["file" => __DIR__ . "/module/user/ubah.php",   "title" => "Ubah Pengguna"],
    "user/hapus"  => ["file" => __DIR__ . "/module/user/hapus.php",  "title" => "Hapus Pengguna"],

    // Praktikum 11: autentikasi, dashboard, dan halaman admin
    "auth/register"    => ["file" => __DIR__ . "/module/auth/register.php",    "title" => "Registrasi"],
    "auth/login"       => ["file" => __DIR__ . "/module/auth/login.php",       "title" => "Login"],
    "auth/logout"      => ["file" => __DIR__ . "/module/auth/logout.php",      "title" => "Logout"],
    "dashboard/index"  => ["file" => __DIR__ . "/module/dashboard/index.php",  "title" => "Dashboard"],
    "dashboard/profil" => ["file" => __DIR__ . "/module/dashboard/profil.php", "title" => "Profil"],
    "admin/kelola"     => ["file" => __DIR__ . "/module/admin/kelola.php",     "title" => "Kelola Pengguna (Admin)"],
];

// Route yang wajib login (diperiksa di sisi server, bukan sekadar menyembunyikan menu).
$protectedRoutes = [
    "dashboard/index",
    "dashboard/profil",
    "user/tambah",
    "user/ubah",
    "user/hapus",
    "admin/kelola",
];

// Route yang wajib role tertentu.
$roleRoutes = [
    "admin/kelola" => "admin",
];

$routeKey = $module . "/" . $page;

if (count($segments) <= 2 && isset($routes[$routeKey])) {
    // Otentikasi: route terlindungi hanya untuk pengguna yang sudah login
    if (in_array($routeKey, $protectedRoutes, true)) {
        Auth::requireLogin();
    }

    $pageTitle   = $routes[$routeKey]["title"];
    $contentFile = $routes[$routeKey]["file"];

    // Otorisasi: route tertentu hanya untuk role tertentu -> 403
    if (isset($roleRoutes[$routeKey]) && !Auth::hasRole($roleRoutes[$routeKey])) {
        http_response_code(403);
        $pageTitle   = "403 - Akses ditolak";
        $contentFile = __DIR__ . "/template/403.php";
    }
} else {
    http_response_code(404);
    $routeKey    = "";
    $pageTitle   = "404 - Tidak ditemukan";
    $contentFile = __DIR__ . "/template/404.php";
}

include __DIR__ . "/template/header.php";
require $contentFile;
include __DIR__ . "/template/footer.php";

ob_end_flush();

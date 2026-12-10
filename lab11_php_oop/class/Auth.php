<?php
/**
 * Class Auth - memusatkan pemeriksaan status login dan role (Praktikum 11).
 * Class ini mengasumsikan session sudah dimulai oleh index.php (session_start()).
 * Data session: $_SESSION["user"] = [id, nama, email, role]. Password/hash TIDAK disimpan di session.
 */
class Auth
{
    /** True jika pengguna sudah login. */
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    /** Data pengguna yang sedang login, atau null. */
    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    /** True jika pengguna login dan role-nya sama dengan $role. */
    public static function hasRole($role)
    {
        return self::check() && (($_SESSION["user"]["role"] ?? "") === $role);
    }

    /** Wajib login; jika belum, dialihkan ke halaman login. */
    public static function requireLogin()
    {
        if (!self::check()) {
            Helper::flash("error", "Silakan login terlebih dahulu untuk membuka halaman tersebut.");
            Helper::redirect("auth/login");
        }
    }

    /** Wajib login dan memiliki role tertentu; jika tidak, respons 403. */
    public static function requireRole($role)
    {
        self::requireLogin();
        if (!self::hasRole($role)) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}

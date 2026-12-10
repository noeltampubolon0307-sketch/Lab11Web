<?php
/**
 * Class Helper - fungsi bantu: escaping, URL, redirect, pesan flash, dan CSRF.
 * Memakai konstanta USE_REWRITE yang didefinisikan di index.php.
 */
class Helper
{
    public static function e($nilai)
    {
        return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
    }

    /** Path dasar aplikasi, contoh: /Lab10Web/lab10_php_oop */
    public static function base()
    {
        return rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");
    }

    /** URL ke sebuah route, contoh: Helper::url("user/ubah", ["id" => 3]) */
    public static function url($path = "user/index", array $params = [])
    {
        $base = self::base();
        $url  = USE_REWRITE ? $base . "/" . $path : $base . "/index.php/" . $path;
        return $params ? $url . "?" . http_build_query($params) : $url;
    }

    public static function asset($path)
    {
        return self::base() . "/assets/" . ltrim($path, "/");
    }

    public static function redirect($path, array $params = [])
    {
        header("Location: " . self::url($path, $params));
        exit;
    }

    /* ---------- Pesan flash ---------- */
    public static function flash($tipe, $pesan)
    {
        $_SESSION["flash"][] = ["tipe" => $tipe, "pesan" => $pesan];
    }

    public static function renderFlash()
    {
        if (empty($_SESSION["flash"])) {
            return "";
        }
        $html = "";
        foreach ($_SESSION["flash"] as $f) {
            $html .= '<div class="alert alert-' . self::e($f["tipe"]) . '">' . self::e($f["pesan"]) . '</div>';
        }
        unset($_SESSION["flash"]);
        return $html;
    }

    /* ---------- CSRF ---------- */
    public static function csrfToken()
    {
        if (empty($_SESSION["csrf"])) {
            $_SESSION["csrf"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf"];
    }

    public static function csrfField()
    {
        return '<input type="hidden" name="csrf_token" value="' . self::e(self::csrfToken()) . '">';
    }

    public static function csrfValid()
    {
        $token = $_POST["csrf_token"] ?? "";
        return is_string($token) && hash_equals($_SESSION["csrf"] ?? "", $token);
    }
}

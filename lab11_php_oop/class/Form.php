<?php
/**
 * Class Form - membuat form HTML secara dinamis.
 * Tipe field: text, textarea, select, radio, checkbox, password, date, email.
 *
 * Opsi tambahan pada addField($name, $label, $type, $options, $attr):
 *   $attr["required"]    => true/false  (atribut required HTML)
 *   $attr["default"]     => nilai awal (untuk checkbox berupa array)
 *   $attr["placeholder"] => teks petunjuk
 */
class Form
{
    private $fields = [];
    private $hidden = [];
    private $values = [];
    private $errors = [];
    private $action;
    private $submit;

    private const TIPE_DIIZINKAN = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email"];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $attr = [])
    {
        if (!in_array($type, self::TIPE_DIIZINKAN, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name"    => $name,
            "label"   => $label,
            "type"    => $type,
            "options" => $options,
            "attr"    => $attr,
        ];
    }

    /** Field tersembunyi, misalnya token CSRF. */
    public function addHidden($name, $value)
    {
        $this->hidden[$name] = $value;
    }

    /** Mengisi ulang form dengan data (misalnya setelah validasi gagal atau pada form ubah). */
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    /** Pesan kesalahan per field; kunci "_umum" untuk pesan di bagian atas form. */
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    private function nilai($field)
    {
        if (array_key_exists($field["name"], $this->values)) {
            return $this->values[$field["name"]];
        }
        return $field["attr"]["default"] ?? "";
    }

    public function render()
    {
        $h = '<form action="' . $this->e($this->action) . '" method="POST">';

        if (isset($this->errors["_umum"])) {
            $h .= '<div class="alert alert-error">' . $this->e($this->errors["_umum"]) . '</div>';
        }
        foreach ($this->hidden as $n => $v) {
            $h .= '<input type="hidden" name="' . $this->e($n) . '" value="' . $this->e($v) . '">';
        }

        $h .= '<table class="form-table">';
        foreach ($this->fields as $field) {
            $name     = $this->e($field["name"]);
            $id       = "f_" . $name;
            $attr     = $field["attr"];
            $required = !empty($attr["required"]);
            $reqAttr  = $required ? " required" : "";
            $ph       = isset($attr["placeholder"]) ? ' placeholder="' . $this->e($attr["placeholder"]) . '"' : "";
            $nilai    = $this->nilai($field);
            $label    = $this->e($field["label"]) . ($required ? ' <span class="wajib">*</span>' : "");

            $h .= '<tr><td class="label"><label for="' . $id . '">' . $label . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    $h .= '<textarea id="' . $id . '" name="' . $name . '" rows="4"' . $reqAttr . $ph . '>'
                        . $this->e(is_array($nilai) ? "" : $nilai) . '</textarea>';
                    break;

                case "select":
                    $h .= '<select id="' . $id . '" name="' . $name . '"' . $reqAttr . '>';
                    foreach ($field["options"] as $v => $teks) {
                        $sel = ((string) $v === (string) $nilai) ? " selected" : "";
                        $h .= '<option value="' . $this->e($v) . '"' . $sel . '>' . $this->e($teks) . '</option>';
                    }
                    $h .= '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $teks) {
                        $chk = ((string) $v === (string) $nilai) ? " checked" : "";
                        $h .= '<label><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"'
                            . $chk . $reqAttr . '> ' . $this->e($teks) . '</label> ';
                    }
                    break;

                case "checkbox":
                    // required HTML pada checkbox berarti SEMUA harus dicentang, jadi tidak dipasang;
                    // validasi "minimal satu" dilakukan di server.
                    $dipilih = is_array($nilai) ? array_map("strval", $nilai) : (($nilai === "" || $nilai === null) ? [] : [(string) $nilai]);
                    foreach ($field["options"] as $v => $teks) {
                        $chk = in_array((string) $v, $dipilih, true) ? " checked" : "";
                        $h .= '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"'
                            . $chk . '> ' . $this->e($teks) . '</label> ';
                    }
                    break;

                case "password":
                    // password tidak pernah diisi ulang demi keamanan
                    $h .= '<input type="password" id="' . $id . '" name="' . $name . '"' . $reqAttr . $ph . '>';
                    break;

                case "date":
                    $h .= '<input type="date" id="' . $id . '" name="' . $name . '" value="'
                        . $this->e(is_array($nilai) ? "" : $nilai) . '"' . $reqAttr . '>';
                    break;

                case "email":
                    $h .= '<input type="email" id="' . $id . '" name="' . $name . '" value="'
                        . $this->e(is_array($nilai) ? "" : $nilai) . '"' . $reqAttr . $ph . '>';
                    break;

                default:
                    $h .= '<input type="text" id="' . $id . '" name="' . $name . '" value="'
                        . $this->e(is_array($nilai) ? "" : $nilai) . '"' . $reqAttr . $ph . '>';
            }

            if (isset($this->errors[$field["name"]])) {
                $h .= '<div class="error">' . $this->e($this->errors[$field["name"]]) . '</div>';
            }
            $h .= '</td></tr>';
        }

        $h .= '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        $h .= '</table></form>';

        return $h;
    }

    public function displayForm()
    {
        echo $this->render();
    }
}

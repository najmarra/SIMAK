<?php

/**
 * Helper UI form & pesan validasi (Bahasa Indonesia).
 * Pemakaian: helper('form_ui');  (disarankan di-autoload)
 */

if (! function_exists('build_messages')) {
    /**
     * Membuat array pesan error validasi berbahasa Indonesia dari aturan yang sama.
     *
     * @param array<string,string|array> $rules  aturan validasi CI4 (format string "a|b[1]" atau array)
     * @param array<string,string>       $labels nama tampilan tiap field
     */
    function build_messages(array $rules, array $labels = []): array
    {
        $templates = [
            'required'           => '{label} wajib diisi.',
            'min_length'         => '{label} minimal {param} karakter.',
            'max_length'         => '{label} maksimal {param} karakter.',
            'exact_length'       => '{label} harus tepat {param} karakter.',
            'numeric'            => '{label} harus berupa angka.',
            'integer'            => '{label} harus berupa bilangan bulat.',
            'is_natural'         => '{label} tidak valid.',
            'is_natural_no_zero' => '{label} tidak valid.',
            'valid_email'        => '{label} harus berupa alamat email yang valid.',
            'is_unique'          => '{label} sudah digunakan.',
            'is_not_unique'      => '{label} tidak ditemukan.',
            'matches'            => '{label} tidak sama dengan isian sebelumnya.',
            'in_list'            => '{label} tidak valid.',
            'alpha_dash'         => '{label} hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_).',
            'valid_date'         => '{label} bukan tanggal yang valid.',
            'regex_match'        => '{label} formatnya tidak valid.',
            'greater_than'       => '{label} harus lebih besar dari {param}.',
            'greater_than_equal_to' => '{label} minimal {param}.',
            'less_than'          => '{label} harus lebih kecil dari {param}.',
            'less_than_equal_to' => '{label} maksimal {param}.',
            'decimal'            => '{label} harus berupa bilangan desimal.',
        ];

        $messages = [];

        foreach ($rules as $field => $ruleSet) {
            $label = $labels[$field] ?? ucfirst(str_replace('_', ' ', (string) $field));
            $list  = is_array($ruleSet) ? $ruleSet : explode('|', (string) $ruleSet);

            foreach ($list as $rule) {
                if (! is_string($rule)) {
                    continue;
                }
                $rule  = trim($rule);
                $name  = $rule;
                $param = '';

                if (($pos = strpos($rule, '[')) !== false) {
                    $name  = substr($rule, 0, $pos);
                    $param = rtrim(substr($rule, $pos + 1), ']');
                }

                if (isset($templates[$name])) {
                    $messages[$field][$name] = strtr($templates[$name], [
                        '{label}' => $label,
                        '{param}' => $param,
                    ]);
                }
            }
        }

        return $messages;
    }
}

if (! function_exists('ui_attrs')) {
    /** Ubah array atribut menjadi string HTML yang aman. */
    function ui_attrs(array $attrs): string
    {
        $out = '';
        foreach ($attrs as $k => $v) {
            $out .= ' ' . esc((string) $k, 'attr') . '="' . esc((string) $v, 'attr') . '"';
        }

        return $out;
    }
}

if (! function_exists('ui_field')) {
    /**
     * Render input Bootstrap 5 lengkap dengan label, hint, dan pesan error.
     *
     * @param array $errors hasil session('errors')
     * @param array $opt    type, required (bool), hint (string), attrs (array)
     */
    function ui_field(string $name, string $label, $value = '', array $errors = [], array $opt = []): string
    {
        $type    = $opt['type'] ?? 'text';
        $id      = 'f_' . $name;
        $invalid = isset($errors[$name]);
        $value   = $type === 'password' ? '' : (string) $value;

        $html  = '<div class="mb-3">';
        $html .= '<label for="' . esc($id, 'attr') . '" class="form-label">' . esc($label);
        if (! empty($opt['required'])) {
            $html .= ' <span class="text-danger">*</span>';
        }
        $html .= '</label>';
        $html .= '<input type="' . esc($type, 'attr') . '" id="' . esc($id, 'attr') . '" name="' . esc($name, 'attr') . '"'
            . ' class="form-control' . ($invalid ? ' is-invalid' : '') . '"'
            . ' value="' . esc($value, 'attr') . '"' . ui_attrs($opt['attrs'] ?? []) . '>';
        if (! empty($opt['hint'])) {
            $html .= '<div class="form-text">' . esc($opt['hint']) . '</div>';
        }
        if ($invalid) {
            $html .= '<div class="invalid-feedback">' . esc($errors[$name]) . '</div>';
        }

        return $html . '</div>';
    }
}

if (! function_exists('ui_select')) {
    /**
     * Render <select> Bootstrap 5.
     *
     * @param array<string|int,string> $options [value => teks]
     * @param array $opt required (bool), hint (string), placeholder (string), attrs (array)
     */
    function ui_select(string $name, string $label, array $options, $selected = '', array $errors = [], array $opt = []): string
    {
        $id      = 'f_' . $name;
        $invalid = isset($errors[$name]);

        $html  = '<div class="mb-3">';
        $html .= '<label for="' . esc($id, 'attr') . '" class="form-label">' . esc($label);
        if (! empty($opt['required'])) {
            $html .= ' <span class="text-danger">*</span>';
        }
        $html .= '</label>';
        $html .= '<select id="' . esc($id, 'attr') . '" name="' . esc($name, 'attr') . '"'
            . ' class="form-select' . ($invalid ? ' is-invalid' : '') . '"' . ui_attrs($opt['attrs'] ?? []) . '>';

        if (isset($opt['placeholder'])) {
            $html .= '<option value="">' . esc($opt['placeholder']) . '</option>';
        }
        foreach ($options as $val => $text) {
            $sel   = ((string) $val === (string) $selected) ? ' selected' : '';
            $html .= '<option value="' . esc((string) $val, 'attr') . '"' . $sel . '>' . esc((string) $text) . '</option>';
        }
        $html .= '</select>';

        if (! empty($opt['hint'])) {
            $html .= '<div class="form-text">' . esc($opt['hint']) . '</div>';
        }
        if ($invalid) {
            $html .= '<div class="invalid-feedback">' . esc($errors[$name]) . '</div>';
        }

        return $html . '</div>';
    }
}
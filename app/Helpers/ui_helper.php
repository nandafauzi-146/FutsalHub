<?php

if (! function_exists('icon')) {
    function icon(string $name): string
    {
        static $paths = [
            'ball'           => '<circle cx="12" cy="12" r="10"/><path d="m9 8 3-2 3 2 1 4-4 3-4-3 1-4zM12 6v-4M15 8l5-1M16 12l5 2M12 15v7M8 12l-5 2M9 8 4 6"/>',
            'check'          => '<path d="m5 12 4 4L19 6"/>',
            'close'          => '<path d="m18 6-12 12M6 6l12 12"/>',
            'grid'           => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
            'calendar'       => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
            'clock'          => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
            'logout'         => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
            'plus'           => '<path d="M12 5v14M5 12h14"/>',
            'refresh'        => '<path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.6-2L20 12M4 12l2.8 5a7 7 0 0 0 11.6-2"/>',
            'home'           => '<path d="M3 10l9-7 9 7v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
            'users'          => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>',
            'alert'          => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>',
            'cash'           => '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/>',
            'moon'           => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>',
            'menu'           => '<path d="M4 6h16M4 12h16M4 18h16"/>',
            'search'         => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
            'calendar-check' => '<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="m14 15 2 2 4-4"/>',
        ];

        return '<svg class="i" viewBox="0 0 24 24" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
    }
}

if (! function_exists('text_input')) {
    /**
     * Input teks dengan label dan pesan error (pengganti <x-input> di Blade).
     */
    function text_input(
        string $name,
        string $label,
        string $type = 'text',
        string $placeholder = '',
        ?string $autocomplete = null,
        ?string $value = null
    ): string {
        $errors     = session('errors') ?? [];
        $hasError   = isset($errors[$name]);
        $isPassword = $type === 'password';

        // Password tidak boleh diisi ulang setelah error (sama seperti Laravel)
        $val = $isPassword ? '' : old($name, $value ?? '');

        $html  = '<div class="fg">';
        $html .= '<label class="l" for="' . esc($name) . '">' . esc($label) . '</label>';
        $html .= '<div' . ($isPassword ? ' class="password-input"' : '') . '>';
        $html .= '<input id="' . esc($name) . '" name="' . esc($name) . '" type="' . esc($type) . '"'
               . ' value="' . $val . '" placeholder="' . esc($placeholder) . '"';

        if ($autocomplete) {
            $html .= ' autocomplete="' . esc($autocomplete) . '"';
        }

        if ($hasError) {
            $html .= ' class="bad" aria-invalid="true" aria-describedby="' . esc($name) . '-error"';
        }

        $html .= '>';

        if ($isPassword) {
            $html .= '<button type="button" class="password-toggle" data-toggle-password'
                   . ' aria-label="Tampilkan password" aria-pressed="false" aria-controls="' . esc($name) . '">'
                   . '<svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true">'
                   . '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>'
                   . '<svg class="eye-closed" viewBox="0 0 24 24" aria-hidden="true">'
                   . '<path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>'
                   . '<path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14.8 14.8 0 0 1-3.1 3.9M6.2 6.2C3.5 8.1 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4-.8"/></svg>'
                   . '</button>';
        }

        $html .= '</div>';

        if ($hasError) {
            $html .= '<div class="err" id="' . esc($name) . '-error">' . esc($errors[$name]) . '</div>';
        }

        return $html . '</div>';
    }
}
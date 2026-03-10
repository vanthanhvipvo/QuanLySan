<?php

if (! function_exists('setting')) {
    function setting($key, $default = null)
    {
        try {
            $value = \App\Models\Setting::where('key', $key)->value('value');

            if (is_string($value)) {
                $value = trim($value);
            }

            return ($value !== null && $value !== '') ? $value : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }
}

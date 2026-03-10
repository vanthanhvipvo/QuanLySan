<?php

if (!function_exists('setting')) {
    function setting($key, $default = null) {
        $setting = \App\Models\Setting::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }
}

if (!function_exists('storage_url')) {
    function storage_url($path) {
        return asset('storage/' . $path);
    }
}

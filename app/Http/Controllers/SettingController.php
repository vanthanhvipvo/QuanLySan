<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {

            // NẾU LÀ FILE
            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $name = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/settings', $name);

                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $name]
                );
            }
            // NẾU KHÔNG PHẢI FILE → CHỈ UPDATE KHI CÓ GIÁ TRỊ
            elseif ($value !== null && $value !== '') {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
        }

        return back()->with('success', 'Cập nhật thành công');
    }
}

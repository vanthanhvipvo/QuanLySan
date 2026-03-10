<?php

namespace App\Http\Controllers;

use App\Models\San;
use App\Models\LoaiSan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SanController extends Controller
{
    public function index()
    {
        $sans = San::with('loaiSan')->paginate(10);
        $loaiSans = LoaiSan::all();
        return view('admin.san.index', compact('sans', 'loaiSans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ten_san' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'idloaisan' => 'required|exists:loai_san,idloaisan',
            'hinh_anh_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'hinh_anh_link' => 'nullable|url',
            'trang_thai' => 'required|in:con_trong,bao_tri',
        ]);

        $data = $request->only(['ten_san', 'mo_ta', 'idloaisan', 'trang_thai']);

        // Ưu tiên FILE
        if ($request->hasFile('hinh_anh_file')) {
            $path = $request->file('hinh_anh_file')->store('san_images', 'public');
            $data['hinh_anh'] = $path;
        }
        // Nếu không có file thì lấy LINK
        elseif ($request->filled('hinh_anh_link')) {
            $data['hinh_anh'] = $request->hinh_anh_link;
        }

        San::create($data);

        return redirect()->route('admin.san.index')
            ->with('success', 'Sân đã được thêm thành công!');
    }

    public function update(Request $request, $id)
    {
        $san = San::findOrFail($id);

        $request->validate([
            'ten_san' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'idloaisan' => 'required|exists:loai_san,idloaisan',
            'hinh_anh_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'hinh_anh_link' => 'nullable|url',
            'trang_thai' => 'required|in:con_trong,bao_tri',
        ]);

        $data = $request->only(['ten_san', 'mo_ta', 'idloaisan', 'trang_thai']);

        // Upload file mới
        if ($request->hasFile('hinh_anh_file')) {
            // Xóa ảnh cũ nếu là file local
            if ($san->hinh_anh && !str_starts_with($san->hinh_anh, 'http')) {
                Storage::disk('public')->delete($san->hinh_anh);
            }

            $path = $request->file('hinh_anh_file')->store('san_images', 'public');
            $data['hinh_anh'] = $path;
        }
        // Hoặc cập nhật bằng link
        elseif ($request->filled('hinh_anh_link')) {
            // Xóa ảnh cũ nếu là file local
            if ($san->hinh_anh && !str_starts_with($san->hinh_anh, 'http')) {
                Storage::disk('public')->delete($san->hinh_anh);
            }

            $data['hinh_anh'] = $request->hinh_anh_link;
        }

        $san->update($data);

        return redirect()->route('admin.san.index')
            ->with('success', 'Sân đã được cập nhật thành công!');
    }

    public function destroy(San $san)
    {
        if ($san->hinh_anh && !str_starts_with($san->hinh_anh, 'http')) {
            Storage::disk('public')->delete($san->hinh_anh);
        }

        $san->delete();

        return redirect()->route('admin.san.index')
            ->with('success', 'Sân đã được xóa thành công!');
    }
}

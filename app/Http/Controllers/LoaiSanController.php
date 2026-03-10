<?php

namespace App\Http\Controllers;

use App\Models\LoaiSan;
use Illuminate\Http\Request; 

class LoaiSanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $loaiSans = LoaiSan::paginate(10);
        return view('admin.loaisan.index', compact('loaiSans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ten_san' => 'required|string|max:255|unique:loai_san,ten_san',
            'gia' => 'required|numeric|min:0',
        ]);

        LoaiSan::create($request->only(['ten_san', 'gia']));

        return redirect()->route('admin.loaisan.index')
            ->with('success', 'Loại sân đã được thêm thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $loaiSan = LoaiSan::findOrFail($id);

        $request->validate([
            'ten_san' => 'required|string|max:255|unique:loai_san,ten_san,' . $loaiSan->idloaisan . ',idloaisan',
            'gia' => 'required|numeric|min:0',
        ]);

        $loaiSan->update($request->only(['ten_san', 'gia']));

        return redirect()->route('admin.loaisan.index')
            ->with('success', 'Loại sân đã được cập nhật thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $loaiSan = LoaiSan::findOrFail($id);
        $loaiSan->delete();

        return redirect()->route('admin.loaisan.index')
            ->with('success', 'Loại sân đã được xóa thành công!');
    }
}

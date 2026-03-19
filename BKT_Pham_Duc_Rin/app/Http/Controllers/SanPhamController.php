<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham;
use App\Models\DanhMuc;

class SanPhamController extends Controller
{
    public function index()
    {
        $sanphams = SanPham::with('danhMuc')->get();
        return view('sanpham.index', compact('sanphams'));
    }

    public function create()
    {
        $danhmucs = DanhMuc::all(); 
        return view('sanpham.create', compact('danhmucs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ten' => 'required',
            'gia' => 'required|numeric',
            'danh_muc_id' => 'required'
        ]);

        SanPham::create([
            'ten' => $request->ten,
            'gia' => $request->gia,
            'danh_muc_id' => $request->danh_muc_id,
        ]);

        return redirect()->route('sanpham.index')
            ->with('success', 'Thêm sản phẩm thành công');
    }

    public function edit(string $id)
    {
        $sanpham = SanPham::findOrFail($id);
        $danhmucs = DanhMuc::all();

        return view('sanpham.edit', compact('sanpham', 'danhmucs'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'ten' => 'required',
            'gia' => 'required|numeric',
            'danh_muc_id' => 'required'
        ]);

        $sanpham = SanPham::findOrFail($id);

        $sanpham->update([
            'ten' => $request->ten,
            'gia' => $request->gia,
            'danh_muc_id' => $request->danh_muc_id,
        ]);

        return redirect()->route('sanpham.index')
            ->with('success', 'Cập nhật thành công');
    }

    public function destroy(string $id)
    {
        SanPham::findOrFail($id)->delete();

        return redirect()->route('sanpham.index')
            ->with('success', 'Xóa thành công');
    }
}
@extends('layouts.master')

@section('content')

<a href="{{ route('sanpham.create') }}">
    <button>Thêm sản phẩm</button>
</a>

<table border="1" width="100%">
<tr>
    <th>ID</th>
    <th>Tên</th>
    <th>Giá</th>
    <th>Danh mục</th>
    <th>Chức năng</th>
</tr>

@foreach($sanphams as $sp)
<tr>
    <td>{{ $sp->id }}</td>
    <td>{{ $sp->ten_san_pham }}</td>
    <td>{{ $sp->gia }}</td>
    <td>{{ $sp->danhMuc->ten_danh_muc }}</td>

    <td>
        <a href="{{ route('sanpham.edit', $sp->id) }}">
            <button>Sửa</button>
        </a>


        <form action="{{ route('sanpham.destroy',$sp->id) }}"
              method="POST"
              style="display:inline">

            @csrf
            @method('DELETE')

            <button>Xóa</button>
        </form>
    </td>
</tr>
@endforeach

</table>

@endsection
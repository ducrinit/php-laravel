<form action="{{ route('sanpham.update', $sanpham->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Tên</label>
    <input type="text" name="ten" value="{{ old('ten', $sanpham->ten) }}">

    <label>Giá</label>
    <input type="number" name="gia" value="{{ old('gia', $sanpham->gia) }}">

    <label>Danh mục</label>
    <select name="danh_muc_id">
        @foreach($danhmucs as $dm)
            <option value="{{ $dm->id }}" {{ $dm->id == $sanpham->danh_muc_id ? 'selected' : '' }}>
                {{ $dm->ten }}
            </option>
        @endforeach
    </select>

    <button type="submit">Cập nhật</button>
</form>
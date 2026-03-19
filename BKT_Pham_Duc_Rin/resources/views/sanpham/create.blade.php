<form action="{{ route('sanpham.store') }}" method="POST">
    @csrf

    <label>Tên:</label>
    <input type="text" name="ten"><br><br>

    <label>Giá:</label>
    <input type="number" name="gia"><br><br>

    <label>Danh mục ID:</label>
    <input type="number" name="danh_muc_id"><br><br>

    <button type="submit">Lưu</button>
</form>
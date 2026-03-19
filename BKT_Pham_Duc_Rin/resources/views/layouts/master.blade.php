<!DOCTYPE html>
<html>
<head>
    <title>Quản lý sản phẩm</title>

    <style>
        body{
            margin:0;
            font-family: Arial;
        }

        .header{
            background:#2c3e50;
            color:white;
            padding:15px;
            text-align:center;
        }

        .menu{
            background:#34495e;
            padding:10px;
            color:white;
        }

        .container{
            display:flex;
            min-height:400px;
        }

        .left{
            width:25%;
            background:#ecf0f1;
            padding:15px;
        }

        .content{
            width:75%;
            padding:15px;
        }

        .footer{
            background:#2c3e50;
            color:white;
            text-align:center;
            padding:10px;
        }

        a{
            color:white;
            margin-right:15px;
            text-decoration:none;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <h2>HỆ THỐNG QUẢN LÝ SẢN PHẨM</h2>
    </div>

    {{-- MENU --}}
    <div class="menu">
        <a href="/">Trang chủ</a>
        <a href="/sanpham">Sản phẩm</a>
    </div>

    {{-- LEFT + CONTENT --}}
    <div class="container">

        <div class="left">
            <h4>Danh mục</h4>
            <ul>
                <li>Điện thoại</li>
                <li>Laptop</li>
            </ul>
        </div>

        <div class="content">
            @yield('content')
        </div>

    </div>

    {{-- FOOTER --}}
    <div class="footer">    
    </div>

</body>
</html>
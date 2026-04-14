<!DOCTYPE html>
<html>
<head>
    <title>Admin - Fina Gift 💖</title>
    <style>
        body{
            margin:0;
            font-family:Poppins;
            background:#ffe4ec;
        }

        .sidebar{
            width:220px;
            height:100vh;
            background:#ff69b4;
            position:fixed;
            padding:20px;
            color:white;
        }

        .sidebar h2{
            text-align:center;
        }

        .sidebar a{
            display:block;
            margin:15px 0;
            text-decoration:none;
            color:white;
            font-weight:bold;
        }

        .sidebar a:hover{
            background:white;
            color:#ff69b4;
            padding:5px;
            border-radius:5px;
        }

        .content{
            margin-left:240px;
            padding:20px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>🎀 Admin</h2>

    <a href="/admin">Dashboard</a>
    <a href="/admin/create">Tambah Hampers</a>
    <a href="/admin/orders">Data Pesanan</a>
    <a href="/admin/export-pdf">Export PDF</a>
    <a href="/admin/export-excel">Export Excel</a>
    <a href="/logout">Logout</a>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>
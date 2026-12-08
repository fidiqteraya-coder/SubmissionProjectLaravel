
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
</head>
<body>

    <h1>Praktikum Laravel - JOIN</h1>

    <hr>

    <nav>
        <a href="/inner">Inner Join</a> |
        <a href="/left">Left Join</a> |
        <a href="/relasi">Relasi</a> |
        <a href="/aktif">Anggota Aktif</a> |
        <a href="/jumlah">Jumlah Peminjaman</a>
    </nav>

    <hr>

    @yield('content')

</body>
</html>

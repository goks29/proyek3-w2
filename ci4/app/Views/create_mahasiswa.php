<!DOCTYPE html>
<html>
<head>
    <title>Detail Mahasiswa</title>
</head>
<body> 
    <h2>Tambah Mahasiswa</h2>
    <form method="post" action="/Mahasiswa/store">
        NIM: <input type="text" name="nim"><br>
        Nama: <input type="text" name="nama"><br>
        Umur: <input type="number" name="umur"><br>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>
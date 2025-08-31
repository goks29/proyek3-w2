<!DOCTYPE html>
<html>
<head>
    <title>Detail Mahasiswa</title>
</head>
<body> 
    <h2>Edit Mahasiswa</h2>
    <form method="post" action="/Mahasiswa/update/<?= $mahasiswa['nim'] ?>">
        NIM: <input type="text" value="<?= $mahasiswa['nim'] ?>" disabled><br>
        Nama: <input type="text" name="nama" value="<?= $mahasiswa['nama'] ?>"><br>
        Umur: <input type="number" name="umur" value="<?= $mahasiswa['umur'] ?>"><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Form Biodata</title>
</head>
<body>

    <h1>Form Biodata Mahasiswa</h1>

    <form action="/simpan" method="POST">
        @csrf

        <label>Nama:</label><br>
        <input type="text" name="nama" required>

        <br><br>

        <label>NIM:</label><br>
        <input type="text" name="nim" required>

        <br><br>

        <button type="submit">Simpan</button>
    </form>

</body>
</html>
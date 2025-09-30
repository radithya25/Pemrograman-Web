<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Biodata</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f3f6f9;
        padding: 30px;
    }

    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }

    /*  FORM STYLE  */
    .form-box {
        background: #ffffffcc;
        width: 500px;
        margin: 0 auto 40px;
        padding: 20px 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    label { display: block; margin-top: 12px; font-weight: bold; }

    input[type=text],
    select {
        width: 95%;
        padding: 8px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    .inline { margin-right: 10px; }

    .btn {
        margin-top: 15px;
        padding: 8px 18px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
    }
    .btn-submit { background: #4caf50; color: #fff; }
    .btn-reset  { background: #f44336; color: #fff; }
    .btn:hover  { opacity: 0.9; }

    /* TABLE STYLE */
    table {
        border-collapse: collapse;
        margin: 0 auto 40px;
        width: 90%;
        max-width: 800px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px 12px;
        text-align: left;
    }
    th { background: #4caf50; color: #fff; }

    /* Pencarian */
    .search-box {
        background: #ffffffcc;
        width: 400px;
        margin: 0 auto;
        padding: 20px 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        text-align: center;
    }

    .search-box input[type=text] {
        width: 70%;
        padding: 6px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .search-box input[type=submit] {
        padding: 6px 14px;
        margin-left: 6px;
        border: none;
        background: #2196f3;
        color: #fff;
        border-radius: 4px;
        cursor: pointer;
    }
    .search-box input[type=submit]:hover {
        background: #1976d2;
    }
</style>
</head>
<body>

<h1>Masukkan Biodata</h1>

<div class="form-box">
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
    <label>Nama</label>
    <input type="text" name="nama">

    <label>NIM</label>
    <input type="text" name="nim">

    <label>Alamat</label>
    <input type="text" name="alamat">

    <label>Jenis Kelamin</label>
    <span class="inline"><input type="radio" name="jk" value="Laki-laki"> Laki-laki</span>
    <span class="inline"><input type="radio" name="jk" value="Perempuan"> Perempuan</span>

    <label>Jurusan</label>
    <select name="jurusan">
        <option value="Informatika">Informatika</option>
        <option value="Teknik Elektro">Teknik Elektro</option>
        <option value="Teknik Metalurgi">Teknik Metalurgi</option>
        <option value="Lain-lain">Lain-lain</option>
    </select>

    <label>Hobi</label>
    <span class="inline"><input type="checkbox" name="hobi[]" value="Membaca"> Membaca</span>
    <span class="inline"><input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga</span>
    <span class="inline"><input type="checkbox" name="hobi[]" value="Traveling"> Traveling</span>
    <span class="inline"><input type="checkbox" name="hobi[]" value="Memasak"> Memasak</span>
    <span class="inline"><input type="checkbox" name="hobi[]" value="Bermain Game"> Bermain Game</span>

    <div>
        <button class="btn btn-submit" type="submit">Kirim</button>
        <button class="btn btn-reset"  type="reset">Batal</button>
    </div>
</form>
</div>

<?php
// ---- PROSES POST ----
if (!empty($_POST['nama'])) {
    $nama      = $_POST['nama'];
    $NIM       = $_POST['nim'];
    $alamat    = $_POST['alamat'];
    $jk        = $_POST['jk'];
    $jurusan   = $_POST['jurusan'];

    echo "<h2 style='text-align:center;'>Hasil Inputan Anda</h2>";
    echo "<table>
            <tr>
                <th>Nama</th>
                <th>NIM</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>Jurusan</th>
                <th>Hobi</th>
            </tr>
            <tr>
                <td>".htmlspecialchars($nama)."</td>
                <td>".htmlspecialchars($NIM)."</td>
                <td>".htmlspecialchars($alamat)."</td>
                <td>".htmlspecialchars($jk)."</td>
                <td>".htmlspecialchars($jurusan)."</td>
                <td>";
    if (isset($_POST['hobi']) && is_array($_POST['hobi'])) {
        echo htmlspecialchars(implode(', ', $_POST['hobi']));
    } else {
        echo "Tidak ada hobi yang dipilih";
    }
    echo    "</td>
            </tr>
          </table>";
}
?>

<hr>

<h1>Pencarian Data (GET)</h1>
<div class="search-box">
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
    <input type="text" name="q"
           value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
           placeholder="Masukkan kata kunci">
    <input type="submit" value="Cari">
</form>
</div>

<?php
// ---- PROSES GET ----
if (isset($_GET['q']) && trim($_GET['q']) !== '') {
    $kataKunci = htmlspecialchars($_GET['q']);
    echo "<p style='text-align:center; margin-top:15px;'>
            <strong>Anda mencari data dengan kata kunci: $kataKunci</strong>
          </p>";
}
?>

</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op = $_POST['operasi'];

    if ($op == "tambah") $hasil = $angka1 + $angka2;
    elseif ($op == "kurang") $hasil = $angka1 - $angka2;
    elseif ($op == "kali") $hasil = $angka1 * $angka2;
    elseif ($op == "bagi") {
        if ($angka2 != 0) $hasil = $angka1 / $angka2;
        else $hasil = "Error: Tidak bisa dibagi 0";
    } else {
        $hasil = "Operasi tidak valid";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Abu-Abu</title>
<style>
    body {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #757575, #bdbdbd);
        height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .calculator {
        background: #f5f5f5;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        width: 320px;
        text-align: center;
    }
    h2 {
        color: #424242;
        margin-bottom: 20px;
    }
    input, select, button {
        width: 90%;
        padding: 12px;
        margin: 8px 0;
        border: 1px solid #9e9e9e;
        border-radius: 10px;
        font-size: 16px;
    }
    input:focus, select:focus {
        border: 1px solid #616161;
        outline: none;
        box-shadow: 0 0 6px #9e9e9e;
    }
    button {
        background: linear-gradient(135deg, #616161, #9e9e9e);
        color: white;
        border: none;
        cursor: pointer;
        font-weight: bold;
        transition: transform 0.2s;
    }
    button:hover {
        transform: scale(1.05);
        background: linear-gradient(135deg, #424242, #757575);
    }
    .hasil {
        margin-top: 15px;
        padding: 12px;
        background: #eeeeee;
        border-radius: 10px;
        font-size: 18px;
        font-weight: bold;
        color: #212121;
        box-shadow: inset 0 0 6px rgba(0,0,0,0.15);
    }
</style>
</head>
<body>
    <div class="calculator">
        <h2>Kalkulator Abu-Abu ⚙️</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Angka pertama" required>
            <input type="number" name="angka2" placeholder="Angka kedua" required>
            <select name="operasi">
                <option value="tambah">Tambah (+)</option>
                <option value="kurang">Kurang (-)</option>
                <option value="kali">Kali (×)</option>
                <option value="bagi">Bagi (÷)</option>
            </select>
            <button type="submit">Hitung</button>
        </form>
        <?php if(isset($hasil)) echo "<div class='hasil'>Hasil: $hasil</div>"; ?>
    </div>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op = $_POST['operasi'];

    switch ($op) {
        case "tambah":
            $hasil = $angka1 + $angka2;
            break;
        case "kurang":
            $hasil = $angka1 - $angka2;
            break;
        case "kali":
            $hasil = $angka1 * $angka2;
            break;
        case "bagi":
            $hasil = $angka2 != 0 ? $angka1 / $angka2 : "Error: Tidak bisa dibagi 0";
            break;
        default:
            $hasil = "Operasi tidak valid";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Pink Ungu</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #f48fb1, #ce93d8, #ba68c8);
        height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .calculator {
        background: #fff;
        padding: 28px;
        border-radius: 18px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        width: 330px;
        text-align: center;
    }
    h2 {
        color: #ad1457;
        margin-bottom: 20px;
        font-weight: 600;
    }
    input, select, button {
        width: 90%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 10px;
        font-size: 16px;
    }
    input:focus, select:focus {
        border: 1px solid #ba68c8;
        outline: none;
        box-shadow: 0 0 6px #f48fb1;
    }
    button {
        background: linear-gradient(135deg, #ec407a, #ab47bc);
        color: white;
        border: none;
        cursor: pointer;
        font-weight: bold;
        transition: transform 0.2s, background 0.3s;
    }
    button:hover {
        transform: scale(1.05);
        background: linear-gradient(135deg, #d81b60, #8e24aa);
    }
    .hasil {
        margin-top: 18px;
        padding: 14px;
        background: #f3e5f5;
        border-radius: 12px;
        font-size: 18px;
        font-weight: bold;
        color: #4a148c;
        box-shadow: inset 0 0 6px rgba(186,104,200,0.25);
    }
</style>
</head>
<body>
    <div class="calculator">
        <h2>Kalkulator Soft Pink 💖 + Ungu 💜</h2>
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

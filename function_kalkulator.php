<?php
function tambah($a, $b) { return $a + $b; }
function kurang($a, $b) { return $a - $b; }
function kali($a, $b)   { return $a * $b; }
function bagi($a, $b)   { return $b != 0 ? $a / $b : "Error: Tidak bisa dibagi 0"; }

$hasil = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = (float) $_POST['angka1'];
    $angka2 = (float) $_POST['angka2'];
    $op = $_POST['operasi'];

    if ($op == "tambah") $hasil = tambah($angka1, $angka2);
    elseif ($op == "kurang") $hasil = kurang($angka1, $angka2);
    elseif ($op == "kali") $hasil = kali($angka1, $angka2);
    elseif ($op == "bagi") $hasil = bagi($angka1, $angka2);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Biru</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #2196f3, #6ec6ff);
        height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .calculator {
        background: #fff;
        padding: 30px;
        border-radius: 18px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        text-align: center;
        width: 350px;
    }
    h2 {
        color: #1976d2;
        margin-bottom: 20px;
        font-weight: 600;
    }
    input, select, button {
        width: 90%;
        padding: 12px;
        margin: 10px 0;
        border-radius: 10px;
        border: 1px solid #ccc;
        font-size: 16px;
        transition: all 0.3s ease;
    }
    input:focus, select:focus {
        border: 1px solid #1976d2;
        box-shadow: 0 0 6px #64b5f6;
        outline: none;
    }
    button {
        background: linear-gradient(135deg, #1976d2, #42a5f5);
        color: #fff;
        font-weight: bold;
        border: none;
        cursor: pointer;
        transition: transform 0.2s, background 0.3s;
    }
    button:hover {
        transform: scale(1.05);
        background: linear-gradient(135deg, #1565c0, #1e88e5);
    }
    .hasil {
        margin-top: 20px;
        padding: 14px;
        font-size: 18px;
        font-weight: bold;
        color: #333;
        background: #e3f2fd;
        border-radius: 10px;
        box-shadow: inset 0 0 6px rgba(25,118,210,0.2);
    }
</style>
</head>
<body>
    <div class="calculator">
        <h2>Kalkulator Biru 💙</h2>
        <form method="post">
            <input type="number" name="angka1" step="any" placeholder="Masukkan angka pertama" required>
            <input type="number" name="angka2" step="any" placeholder="Masukkan angka kedua" required>
            <select name="operasi">
                <option value="tambah">Tambah (+)</option>
                <option value="kurang">Kurang (-)</option>
                <option value="kali">Kali (×)</option>
                <option value="bagi">Bagi (÷)</option>
            </select>
            <button type="submit">Hitung</button>
        </form>
        <?php if($hasil !== null): ?>
            <div class="hasil">Hasil: <?= $hasil ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
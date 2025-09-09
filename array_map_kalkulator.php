<?php
$operasi = [
    'tambah' => fn($a, $b) => $a + $b,
    'kurang' => fn($a, $b) => $a - $b,
    'kali'   => fn($a, $b) => $a * $b,
    'bagi'   => fn($a, $b) => $b != 0 ? $a / $b : "Error: Tidak bisa dibagi 0",
];

$hasil = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = (float) $_POST['angka1'];
    $angka2 = (float) $_POST['angka2'];
    $op = $_POST['operasi'];

    if (isset($operasi[$op])) {
        $hasil = $operasi[$op]($angka1, $angka2);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Ungu</title>
<style>
    * {
        box-sizing: border-box;
    }
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #6a11cb, #a944ff);
        margin: 0;
        padding: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .calculator {
        background: #fff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        text-align: center;
        width: 350px;
        animation: fadeIn 0.7s ease;
    }
    h2 {
        color: #6a11cb;
        margin-bottom: 20px;
        font-weight: 600;
    }
    input, select, button {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border-radius: 10px;
        border: 1px solid #ccc;
        font-size: 16px;
        transition: all 0.3s ease;
    }
    input:focus, select:focus {
        border: 1px solid #6a11cb;
        box-shadow: 0 0 8px #a944ff;
        outline: none;
    }
    button {
        background: linear-gradient(135deg, #6a11cb, #a944ff);
        color: #fff;
        font-weight: bold;
        cursor: pointer;
        border: none;
        letter-spacing: 1px;
        transition: transform 0.2s;
    }
    button:hover {
        transform: scale(1.05);
        background: linear-gradient(135deg, #5b0fa0, #8b2be2);
    }
    .hasil {
        margin-top: 20px;
        font-size: 20px;
        font-weight: bold;
        color: #333;
        background: #f3e8ff;
        padding: 15px;
        border-radius: 12px;
        box-shadow: inset 0 0 8px rgba(106,17,203,0.2);
    }
    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(-20px);}
        to {opacity: 1; transform: translateY(0);}
    }
    /* Responsif */
    @media (max-width: 480px) {
        .calculator {
            width: 90%;
            padding: 20px;
        }
    }
</style>
</head>
<body>
    <div class="calculator">
        <h2>Kalkulator Ungu 💜</h2>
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
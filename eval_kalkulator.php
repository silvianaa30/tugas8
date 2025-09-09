<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ekspresi = $_POST['ekspresi'];

    if (preg_match('/^[0-9+\-*\/(). ]+$/', $ekspresi)) {
        try {
            $hasil = @eval("return $ekspresi;");
        } catch (Throwable $e) {
            $hasil = "Error";
        }
    } else {
        $hasil = "Error";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Pink</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #ffb6c1, #ff69b4);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .kalkulator {
        background: #fff0f5;
        padding: 20px;
        border-radius: 20px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        width: 320px;
    }
    .layar {
        background: white;
        border-radius: 10px;
        padding: 15px;
        text-align: right;
        font-size: 24px;
        margin-bottom: 15px;
        border: 2px solid #ff99cc;
        min-height: 40px;
    }
    .grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }
    button {
        padding: 18px;
        font-size: 18px;
        border: none;
        border-radius: 10px;
        background: #ff4da6;
        color: white;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background: #e60073;
    }
    .operator {
        background: #ff80bf;
    }
    .clear {
        background: #ff1a8c;
    }
    .equal {
        background: #cc0066;
        grid-column: span 2;
    }
</style>
</head>
<body>
<div class="kalkulator">
    <form method="post" id="calcForm">
        <div class="layar" id="layar"><?= $_POST['ekspresi'] ?? '' ?><?= isset($hasil) ? " = $hasil" : '' ?></div>
        <input type="hidden" name="ekspresi" id="ekspresi" value="<?= $_POST['ekspresi'] ?? '' ?>">
        <div class="grid">
            <button type="button" onclick="tambah('7')">7</button>
            <button type="button" onclick="tambah('8')">8</button>
            <button type="button" onclick="tambah('9')">9</button>
            <button type="button" class="operator" onclick="tambah('/')">÷</button>

            <button type="button" onclick="tambah('4')">4</button>
            <button type="button" onclick="tambah('5')">5</button>
            <button type="button" onclick="tambah('6')">6</button>
            <button type="button" class="operator" onclick="tambah('*')">×</button>

            <button type="button" onclick="tambah('1')">1</button>
            <button type="button" onclick="tambah('2')">2</button>
            <button type="button" onclick="tambah('3')">3</button>
            <button type="button" class="operator" onclick="tambah('-')">−</button>

            <button type="button" onclick="tambah('0')">0</button>
            <button type="button" onclick="tambah('.')">.</button>
            <button type="button" class="clear" onclick="clearLayar()">C</button>
            <button type="button" class="operator" onclick="tambah('+')">+</button>

            <button type="submit" class="equal">=</button>
        </div>
    </form>
</div>

<script>
function tambah(val) {
    let ekspresi = document.getElementById('ekspresi');
    ekspresi.value += val;
    document.getElementById('layar').innerText = ekspresi.value;
}
function clearLayar() {
    document.getElementById('ekspresi').value = '';
    document.getElementById('layar').innerText = '';
}
</script>
</body>
</html>
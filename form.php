<?php
$hasil = "";
$rumus = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['bangun'])) {
    $bangun = $_POST['bangun'];

    switch ($bangun) {
        case "lingkaran":
            if (isset($_POST['jari'])) {
                $r = floatval($_POST['jari']);
                $hasil = 2 * 3.14 * $r;
                $rumus = "Keliling = 2 × π × r = 2 × 3.14 × $r = $hasil";
            }
            break;

        case "persegi":
            if (isset($_POST['sisi'])) {
                $s = floatval($_POST['sisi']);
                $hasil = $s * $s;
                $rumus = "Luas = sisi × sisi = $s × $s = $hasil";
            }
            break;

        case "tabung":
            if (isset($_POST['jari']) && isset($_POST['tinggi'])) {
                $r = floatval($_POST['jari']);
                $t = floatval($_POST['tinggi']);
                $hasil = 3.14 * $r * $r * $t;
                $rumus = "Volume = π × r² × t = 3.14 × ($r × $r) × $t = $hasil";
            }
            break;

        case "persegipanjang":
            if (isset($_POST['panjang']) && isset($_POST['lebar'])) {
                $p = floatval($_POST['panjang']);
                $l = floatval($_POST['lebar']);
                $hasil = $p * $l;
                $rumus = "Luas = panjang × lebar = $p × $l = $hasil";
            }
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Bangun Datar</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        select, input[type="text"], button {
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        input[type="text"] {
            -moz-appearance: textfield;
        }

        button {
            background: #667eea;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            border: none;
        }

        button:hover {
            background: #764ba2;
        }

        .result {
            margin-top: 20px;
            padding: 15px;
            background: #f7f7f7;
            border-radius: 10px;
            box-shadow: inset 0 0 5px rgba(0,0,0,0.1);
            text-align: left;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Kalkulator Bangun Datar & Ruang</h2>
    <form method="post" action="">
        <label>Pilih Bangun:</label>
        <select name="bangun" onchange="this.form.submit()">
            <option value="">-- Pilih --</option>
            <option value="lingkaran" <?= (isset($_POST['bangun']) && $_POST['bangun']=="lingkaran")?"selected":"" ?>>Keliling Lingkaran</option>
            <option value="persegi" <?= (isset($_POST['bangun']) && $_POST['bangun']=="persegi")?"selected":"" ?>>Luas Persegi</option>
            <option value="tabung" <?= (isset($_POST['bangun']) && $_POST['bangun']=="tabung")?"selected":"" ?>>Volume Tabung</option>
            <option value="persegipanjang" <?= (isset($_POST['bangun']) && $_POST['bangun']=="persegipanjang")?"selected":"" ?>>Luas Persegi Panjang</option>
        </select><br><br>

        <?php if(isset($_POST['bangun'])): ?>
            <div class="inputs">
                <?php if($_POST['bangun']=="lingkaran"): ?>
                    <input type="text" name="jari" placeholder="Masukkan jari-jari" required>
                <?php elseif($_POST['bangun']=="persegi"): ?>
                    <input type="text" name="sisi" placeholder="Masukkan sisi" required>
                <?php elseif($_POST['bangun']=="tabung"): ?>
                    <input type="text" name="jari" placeholder="Masukkan jari-jari" required>
                    <input type="text" name="tinggi" placeholder="Masukkan tinggi" required>
                <?php elseif($_POST['bangun']=="persegipanjang"): ?>
                    <input type="text" name="panjang" placeholder="Masukkan panjang" required>
                    <input type="text" name="lebar" placeholder="Masukkan lebar" required>
                <?php endif; ?>
            </div>
            <button type="submit">Hitung</button>
        <?php endif; ?>
    </form>

    <?php if($hasil!=""): ?>
        <div class="result">
            <h3>Hasil Perhitungan:</h3>
            <p><?= $rumus; ?></p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
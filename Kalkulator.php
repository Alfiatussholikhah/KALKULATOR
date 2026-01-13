<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Sederhana</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #8b9bb3ff;
            margin: 0;
        }

        .calculator {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 300px;
        }

        .calculator h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input[type="number"] {
            width: 90%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }

        .buttons button {
            width: 23%;
            padding: 15px;
            border: none;
            border-radius: 5px;
            font-size: 1.2em;
            cursor: pointer;
            background-color: #d3b5d2ff;
            color: white;
            transition: background-color 0.3s;
        }
        
        .buttons button:hover {
            background-color: #9a2887ff;
        }

        .result {
            margin-top: 20px;
            font-size: 1.2em;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <h2>Kalkulator Sederhana</h2>
        <form method="post" action="">
            <input type="number" name="angka1" placeholder="Masukkan Angka Pertama" required value="<?php echo isset($_POST['angka1']) ? $_POST['angka1'] : ''; ?>">
            <input type="number" name="angka2" placeholder="Masukkan Angka Kedua" required value="<?php echo isset($_POST['angka2']) ? $_POST['angka2'] : ''; ?>">
            <div class="buttons">
                <button type="submit" name="operasi" value="tambah">+</button>
                <button type="submit" name="operasi" value="kurang">-</button>
                <button type="submit" name="operasi" value="kali">x</button>
                <button type="submit" name="operasi" value="bagi">/</button>
            </div>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['operasi'])) {
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $operasi = $_POST['operasi'];
            $hasil = 0;

            switch ($operasi) {
                case 'tambah':
                    $hasil = $angka1 + $angka2;
                    break;
                case 'kurang':
                    $hasil = $angka1 - $angka2;
                    break;
                case 'kali':
                    $hasil = $angka1 * $angka2;
                    break;
                case 'bagi':
                    if ($angka2 != 0) {
                        $hasil = $angka1 / $angka2;
                    } else {
                        $hasil = "Tidak bisa membagi dengan nol!";
                    }
                    break;
                default:
                    $hasil = "Operasi tidak valid!";
            }
            
            echo "<p class='result'>Hasil: " . $hasil . "</p>";
        }
        ?>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }
        .kalkulator {
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0,1);
        }
        input, select, button {
            margin: 10px;
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }
        .hasil {
            background: #f4f4f4;
            padding: 10px;
            border-left: 5px solid #2ecc71;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="kakulator">
        <h2>Kalkulator PHP</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="masukan angka pertama" required step="any">
            <input type="number" name="angka2" placeholder="masukan angka kedua" required step="any">

            <select name="operasi">
                <option value="tambah">+</option>
                <option value="kurang">-</option>
                <option value="kali">*</option>
                <option value="bagi">/</option>
            </select>
        
            <button type="submit" name="hitung">hitung</button>
         </form>

         <?php
            if (isset($_POST['hitung'])) {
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
                            $angka1 / $angka2;
                        } else {
                            $hasil = "kesalahan : tidak bisa membagi dengan nol!";
                        }
                        break;
                }

                echo "<div class='hasil;'>Hasil : $hasil</div>";
            }


         ?>
    </div>
</body>
</html>
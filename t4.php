<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hitung BMI</title>
</head>
<body>
    <h2>Hitung BMI (Body Mass Index)</h2>

    <form method="post" action="">
        Berat badan (kg): <input type="number" name="berat" step="0.1" required><br><br>
        Tinggi badan (cm): <input type="number" name="tinggi" step="0.1" required><br><br>
        <input type="submit" name="hitung" value="Hitung BMI">
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $berat = $_POST['berat'];
        $tinggi = $_POST['tinggi'] / 100; // ubah cm ke meter

        $bmi = $berat / ($tinggi * $tinggi);

        echo "<h3>Hasil Perhitungan:</h3>";
        echo "BMI Anda: " . number_format($bmi, 2) . "<br>";

        if ($bmi < 18.5) {
            echo "Kategori: Kurus";
        } elseif ($bmi < 25) {
            echo "Kategori: Normal";
        } elseif ($bmi < 30) {
            echo "Kategori: Gemuk";
        } else {
            echo "Kategori: Obesitas";
        }
    }
    ?>
</body>
</html>

<h3>Volume Tabung</h3>
<form method="POST">
    <input type="text" name="jari" placeholder="Jari-jari"><br>
    <input type="text" name="tinggi" placeholder="Tinggi"><br>
    <button>Hitung</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jari = $_POST['jari'];
    $tinggi = $_POST['tinggi'];

    // rumus volume tabung = π × r² × t
    $hasil = 3.14 * $jari * $jari * $tinggi;

    echo "Volume tabung adalah $hasil";
}
?>

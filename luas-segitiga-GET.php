<h3>Hitung Luas Persegi</h3>
<form method="GET">
    <input type="text" name="sisi" placeholder="Sisi"><br>
    <button>Hasil</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['sisi'])) {
    $sisi = $_GET['sisi'];
    // rumus luas persegi = sisi × sisi
    $hasil = $sisi * $sisi;
    echo "Luas persegi adalah $hasil";
}
?>

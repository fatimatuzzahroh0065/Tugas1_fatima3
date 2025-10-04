<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fungsi Mengembalikan Nilai</title>
</head>
<body>
    <?php
    function tambah($a, $b) {
    return $a + $b;
    }
    $hasil = tambah(5, 3); // $hasil akan bernilai 8
    echo $hasil; // Output: 8
    ?>

</body>
</html>
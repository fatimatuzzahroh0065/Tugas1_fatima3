<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fungsi dengan Beberapa Parameter</title>
</head>
<body>
<?php
    function hitungLuasPersegiPanjang($panjang, $lebar) {
    return $panjang * $lebar;
    }
    $luas = hitungLuasPersegiPanjang(5, 3); // $luas akan bernilai 15
    echo $luas; // Output: 15
    ?>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fungsi Nilai Default</title>
</head>
<body>
    <?php
    function setUmur($umur = 18) {
    echo "Umur saya adalah $umur tahun.";
    }
    setUmur(18); // Output: Umur saya adalah 18 tahun.
    setUmur();   // Output: Umur saya adalah 18 tahun.
?>

</body>
</html>
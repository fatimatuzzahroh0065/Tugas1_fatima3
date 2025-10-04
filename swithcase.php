<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swith Case 1</title>
</head>
<body>
<?php
$warnaFavorit = "merah";

switch ($warnaFavorit) {
    case "merah":
        echo "Warna favorit Anda adalah merah!";
        break;
    case "biru":
        echo "Warna favorit Anda adalah biru!";
        break;
    case "hijau":
        echo "Warna favorit Anda adalah hijau!";
        break;
    default:
        echo "Warna favorit Anda bukan merah, biru, atau hijau!";
}
?>

</body>
</html>
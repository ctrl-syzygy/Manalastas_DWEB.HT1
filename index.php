<?php

$username = "Syzygy";
$pagbati = "Hello, " . $username . "!";

$offer = array("Sugarblazer Bursted Ice Cream", 3, 10, 8);
$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price ;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swirled Scoops by Syzygy</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php require 'includes/header.php'?>
    <h1><?= $pagbati ?></h1>
    <h2>We have Swirled Scoops on Discount!</h2>
    <div class="button"><p>Save $<?= $saving ?>!</p></div>

    <p>Buy <?= $offer[1]?> scoops of Sugarblazer Bursted Ice Cream for $<?= $offer_price ?> (instead of the usual price of $<?= $reg_price ?>)!</p>
    <?php require 'includes/footer.php'?>
</body>
</html>
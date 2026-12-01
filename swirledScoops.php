<?php 
$user = 'Syzygy';
$greet = "Hello!";
$subtotal = 0;
$discount;
$totals = array();

if ($user != '' && $user != ' ') {
    $greet = "Welcome back, " . $user . "!";
}


$product = "Sugarblazer Bursted Ice Cream";
$cost = 10;

for($ctr = 1; $ctr <= 15; $ctr++) {
    $subtotal = $cost * $ctr;
    $discount = ($subtotal / 100) * ($ctr * 4);
    $value = $subtotal-$discount;

    $totals[$ctr] = $value;
}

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
    <?php  require 'includes/header.php'; ?>
    <h1><?php echo $greet ?></h1>
    <h2>Check out each Scoops!</h2>
    <table>
        <tr>
            <th>Scoops</th>
            <th>Price</th>
        </tr>
        <?php foreach($totals as $key => $value) { ?>
            <tr>
                <td><?= $key; echo ($key > 1) ? " scoops" : " scoop"; ?></td>
                <td><?= $value ?></td>
            </tr>
        <?php } ?>
    </table>

    <?php require 'includes/footer.php' ?>
</body>
</html>
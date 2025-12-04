<!-- Clarence V. Mendoza | CYB - 201 | December 4, 2025 -->
<?php
    $user = "Rainier";

    $pagbati = "Hello " . $user . "!";

    $offer = array("Gaming Mouse", 5, 10, 9.6);

    $reg_price = $offer[1] * $offer[2];
    
    $offer_price = $offer[1] * $offer[3];
    
    $saving = $reg_price - $offer_price;
?>

<!DOCTYPE html>
<html>
<head>
</head>
<body>
    <?php require "includes/header.php" ?>
    <br>
    <br>
    
    <div class="top">
        <p><?= $pagbati ?></p>
        <h2>Save $<?= $saving ?></h2>
    </div>
    <br>
    <p>Buy 5 <?= $offer[0] ?> for $<?= $offer_price ?> <br> (usual price $<?= $reg_price ?>)</p>

    <br>
    <br>
    <img src="img/mouse.jpg">
    <?php include "includes/footer.php" ?>
</body>
</html>
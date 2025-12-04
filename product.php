<!-- Clarence V. Mendoza | CYB - 201 | December 4, 2025 -->
<?php
    $user = "Rainier";

    $greet = "Hello";

    if ($user) {
        $greet = "Hello " . $user . "!";
    };

    $product = "Gaming Mouse";

    $cost = 10;
    $totals = array();

    for ($i = 1; $i <= 15; $i++) {
        $subtotal = $cost * $i;
        $discount = ($cost / 100) * ($i * 4);
        $totals += array($i => ($subtotal - $discount));
    };
?>

<!DOCTYPE html>
<html>
<head>
</head>
<body>
    <?php require "includes/header.php" ?>

    <p><?= $greet ?></p>
    <h3><?= $product ?></h3>

    <table>
        <tr>
            <th>Packs</th>
            <th>Price</th>
        </tr>

        <?php foreach ($totals as $quantity => $price): ?>
            <tr>
                <td>
                    <?php echo $quantity;
                        if ($quantity > 1) {
                            echo " packs";
                        }
                        else {
                            echo " packs";
                        }
                    ?>
                </td>
                <td>$<?= $price ?></td>
            </tr>
        <?php endforeach ?>
    </table>

    <?php include "includes/footer.php" ?>
</body>
</html>
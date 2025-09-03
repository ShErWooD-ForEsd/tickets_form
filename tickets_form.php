<?php
define('TICKET_PRICE', 12.50);
define('THEATER_NAME', 'OTC Cinema');
$name = $_GET['customerName'];
$tickets = (int) $_GET['noTickets'];
$coupon = $_GET['coupon'];
$snack = $_GET['snack'];
$subtotal = number_format((TICKET_PRICE * $tickets), 2);
if (isset($_GET['coupon'])) {
    $discount = number_format(2, 2);
    $finaltotal = number_format(($subtotal - $discount), 2);
} else {
    $discount = number_format(0, 2);
    $finaltotal = number_format(($subtotal - $discount), 2);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>

<body class="p-5 m-5 text-bg-secondary">
    <hr>
    <h1> <?php echo THEATER_NAME ?></h1>
    <hr>
    <form method="get" class="mt-2">
        <lable for="customerName">First & Last Name: </lable>
        <input type="text" name="customerName" id=""></br></br>
        <lable for="noTickets">Number of tickets: </lable>
        <input type="number" name="noTickets" id=""></br></br>
        <p>Coupon?</p>
        <input type="checkbox" id="coupon" name="coupon">
        <label for="coupon">Yes</label>
        <input type="checkbox" id="noCoupon" name="noCoupon">
        <label for="noCoupon">No</label></br></br>

        <lable for="snack">Choose a snack: </lable></br>
        <select name="snack" id="snack">
            <option value="No Snack Selected"></option>
            <option value="Popcorn">Popcorn</option>
            <option value="Candy">Candy</option>
            <option value="Sodapop">Sodapop</option>
        </select></br></br>
        <input type="submit" value="Submit">
    </form></br>
    <hr>
    <p><?php echo "Hello, $name!" ?></p>
    <p><?php echo "Number of Tickets: $tickets" ?></p>
    <p><?php echo "Subtotal: $$subtotal" ?></p>
    <p><?php echo "Discount: $$discount" ?></p>
    <p><?php echo "Final Total: $$finaltotal" ?></p>
    <p><?php echo "Snack: $snack" ?></p>
    </table>

</body>

</html>
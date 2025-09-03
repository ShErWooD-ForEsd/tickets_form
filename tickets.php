<?php                                   // php section above the HTML document
define('TICKET_PRICE', 12.50);          // constants
define('THEATER_NAME', 'OTC Cinema');
$customer = "Liz";                      // string
$tickets = "3";                         // keep as a string first
$hasCoupon = true;                      // boolean
$snack = null;                          // null value
$greeting = 'Welcome' . " " . $customer;// greeting for the customer using concatenation
$subtotal = TICKET_PRICE * $tickets;    // subtotal for tickets times the price of the ticket

echo gettype($tickets) . "<br>";                 // prints the type of variable tickets is
$tickets = (int)$tickets;               // changes the type of variable
echo gettype($tickets) . "<br>";                 //prints the change of variable for tickets



if ($hasCoupon === true) {              //if else loop that:
    $finaltotal = TICKET_PRICE * $tickets - 2.00 . " " . "(Discount Applied)";  // (1) subtracts a discount if they have the coupon, making it Truthie
    $discount = "$2.00";
} else {
    $finaltotal = TICKET_PRICE * $tickets . " " . "(No coupon applied)";        // (2) does not a discount and tells them no discount if they do not have a coupon, making it Falsie
    $discount = 0;
}

if (is_null($snack)) {                  //this prints whether snack was selected, or not selected (null) or not & prints it at the top
    $snack = "No snack selected";
} else {
    $snack = "Snack selected.";
}

?>
<!--------------------------Page starting-------------------------->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h1><u>Theater: <?php echo THEATER_NAME ?></u></h1> <!-- display the theater name -->
    <h2><?php echo $greeting; ?></h2> <!-- greet the customer from the concaternation made above-->
        <p> <?php echo "Number of Tickets: $tickets" ?></p> <!-- print the number of tickets using interpolation -->
        <p>Subtotal: <?php echo "$" . $subtotal ?></p> <!-- prints the subtotal price-->
        <p>Discount: <?php echo $discount ?></p><!-- using the if statement, discount is applied: 0 if falsey, 2 if truthie-->
        <p>Final Total: <?php echo "$" . $finaltotal ?></p><!-- this uses the if statement, adding the discount to the subtotal-->
        <p> <?php echo $snack ?>

</body>

</html>
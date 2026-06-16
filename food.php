<?php
include 'db.php';

// Prices for each item
$prices = array(
    "Pizza" => 200, "Burger" => 150, "Pasta" => 180, "Fries" => 100,
    "Salad" => 120, "Soup" => 110, "Biriyani" => 220, "Noodles" => 170,
    "Samosa" => 50, "Ice Cream" => 90, "Sandwich" => 130, "Taco" => 140,
    "Coffee" => 80, "Tea" => 60, "Smoothie" => 100, "Cake" => 160,
    "Muffin" => 70, "Brownie" => 90, "Waffle" => 100, "Pancake" => 100,
    "Juice" => 80, "Milkshake" => 110, "Rolls" => 130, "Cutlet" => 120,
    "Wrap" => 140
);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

   $name = htmlspecialchars(trim($_POST['n']));
$phone = htmlspecialchars(trim($_POST['p']));
$email = htmlspecialchars(trim($_POST['e']));
$address = htmlspecialchars(trim($_POST['a']));
$landmark = htmlspecialchars(trim($_POST['landmark']));
$payment = htmlspecialchars(trim($_POST['payment']));
$upi = htmlspecialchars(trim($_POST['upi']));
$foodItemsArray = $_POST['f'];

$order_status = "Preparing";

    if (is_array($foodItemsArray)) {

        $foodItems = implode(", ", $foodItemsArray);
        $totalAmount = 0;

        foreach ($foodItemsArray as $item) {
            if (isset($prices[$item])) {
                $totalAmount += $prices[$item];
            }
        }

        $sql = "INSERT INTO item
(n, p, e, a, landmark, f, payment, upi, amount, order_status)

VALUES

('$name', '$phone', '$email', '$address', '$landmark',
'$foodItems', '$payment', '$upi', '$totalAmount', '$order_status')";

        if (mysqli_query($conn, $sql)) {

            echo "<h3>Order placed successfully!</h3>";
            echo "Selected items: $foodItems <br>";
            echo "Total amount: ₹$totalAmount <br>";
            echo "Payment Method: $payment <br>";
            echo "Order Status: $order_status <br>";
        } else {

            echo "Error: " . mysqli_error($conn);

        }

    } else {

        echo "<h3>No food items selected.</h3>";

    }

    mysqli_close($conn);
}
?>
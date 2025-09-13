<?php
session_start();
if(is_file("methods/functions.php")) include_once("methods/functions.php");

include 'methods/config.php'; // Include your database connection

$_SESSION['items'] = $_GET;

if(isset($_SESSION['items']['delid'])) {
    $_SESSION['shippingfee'] = $viewdeliveryfee[$_SESSION['items']['delid']-1]['amount'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $invoice_no = $_SESSION['invoiceno'];
    $receipient_first_name = $_POST['receipientfname'];
    $receipient_last_name = $_POST['receipientsurname'];
    $address = $_POST['receipientaddress'];
    $nearest_bus_stop = $_POST['receipientnearestbs'];
    $state_id = $_POST['receipientstateid'];
    $phone = $_POST['receipientphone'];
    $comments = $_POST['comments'];
    $delivery_fee = isset($_SESSION['shippingfee']) ? $_SESSION['shippingfee'] : 0.00;
    $payment_evidence_url = ""; // Save the file upload logic here

    foreach($_SESSION['cart'] as $id) {
        $product_id = $id['id'];
        $product_name = $id['name'];
        $quantity = $id['qty'];
        $price = $id['price'];
        $total = $price * $quantity;

        $sql = "INSERT INTO cart_details (
            invoice_no, product_id, product_name, quantity, price, total, delivery_fee, 
            receipient_first_name, receipient_last_name, address, nearest_bus_stop, 
            state_id, phone, comments, payment_evidence_url
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sissdddssssiss",
            $invoice_no, $product_id, $product_name, $quantity, $price, $total, $delivery_fee,
            $receipient_first_name, $receipient_last_name, $address, $nearest_bus_stop,
            $state_id, $phone, $comments, $payment_evidence_url
        );

        if ($stmt->execute()) {
            echo "Order details saved successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <!-- Include your stylesheets and scripts here -->
</head>
<body>
    <!-- Your existing HTML content -->
    <form id="myForm" class="needs-validation" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" novalidate>
        <!-- Your existing form fields -->
        <button name="submit" class="w-100 btn btn-primary" type="submit">Place Order</button>
    </form>
</body>
</html>

<?php
session_start();
include 'methods/config.php'; // Include your database connection
if(is_file("methods/functions.php")) include_once("methods/functions.php");

$viewdeliveryfee = getDeleiveryFees($conn);

// Serialize the $_GET array and store it in a string variable
$get_items_string = serialize($_GET);
$_SESSION['items'] = $get_items_string;

// Unserialize to use the array
$_SESSION['items'] = unserialize($_SESSION['items']);

if (isset($_SESSION['items']['delid'])) {
    $_SESSION['shippingfee'] = $viewdeliveryfee[$_SESSION['items']['delid']]['amount'];
}

print_r($_SESSION['items']);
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
    <form id="myForm" class="needs-validation" method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>" novalidate>
        <div class="col-md-12">
            <label for="delid" class="form-label">Delivery Location</label>
            <div class="select-container">
                <select name="delid" id="delid" class="form-control select2" style="width: 100%;" onchange="this.form.submit()">
                    <option value="" selected>Search by name/location/state</option>
                    <?php 
                        if (isset($viewdeliveryfee) && count($viewdeliveryfee) > 0) {
                            for ($i = 1; $i < count($viewdeliveryfee); $i++) {
                                echo "<option value='".$viewdeliveryfee[$i]['delid']."'>".$viewdeliveryfee[$i]['location'].'   [N'.number_format($viewdeliveryfee[$i]['amount'],2)." naira only]</option>";   
                            }
                        }
                    ?>
                </select>
                <div class="invalid-feedback">
                    Please select a valid delivery location.
                </div>
            </div>
        </div>
    </form>
</body>
</html>

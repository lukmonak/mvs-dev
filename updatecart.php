// Display the cart for confirmation
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $productid => $productdata) {
            echo "Product ID: " . $productdata['id'] . "<br>";
            echo "Product Name: " . $productdata['name'] . "<br>";
            echo "Quantity: " . $productdata['qty'] . "<br>";
            echo "Price: $" . $productdata['price'] . "<br><br>";
        }
    } else {
        echo "Your cart is empty.";
    }
    

    if(isset($_GET['delete'])){
        unset($_SESSION['cart']);
    }

    if (isset($_POST['add-to-cart'])) {
        $productids = $_POST['productid'];
        $prices = $_POST['price'];
        $qtys = $_POST['qty'];
        $names = $_POST['name'];
        $brands = $_POST['brand'];
        $imgs = $_POST['img'];
    
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }
    
        foreach ($productids as $index => $productid) {
            $price = $prices[$index];
            $qty = $qtys[$index];
            $name = $names[$index];
            $brand = $brands[$index];
            $img = $imgs[$index];
    
            if (isset($_SESSION['cart'][$productid])) {
                $_SESSION['cart'][$productid]['qty'] += $qty;
            } else {
                $_SESSION['cart'][$productid] = array(
                    'id' => $productid,
                    'price' => $price,
                    'qty' => $qty,
                    'name' => $name,
                    'brand' => $brand,
                    'img' => $img
                );
            }
        }
    }
    
    $cartsubtotal = 0;
    $cartdiscount = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $productdata) {
            $cartsubtotal += $productdata['qty'] * $productdata['price'];
        }
        $cartdiscount = $cartsubtotal * 0.00; // Assuming discount calculation logic will be added
    }
    $carttotal = $cartsubtotal - $cartdiscount;
    
    if (isset($_POST['qty'])) {
        foreach ($_POST['qty'] as $productid => $qty) {
            if (isset($_SESSION['cart'][$productid])) {
                if ($qty > 0) {
                    $_SESSION['cart'][$productid]['qty'] = $qty;
                } else {
                    // Uncomment the following line to remove the product when qty is 0
                    unset($_SESSION['cart'][$productid]);
                }
            }
        }
    }
    

    
    print_r($_SESSION);

    echo "<br>";
    echo "<br>";
    echo "<br>";
    print_r($_POST);
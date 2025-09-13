session_start();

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

if (isset($_POST['update-cart'])) {
    $productids = $_POST['productid'];
    $qtys = $_POST['qty'];

    foreach ($productids as $index => $productid) {
        $qty = $qtys[$index];

        if (isset($_SESSION['cart'][$productid])) {
            if ($qty > 0) {
                $_SESSION['cart'][$productid]['qty'] = $qty;
            } else {
                unset($_SESSION['cart'][$productid]);
            }
        }
    }
}

if (isset($_POST['remove-from-cart'])) {
    $productid = $_POST['productid'];

    if (isset($_SESSION['cart'][$productid])) {
        unset($_SESSION['cart'][$productid]);
    }
}

// Display the updated cart for confirmation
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


CREATE TABLE cart_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_no VARCHAR(50),
    product_id INT,
    product_name VARCHAR(255),
    quantity INT,
    price DECIMAL(10, 2),
    total DECIMAL(10, 2),
    delivery_fee DECIMAL(10, 2),
    delivery_id INT,
    customer_id INT,
    entry_by VARCHAR(255),
    entry_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_deleted BOOLEAN DEFAULT FALSE,
    payment_evidence_url VARCHAR(255),
    receipient_first_name VARCHAR(255),
    receipient_last_name VARCHAR(255),
    address TEXT,
    nearest_bus_stop VARCHAR(255),
    state_id INT,
    phone VARCHAR(20),
    comments TEXT
);

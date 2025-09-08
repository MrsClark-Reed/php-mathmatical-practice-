<?php
// Shopping Cart Calculator

// Function to calculate total price for a product
function calculateProductTotal($price, $quantity) {
    return $price * $quantity;
}

// Function to apply discount
function applyDiscount($total, $discountThreshold, $discountRate) {
    if ($total > $discountThreshold) {
        return $total * (1 - $discountRate);
    }
    return $total;
}

// Prices // products in array 
$products = [
    'apple' => ['price' => 0.5],
    'banana' => ['price' => 0.3],
    'orange' => ['price' => 0.6],
    'kiwi' => ['price' => 0.5],
    'mango' => ['price' => 0.5],
    'pineapple' => ['price' => 0.5]
];

// Discount
$discountThreshold = 20;
$discountRate = 0.15; // 15% discount over £20, my stupid ass forgot the 1, so it was calculating 50 % instead 

echo "<h2>Shopping Cart</h2>";
echo "<p>Your order number is: " . (rand(1, 100)) . "</p>"; // forgot how to html for a minute there 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Build cart from submitted form
    $cart = [];
    foreach ($products as $name => $details) {
        $quantity = isset($_POST[$name]) ? intval($_POST[$name]) : 0;
        $cart[$name] = calculateProductTotal($details['price'], $quantity);
        $products[$name]['quantity'] = $quantity;
    }

    // Total
    $grandTotal = array_sum($cart);

    // Discount applied?
    $finalTotal = applyDiscount($grandTotal, $discountThreshold, $discountRate);

    //  summary
    echo "<h3>Shopping Cart Summary:</h3>";
    echo "<ul>";
    foreach ($cart as $name => $total) {
        if ($products[$name]['quantity'] > 0) {
            echo "<li>$name: £" . number_format($total, 2) .
                " (" . $products[$name]['quantity'] .
                " @ £" . number_format($products[$name]['price'], 2) . " each)</li>";
        }
    }
    echo "</ul>";

    echo "<p><strong>Subtotal:</strong> £" . number_format($grandTotal, 2) . "</p>";
    if ($finalTotal < $grandTotal) {
        echo "<p><strong>Your discount:</strong> £" . number_format($grandTotal - $finalTotal, 2) . "</p>";
    }
    echo "<p><strong>Total Price:</strong> £" . number_format($finalTotal, 2) . "</p>";

    echo "<p>Minimum price: £" . number_format(min(array_column($products, 'price')), 2) . "</p>";
    echo "<p>Maximum price: £" . number_format(max(array_column($products, 'price')), 2) . "</p>";
    echo "<p>Rounded total: £" . round($finalTotal, 1) . "</p>";

    echo "<p><a href=''>Go back and update cart</a></p>";

} else {
    // imput form 
    echo "<form method='post'>";
    foreach ($products as $name => $details) {
        echo "<label>$name (Price: £" . number_format($details['price'], 2) . "): 
                <input type='number' name='$name' min='0' value='0'>
              </label><br>";
    }
    echo "<button type='submit'>Calculate Total</button>";
    echo "</form>";
}
?>
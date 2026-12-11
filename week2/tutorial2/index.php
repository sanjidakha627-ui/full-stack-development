
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php
    require_once "functions.php";

    // Exercise 1: Indexed Array
    echo "<h2>Exercise 1: Product Categories</h2>";

    $categories = ["Laptop", "Phone", "Accessories", "Audio"];

    foreach ($categories as $category) {
        echo $category . "<br>";
    }


    // Exercise 2: Associative Array
    echo "<h2>Exercise 2: Single Product</h2>";

    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "Name: " . $product["name"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";


    // Exercise 3: Multi-dimensional Array
    echo "<h2>Exercise 3: Multi-dimensional Array</h2>";

    $products = [
        ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],

        ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],

        ["id" => 103, "name" => "Keyboard", "category" => "Electronics", "price" => 1200, "stock" => 10],

        ["id" => 104, "name" => "Headphones", "category" => "Audio", "price" => 1500, "stock" => 8],

        ["id" => 105, "name" => "Laptop Stand", "category" => "Accessories", "price" => 950, "stock" => 15]
    ];

    echo "<pre>";
    print_r($products);
    echo "</pre>";


    // Exercise 4: Display Product List
    echo "<h2>Exercise 4: Product List Using Foreach</h2>";

    foreach ($products as $product) {

        echo "Product Name: " . $product["name"] . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br>";

        echo "<hr>";
    }


    // Exercise 5: In-built Array Functions
    echo "<h2>Exercise 5: Filter Products (Price Greater Than 500)</h2>";

    $filteredProducts = array_filter($products, function($product) {
        return $product["price"] > 500;
    });

    foreach ($filteredProducts as $product) {

        echo "Product Name: " . $product["name"] . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br>";

        echo "<hr>";
    }


// Exercise 6: Filter Products with Stock Below 10

echo "<h2>Exercise 6: Low Stock Products</h2>";

$lowStockProducts = array_filter($products, function($product) {
    return $product["stock"] < 10;
});

// Display product names and stock
foreach ($lowStockProducts as $product) {
    echo "Product Name: " . $product["name"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";
    echo "<hr>";
}


// Exercise 7: Get Product Names Using array_map()

echo "<h2>Exercise 7: Product Names</h2>";

$productNames = array_map(function($product) {
    return $product["name"];
}, $products);

// Display product names
foreach ($productNames as $name) {
    echo $name . "<br>";
}



// Exercise 8: Product Display Strings

echo "<h2>Exercise 8: Product Display Strings</h2>";

$productDisplay = array_map(function($product) {
    return $product["name"] . " - Rs. " . $product["price"];
}, $products);

// Display product strings
foreach ($productDisplay as $display) {
    echo $display . "<br>";
}


// Exercise 9: Total Stock Value Using array_reduce()
echo "<h2>Exercise 9: Total Stock Value</h2>";

$totalStockValue = array_reduce($products, function($total, $product) {
    return $total + ($product["price"] * $product["stock"]);
}, 0);

echo "Total Stock Value: Rs. " . $totalStockValue;



// Exercise 10: Count Products with Stock Greater Than Zero
echo "<h2>Exercise 10: Available Products</h2>";

$availableProducts = array_reduce($products, function($count, $product) {
    if ($product["stock"] > 0) {
        return $count + 1;
    }

    return $count;
}, 0);

echo "Total Available Products: " . $availableProducts;


// Exercise 11: Reverse Product Catalogue
echo "<h2>Exercise 11: Reversed Product Catalogue</h2>";

// Create a reversed copy of the original array
$reversedProducts = array_reverse($products);

// Display reversed catalogue
foreach ($reversedProducts as $product) {
    echo "Product Name: " . $product["name"] . "<br>";
    echo "Category: " . $product["category"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br><hr>";
}


// Exercise 12: Format Product Prices
echo "<h2>Exercise 12: Formatted Product Prices</h2>";

// Display products using formatPrice()
foreach ($products as $product) {
    echo "Product Name: " . $product["name"] . "<br>";
    echo "Price: " . formatPrice($product["price"]) . "<br>";
    echo "<hr>";
}


// Exercise 13: Get Products Under Price
echo "<h2>Exercise 13: Products Under Rs. 1000</h2>";

// Create a function

        // Call the function with a price limit of 1000
        $matchingProducts = getProductsUnderPrice($products, 1000);

        // Display matching products
        foreach ($matchingProducts as $product) {
            echo "Product Name: " . $product["name"] . "<br>";
            echo "Price: " . formatPrice($product["price"]) . "<br>";
            echo "Stock: " . $product["stock"] . "<br>";
            echo "<hr>";
        }





    ?>

</body>
</html>

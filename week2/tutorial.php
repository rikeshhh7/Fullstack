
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

// EXERCISE 1: Indexed Array

echo "<h2>Exercise 1: Indexed Array</h2>";

$categories = ["Laptops", "Phones", "Accessories", "Audio"];

foreach ($categories as $category) {
    echo $category . "<br>";
}


// EXERCISE 2: Associative Array

echo "<h2>Exercise 2: Associative Array</h2>";

$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];

echo "Name: " . $product["name"] . "<br>";
echo "Price: Rs. " . $product["price"] . "<br>";
echo "Stock: " . $product["stock"] . "<br>";


// EXERCISE 3: Multi-dimensional Array

echo "<h2>Exercise 3: Product Catalogue</h2>";

$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"Laptop", "category"=>"Laptops", "price"=>75000, "stock"=>5],
    ["id"=>104, "name"=>"Smartphone", "category"=>"Phones", "price"=>45000, "stock"=>8],
    ["id"=>105, "name"=>"Headphones", "category"=>"Audio", "price"=>1200, "stock"=>0]
];

echo "Five products added successfully.<br>";


// EXERCISE 4: Display Products Using Foreach

echo "<h2>Exercise 4: Product List</h2>";

foreach ($products as $item) {
    echo "Name: " . $item["name"] . "<br>";
    echo "Category: " . $item["category"] . "<br>";
    echo "Price: Rs. " . $item["price"] . "<br>";
    echo "Stock: " . $item["stock"] . "<br><br>";
}


// EXERCISE 5: array_filter Price Greater Than 500

echo "<h2>Exercise 5: Products Above Rs. 500</h2>";

$expensiveProducts = array_filter($products, function($item) {
    return $item["price"] > 500;
});

foreach ($expensiveProducts as $item) {
    echo $item["name"] . " - Rs. " . $item["price"] . "<br>";
}


// EXERCISE 6: Products With Stock Below 10

echo "<h2>Exercise 6: Stock Below 10</h2>";

$lowStock = array_filter($products, function($item) {
    return $item["stock"] < 10;
});

foreach ($lowStock as $item) {
    echo $item["name"] . " - Stock: " . $item["stock"] . "<br>";
}


// EXERCISE 7: array_map Product Names

echo "<h2>Exercise 7: Product Names</h2>";

$productNames = array_map(function($item) {
    return $item["name"];
}, $products);

foreach ($productNames as $name) {
    echo $name . "<br>";
}


// EXERCISE 8: Product Display Strings

echo "<h2>Exercise 8: Product Display Strings</h2>";

$productDisplay = array_map(function($item) {
    return $item["name"] . " - Rs. " . $item["price"];
}, $products);

foreach ($productDisplay as $display) {
    echo $display . "<br>";
}


// EXERCISE 9: Calculate Total Stock Value

echo "<h2>Exercise 9: Total Stock Value</h2>";

$totalValue = array_reduce($products, function($total, $item) {
    return $total + ($item["price"] * $item["stock"]);
}, 0);

echo "Total Stock Value: Rs. " . $totalValue . "<br>";


// EXERCISE 10: Count Products In Stock

echo "<h2>Exercise 10: Products In Stock</h2>";

$inStockCount = array_reduce($products, function($count, $item) {
    return $count + ($item["stock"] > 0 ? 1 : 0);
}, 0);

echo "Products in stock: " . $inStockCount . "<br>";


// EXERCISE 11: Reverse Product Catalogue

echo "<h2>Exercise 11: Reversed Catalogue</h2>";

$reversedProducts = array_reverse($products);

foreach ($reversedProducts as $item) {
    echo $item["name"] . "<br>";
}

echo "Original catalogue remains unchanged.<br>";


// EXERCISE 12: formatPrice Function

echo "<h2>Exercise 12: Format Price</h2>";

function formatPrice($price) {
    return "Rs. " . $price;
}

foreach ($products as $item) {
    echo $item["name"] . " - " . formatPrice($item["price"]) . "<br>";
}


// EXERCISE 13: Products Under Price

echo "<h2>Exercise 13: Products Under Rs. 1000</h2>";

function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, function($item) use ($maxPrice) {
        return $item["price"] <= $maxPrice;
    });
}

$affordableProducts = getProductsUnderPrice($products, 1000);

foreach ($affordableProducts as $item) {
    echo $item["name"] . " - " . formatPrice($item["price"]) . "<br>";
}


// EXERCISE 14: Functions in Same Index File
// Normally these functions would be moved to functions.php.
// Here they remain in index.php as requested.

echo "<h2>Exercise 14: Functions Working Successfully</h2>";

echo formatPrice(850) . "<br>";

$testProducts = getProductsUnderPrice($products, 1000);

echo "Products under Rs. 1000: " . count($testProducts);

?>

</body>
</html>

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
// Functions (Exercises 12, 13)
function formatPrice($price) {
    return "Rs. " . $price;
}
 
function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, function ($p) use ($maxPrice) {
        return $p["price"] <= $maxPrice;
    });
}
 
// Exercise 1
$categories = ["Laptops", "Phones", "Accessories", "Audio"];
echo "<h2>Exercise 1</h2>";
foreach ($categories as $category) {
    echo $category . "<br>";
}
 
// Exercise 2
$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];
echo "<h2>Exercise 2</h2>";
echo "Name: " . $product["name"] . "<br>";
echo "Price: " . $product["price"] . "<br>";
echo "Stock: " . $product["stock"] . "<br>";
 
// Exercise 3
$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"Laptop", "category"=>"Laptops", "price"=>95000, "stock"=>5],
    ["id"=>104, "name"=>"Smartphone", "category"=>"Phones", "price"=>45000, "stock"=>8],
    ["id"=>105, "name"=>"Headphones", "category"=>"Audio", "price"=>2500, "stock"=>0]
];

echo "<h2>Exercise 3</h2>";
foreach ($products as $p) {
    echo "ID: " . $p["id"] . "<br>";
    echo "Name: " . $p["name"] . "<br>";
    echo "Category: " . $p["category"] . "<br>";
    echo "Price: " . $p["price"] . "<br>";
    echo "Stock: " . $p["stock"] . "<br><br>";
}
 
// Exercise 4
echo "<h2>Exercise 4</h2>";
foreach ($products as $p) {
    echo $p["name"] . " | " . $p["category"] . " | " . formatPrice($p["price"]) . " | Stock: " . $p["stock"] . "<br>";
}
 
// Exercise 5
$expensive = array_filter($products, function ($p) {
    return $p["price"] > 500;
});
echo "<h2>Exercise 5</h2>";
foreach ($expensive as $p) {
    echo $p["name"] . " - " . formatPrice($p["price"]) . "<br>";
}
 
// Exercise 6
$lowStock = array_filter($products, function ($p) {
    return $p["stock"] < 10;
});
echo "<h2>Exercise 6</h2>";
foreach ($lowStock as $p) {
    echo $p["name"] . " - Stock: " . $p["stock"] . "<br>";
}
 
// Exercise 7
$names = array_map(function ($p) {
    return $p["name"];
}, $products);
echo "<h2>Exercise 7</h2>";
foreach ($names as $name) {
    echo $name . "<br>";
}
 
// Exercise 8
$displayStrings = array_map(function ($p) {
    return $p["name"] . " - Rs. " . $p["price"];
}, $products);
echo "<h2>Exercise 8</h2>";
foreach ($displayStrings as $text) {
    echo $text . "<br>";
}
 
// Exercise 9
$totalValue = array_reduce($products, function ($carry, $p) {
    return $carry + ($p["price"] * $p["stock"]);
}, 0);
echo "<h2>Exercise 9</h2>";
echo "Total stock value: " . formatPrice($totalValue) . "<br>";
 
// Exercise 10
$inStock = array_reduce($products, function ($carry, $p) {
    return $p["stock"] > 0 ? $carry + 1 : $carry;
}, 0);
echo "<h2>Exercise 10</h2>";
echo "Products with stock: " . $inStock . "<br>";
 
// Exercise 11
$reversed = array_reverse($products);
echo "<h2>Exercise 11</h2>";
echo "Original: ";
foreach ($products as $p) { echo $p["name"] . ", "; }
echo "<br>Reversed: ";
foreach ($reversed as $p) { echo $p["name"] . ", "; }
echo "<br>";
 
// Exercise 12
echo "<h2>Exercise 12</h2>";
echo formatPrice(850) . "<br>";
 
// Exercise 13
$cheap = getProductsUnderPrice($products, 1000);
echo "<h2>Exercise 13</h2>";
foreach ($cheap as $p) {
    echo $p["name"] . " - " . formatPrice($p["price"]) . "<br>";
}
?>
</body>
</html>

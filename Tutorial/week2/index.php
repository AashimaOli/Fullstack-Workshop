index.php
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
	require_once('functions.php');

	//EXERCISE 1
	echo "<br><br> Exercise 1: <br><br>";
	$categories = ["Laptops", "Phones", "Accessories", "Audio"];
	foreach ($categories as $category){
		echo $category . ", ";
	}

	//EXERCISE 2
	$product = [ "name" => "Wireless Mouse", "price" => 850, "stock" => 12 ];

	echo "<br><br><br><br> Exercise 2: <br><br>";
	echo "Product: " . $product["name"] . ", ";
	echo "Price: " . $product["price"] . ", ";
	echo "Stock: " . $product["stock"] . ", ";

	//EXERCISE 3
	$products = [ 
		["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12], 
		["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>2],
		["id"=>103, "name"=>"Powerbank", "category"=>"Accessories", "price"=>1200, "stock"=>18], 
		["id"=>104, "name"=>"Keyboard", "category"=>"Accessories", "price"=>1000, "stock"=>21],
		["id"=>105, "name"=>"Airpods", "category"=>"Accessories", "price"=>1800, "stock"=>9]
	];

	//EXERCISE 4
	echo "<br><br><br><br> Exercise 3 and 4: <br><br>";
	foreach($products as $p){
		echo "Product: " . $p["name"] . ", " . $p["category"] . ", " . $p["price"] . ", " . $p["stock"] . ", " . "<br><br>";
	};

	//EXERCISE 5
	echo "<br><br><br><br> Exercise 5: <br><br>";
	$Above_500 = array_filter(
		$products,
		fn($p) => $p["price"]>500
	);

	foreach($Above_500 as $a){
		echo "Product: " . $a["name"]. ", " . "Price: " . $a["price"] . "<br><br>";
	}

	//EXERCISE 6
	echo "<br><br><br><br> Exercise 6: <br><br>";
	$Below_10 = array_filter(
		$products,
		fn($p) => $p["stock"]<10
	);
	foreach($Below_10 as $b){
		echo "Product: " . $b["name"]. ", " . "Stock: " . $b["stock"] . "<br><br>";
	}

	//EXERCISE 7
	echo "<br><br><br><br> Exercise 7: <br><br>";
	$names = array_map(
		fn($p) => $p["name"],
		$products
	);
	echo "Product names: ";
	foreach ($names as $n){
		echo $n . ", ";
	}


	//EXERCISE 8
	echo "<br><br><br><br> Exercise 8: <br><br>";
	$formatArray = array_map(
		fn($p) => $p["name"] . "- Rs." . $p["price"],
		$products
	);
	foreach ($formatArray as $fa){
		echo $fa . ", ";
	}


	//EXERCISE 9
	echo "<br><br><br><br> Exercise 9: <br><br>";
	$total_price = array_reduce(
		$products, 
		fn($sum, $p) => $sum + ($p["price"] * $p["stock"]),
	0
	);
	echo "Total price of products: " . $total_price;

	//EXERCISE 10
	echo "<br><br><br><br> Exercise 10: <br><br>";
	$total_stock = array_reduce(
		$products,
		fn($sum, $p) => $sum + ($p["stock"]>0),
		0
	);
	echo "Total stock: " . $total_stock;

	//EXERCISE 11
	echo "<br><br><br><br> Exercise 11: <br><br>";
	$reversed = array_reverse($products);

	foreach ($reversed as $r){
		echo "Product: " . $r["name"] . ", " . $r["category"] . ", " . $r["price"] . ", " . $r["stock"] . ", " . "<br><br>";
	}

	//EXERCISE 12
	echo "<br><br><br><br> Exercise 12: <br><br>";
	echo formatPrice(4000);

	//EXERCISE 13
	echo "<br><br><br><br> Exercise 13: <br><br>";
	echo getProductsUnderPrice($products,1000);

	//EXERCISE 14
	echo "<br><br> Exercise 14: <br><br>";
	echo "Functions from functions.php  work."
	 ?> 
</body> 
</html>
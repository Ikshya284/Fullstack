<!DOCTYPE html> 
<html lang="en"> 
	<head> <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
		<title>Week 2 - Advanced PHP</title> 
	</head> 

	<body>
		<h1>Week 2 - Advanced PHP</h1>
		<p>Full Stack Web Development - Week 2 Tutorial</p> 


		<?php // Your remaining PHP code will go here. 

			//Exercise 1
			$categories = ["Laptops", "Phones", "Accessories", "Audio"];

			foreach($categories as $category) {
				echo $category . "<br>";
			}

			echo "<br>";

			//Exercise 2
			$product = ["name" => "Wireless Mouse", "price" => 850, "stock" => 12];

			echo "Product Name: " . $product["name"] . "<br>";
			echo "Product price: " . $product["price"] . "<br>";
			echo "stock: " . $product["stock"] . "<br>";

			echo "<br>";

			//Exercise 3 - Multi-dimensional Array

			$products = [ 
							["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
			 			  ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
			 			  ["id"=>103, "name"=>"Keyboard", "category"=>"Accessories", "price"=>650, "stock"=>16],
			 			  ["id"=>104, "name"=>"Headphone", "category"=>"Accessories", "price"=>1350, "stock"=>15],
			 			  ["id"=>105, "name"=>"Laptop cooler", "category"=>"Electronics", "price"=>1850, "stock"=>22] 
			 ];

			//Exercise 4: Use foreach to create a simple product list. For every product, display its name, category, price and stock.

			 foreach($products as $product) {
			 	echo "Product name: " . $product["name"] . "<br>";
			 	echo "Product category: " . $product["category"] ."<br>";
			 	echo "Product price: " . $product["price"] ."<br>";
			 	echo "Product stock: " . $product["stock"] ."<br>";

			 }

			 echo "<br>";


			 //Exercise 5: Use array_filter() to create a new array containing only products with a price greater than 500. Display the resulting products.

			 $p = array_filter(

			 	$products,
			 	fn($product) => $product["price"] > 500
			 );

			 foreach($p as $product) {
			 	echo $product["name"] . "Rs." . $product["price"] ."<br>";
			 }

			 echo "<br>";


			//Exercise 6: Create another filter that selects products with stock below 10. Display the product names and stock values.

			 $available = array_filter(

			 	$products,
			 	fn($product) => $product["stock"] < 10
			 );

			 foreach($available as $product) {
			 	echo $product["name"] . " Stock: " . $product["stock"] . "<br>";
			 }

			 echo "<br>";

			//Exercise 7: Use array_map() to create a new array containing the names of all products. Display the resulting names.

			 $names = array_map(

			 	
			 	fn($product) => $product["name"],
			 	$products

			 );

			 foreach($names as $productName) {
			 	echo  $productName. "<br>";
			 }

			 echo "<br>";

			//Exercise 8: Use array_map() to create a new array of product display strings. Each item should contain the product name and price, for example: Wireless Mouse - Rs. 850. Do not modify the original $products array.

			 $product_details = array_map(
			 	
			 	fn($product) => $product["name"] . " - Rs. " .$product["price"],
			 	$products
			 );

			 foreach($product_details as $detl){
			 	echo $detl . "<br>";
			 }



			//Exercise 9: Use array_reduce() to calculate the total value of all stock currently held. For each product, calculate price × stock and add it to the accumulator. Display the final total.

			 $total_value = array_reduce(

			 	$products,
			 	fn($total, $product) => $total + ($product["price"] * $product["stock"] ), 0
			 );

			 echo "Total Stock Value: " ."Rs." .$total_value . "<br>";


			 echo "<br>";

			 //Exercise 10: Use array_reduce() to count how many products in the catalogue have a stock value greater than zero.

			  $product_num= array_reduce(

			 	$products,
			 	fn($count, $product) => $count + ($product["stock"] > 0), 0
			 );

			 echo "Product in Stock: "  .$product_num . "<br>";


			//Exercise 11: Use array_reverse() to create a reversed copy of the product catalogue. Display the reversed catalogue. Compare the order with the original array. Do not overwrite the original $products array.

			 $product_reversed = array_reverse(

			 	$products,

			 );

			 foreach($product_reversed as $product) {
			 	echo $product["name"] . "<br>";
			 }

			 echo "<br>";


		?> 

	
	</body> 

</html>
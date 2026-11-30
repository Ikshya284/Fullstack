<!DOCTYPE html> 
<html lang="en"> 
	<head> <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
		<title>Week 2 - Advanced PHP</title> 
	</head> 

	<body>
		<h1>Week 2 - Advanced PHP</h1>
		<p>Full Stack Web Development - Week 2 Tutorial</p> 


		<?php // Your remaining PHP code will go here. 

		require "index.php";

		 //Exercise 12: Create a function called formatPrice() that accepts a price as a parameter and returns a formatted string such as “Rs. 850”. Use the function when displaying product prices.


		function formatPrice($price) {

			return "Rs. " . $price;
		}
		echo formatPrice(850) . "<br>";
		echo formatPrice(650) . "<br>";

		echo "<br>";

		//Exercise 13: Create a function called getProductsUnderPrice() that accepts the product array and a maximum price, then returns only products at or below that price. Call the function with a price limit of 1000 and display the matching products.

		function getProductSUnderPrice($products , $maxprice) {
			return array_filter(

				$products,
				fn($product) => $product["price"] <= $maxprice
			);

		}

		$filtered = getProductSUnderPrice($products , 1000);

		foreach($filtered as $product) {

			echo "Product Name: " . $product["name"] . "," ." Product Price: " . $product["price"] . "," . " Stock :" . $product["stock"] . "<br>";

		}









		?> 




	
	</body> 

</html>
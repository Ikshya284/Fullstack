
<?php

	if(PHP_SAPI === "cli-server") {
		$host='127.0.0.1';
		$port=3307;
	}
	else{
		$host='$localhost';
	}

	$db='np03cs4a250014';
	$user='np03cs4a250014';
	$pass='S8nPiY74LmdcaJ';
	$charset='utf8mb4';
	$dsn="mysql:host=$host;port=$port;dbname=$db;charset=$charset";


?>
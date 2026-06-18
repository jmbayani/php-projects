<?php
	$dbhost = "localhost";
	$dbuser = "root";
	$dbpass = "";
	$dbname = "addbase_lab1";

	 $conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
	 
	// Verify the connection in MYSQL
	if ($conn->connect_error) {
	  die("Connection failed: " . $conn->connect_error);
	}
?>
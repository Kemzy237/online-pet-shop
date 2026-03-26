<?php 
session_name("admin");
session_start();
if(isset($_SESSION['username']) && isset($_SESSION['id'])){
if (isset($_POST['name'])) {
	include "../Db-connection.php";
	include "model/category.php";

    function validate_input($data) {
	  $data = trim($data);
	  $data = stripslashes($data);
	  $data = htmlspecialchars($data);
	  return $data;
	}

	$name = validate_input($_POST['name']);
    
       
        insert_category($conn, $name);


		$text = "Category created successfully";
	    header("Location: ../add_new_category.php?status=$text");
	    exit();
}else {
	$text = "An error occurred";
   	header("Location: ../add_new_category.php?status=$text");
   	exit();
}
} else{
	$text = "Please login first";
	header("Location: ../login.php?status=$text");
	exit();
}
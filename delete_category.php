<?php
session_name("admin");
session_start();
if(isset($_SESSION['username']) && isset($_SESSION['id'])){
    include "Db-connection.php";
    include "app/model/category.php";
    if(!isset($_GET['id'])){
        $text = "Unable to delete category";
        header("Location: add_new_category.php?status=$text");
        exit();
    }
    $id = $_GET['id'];
    $article = get_category_by_id($conn, $id);
    if($article == 0){
        $text = "Unable to delete category";
        header("Location: add_new_category.php?status=$text");
        exit();
    }
    delete_category($conn, $id);
    $text = "Category deleted successfully";
    header("Location: add_new_category.php?status=$text");
	exit();
    
} else{
    $text = "Please login first";
	header("Location: login.php?status=$text");
	exit();
}
?>
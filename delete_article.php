<?php
session_name("admin");
session_start();
if(isset($_SESSION['username']) && isset($_SESSION['id'])){
    include "Db-connection.php";
    include "app/model/articles.php";
    if(!isset($_GET['id'])){
        $text = "Unable to delete article";
        header("Location: index.php?status=$text");
        exit();
    }
    $id = $_GET['id'];
    $article = get_article_by_id($conn, $id);
    if($article == 0){
        $text = "Unable to delete article";
        header("Location: index.php?status=$text");
        exit();
    }
    
    unlink($article["img"]);
    delete_article($conn, $id);
    $successMessage = "Animal '" . htmlspecialchars($article['article_name']) . "' deleted successfully!";
    header("Location: manage_articles.php?status=" . urlencode($successMessage));
	exit();
    
} else{
    $text = "Please login first";
	header("Location: login.php?status=$text");
	exit();
}
?>


<?php 
$sql = "SELECT * FROM articles WHERE article_name = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$name]);

if($stmt->rowCount() == 1){
    $article = $stmt->fetch();
    $id = $article["id"];
}

$dbHost = "localhost";
$dbUser = "root";
$dbPass = "";
$dbname = "sales_system";
$conn = mysqli_connect( $dbHost, $dbUser, $dbPass, $dbname );


    $filename = $_FILES["image"]["name"];
    $extension = pathinfo($filename, PATHINFO_EXTENSION);
    $allowedTypes = array("jpg", "jpeg", "png", "gif");
    $tmpName = $_FILES["image"]["tmp_name"];
    $targetPath = "../img/".$filename;
    if(in_array($extension, $allowedTypes)) {
        if(move_uploaded_file($tmpName, $targetPath)){
            $filename = "img/".$filename;
            $query = "UPDATE articles SET img='$filename' WHERE id=$id";
            if(mysqli_query($conn,$query)){
                $text = "Image updated successfully";
	            header("Location: ../add_new_article.php?id=$id&status=$text");
	            exit();
            }else{
                $text = "Image upload failed";
	            header("Location: ../add_new_article.php?id=$id&status=$text");
	            exit();
            }
        }else{
            $text = "Unable to move file to the database";
            header("Location: ../add_new_article.php?id=$id&status=$text");
            exit();
        }
    }else{
        $text = "The file's extension is not allowed";
        header("Location: ../add_new_article.php?id=$id&status=$text");
        exit();
    }


?>
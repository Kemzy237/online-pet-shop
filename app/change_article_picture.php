<?php 
$dbHost = "localhost";
$dbUser = "root";
$dbPass = "";
$dbname = "sales_system";
$conn = mysqli_connect( $dbHost, $dbUser, $dbPass, $dbname );


if($_POST["submit"]) {
    $filename = $_FILES["image"]["name"];
    $id = $_POST["id"];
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
	            header("Location: ../change_article_picture.php?id=$id&status=$text");
	            exit();
            }else{
                $text = "Image upload failed";
	            header("Location: ../change_article_picture.php.php?id=$id&status=$text");
	            exit();
            }
        }else{
            $text = "Unable to move file to the database";
            header("Location: ../change_article_picture.php?id=$id&status=$text");
            exit();
        }
    }else{
        $text = "The file's extension is not allowed";
        header("Location: ../change_article_picture.php?id=$id&status=$text");
        exit();
    }
}else{
    $text = "Please login first";
    header("Location: ../login.php?status=$text");
}


?>
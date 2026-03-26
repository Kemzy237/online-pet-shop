<?php
session_name("admin");
session_start();
if (isset($_SESSION["username"]) && isset($_SESSION["id"])){
    include "Db-connection.php";
    include "app/model/articles.php";
    if(!isset($_GET['id'])){
        header("Location: index.php");
        exit();
    }
    $id = $_GET["id"];
    $article = get_article_by_id($conn, $id);
    if($article == 0){
        header("Location: index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Image</title>
    <link rel="stylesheet" href="css/all.min.css">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="img/icon.jpg" type="image/x-icon">
    <script>
        document.addEventListener('DOMContentLoaded',function(){
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');

            if(status){
              alert(status);
              history.replaceState(null, null, window.location.pathname);
            }
        });
    </script>
</head>
<body>
    <?php include "inc/admin-header.php"?>
        <form class="add_article_image" id="article_image" onsubmit="return validateFormIds()" method="post" action="app/change_article_picture.php" enctype="multipart/form-data">
            <h2 class="title">Change Image</h2>
            <br>
            <div class="article-image">
                <?php if(empty($article['img'])){ ?>
                    <img src="img/no_image.jpeg" alt="Loading">
                <?php }else{ ?>
                    <img src="<?=$article['img'] ?>" alt="Loading">
                <?php } ?>
                <div>
                    <p>Article name: <?=$article['article_name'] ?></p>
                    <p>Article description: <?=$article['description'] ?></p>
                    <p>Article price: <?=$article['price'] ?></p>
                    <div class="mb-3">
                        <label for="image" class="form-label">Article Image</label>
                        <input type="file" id="image" name="image" class="form-control form-control-lg">
                    </div>
                </div>
            </div>
            <input id="id" name="id" value="<?=$article['id']?>" hidden>
            <p><input class="btn btn-info" type="submit" name="submit" value="Change Picture"></input></p>
        </form>
    <script src="javascript/bootstrap.bundle.min.js"></script>
<script>
    function validateFormIds() {
    const top_up = document.getElementById("image");

    if(!top_up.value.trim()){
        alert("Please select an image");
        return false;
    }

    return true;

}
</script>
</body>
</html>
<?php }else{
    header("Location: login.php");
} ?>
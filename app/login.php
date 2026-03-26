<?php
session_name("admin");
session_start();
if(isset($_POST["username"]) && isset($_POST["password"])){
    include "../Db-connection.php";

    function validate_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    
    $username = validate_input($_POST['username']);
	$password = validate_input($_POST['password']);

    $sql = "SELECT * FROM users where username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$username]);

    if($stmt->rowCount() == 1){
        $user = $stmt->fetch();
        $usernameDb = $user["username"];
        $passwordDb = $user["password"];
        $idDb = $user["id"];
        
        if($username === $usernameDb){
            if(password_verify($password, $passwordDb)){
                $_SESSION['id'] = $idDb;
                $_SESSION['username'] = $usernameDb;
                $admin_name = $user['username'];
                $successMessage = "Welcome back '$admin_name'!";
                header("Location: ../dashboard.php?status=" . urlencode($successMessage) );
            }else{
                $successMessage = "Incorrect password";
                header("Location: ../login.php?status=" . urlencode($successMessage) );
            }
        }else{
            $successMessage = "Incorrect username";
            header("Location: ../login.php?status=" . urlencode($successMessage) );
        }
    }else{
        $successMessage = "Username used more than once, unable to log in";
        header("Location: ../login.php?status=" . urlencode($successMessage) );
    }
	   
}else{
    $successMessage = "Please log in first";
    header("Location: ../login.php?status=" . urlencode($successMessage) );
}
<?php
session_name("admin");
session_start();

if (!isset($_SESSION["username"]) || !isset($_SESSION["id"])) {
    header("Location: ../login.php");
    exit();
}

include "../Db-connection.php";

// Function to validate and upload image
function handleImageUpload($file, $articleName) {
    $uploadDir = "../img/";
    
    // Create uploads directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Check if file was uploaded without errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null; // No file uploaded or error
    }
    
    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $fileType = mime_content_type($file['tmp_name']);
    
    if (!in_array($fileType, $allowedTypes)) {
        return "invalid_type";
    }
    
    // Validate file size (max 5MB)
    // if ($file['size'] > 5 * 1024 * 1024) {
    //     return "too_large";
    // }
    
    // Generate unique filename
    $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safeArticleName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $articleName);
    $filename = $safeArticleName . '_' . uniqid() . '.' . $fileExtension;
    $filePath = $uploadDir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        return "img/" . $filename;
    }
    
    return "upload_failed";
}

// Function to validate form data
function validateFormData($name, $description, $price) {
    $errors = [];
    
    // Validate name
    if (empty(trim($name))) {
        $errors[] = "Animal name is required";
    } elseif (strlen(trim($name)) < 2) {
        $errors[] = "Animal name must be at least 2 characters long";
    } elseif (strlen(trim($name)) > 100) {
        $errors[] = "Animal name must not exceed 100 characters";
    }
    
    // Validate description
    if (empty(trim($description))) {
        $errors[] = "Description is required";
    } elseif (strlen(trim($description)) < 10) {
        $errors[] = "Description must be at least 10 characters long";
    } elseif (strlen(trim($description)) > 1000) {
        $errors[] = "Description must not exceed 1000 characters";
    }
    
    // Validate price
    if (empty(trim($price))) {
        $errors[] = "Price is required";
    } elseif (!is_numeric($price) || $price <= 0) {
        $errors[] = "Price must be a valid positive number";
    } elseif ($price > 9999999.99) {
        $errors[] = "Price is too high";
    }
    
    return $errors;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $category = $_POST['category'] ?? 0;
    $image = $_FILES['image'] ?? null;
    
    // Validate form data
    $validationErrors = validateFormData($name, $description, $price);
    
    if (!empty($validationErrors)) {
        $errorMessage = implode("\\n", $validationErrors);
        header("Location: ../add_new_article.php?status=" . urlencode($errorMessage));
        exit();
    }
    
    // Handle image upload
    $imagePath = null;
    if ($image && $image['error'] === UPLOAD_ERR_OK) {
        $uploadResult = handleImageUpload($image, $name);
        
        if ($uploadResult === "invalid_type") {
            header("Location: ../add_new_article.php?status=" . urlencode("Invalid image type. Please upload JPEG, PNG, or GIF images."));
            exit();
        } elseif ($uploadResult === "too_large") {
            header("Location: ../add_new_article.php?status=" . urlencode("Image is too large. Maximum size is 5MB."));
            exit();
        } elseif ($uploadResult === "upload_failed") {
            header("Location: ../add_new_article.php?status=" . urlencode("Failed to upload image. Please try again."));
            exit();
        } elseif ($uploadResult !== null) {
            $imagePath = $uploadResult;
        }
    }
    
    try {
        // Prepare SQL statement
        if ($imagePath) {
            $sql = "INSERT INTO articles (article_name, description, price, category, img) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $data = array($name, $description, $price, $category, $imagePath);
        } else {
            $sql = "INSERT INTO articles (article_name, description, price, category) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $data = array($name, $description, $price, $category);
        }
        
        // Execute the statement
        if ($stmt->execute($data)) {
            $successMessage = "Animal '$name' added successfully!";
            header("Location: ../add_new_article.php?status=" . urlencode($successMessage));
        } else {
            throw new Exception("Failed to add animal to database");
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        // Log the error (in a real application, you'd use a proper logging system)
        error_log("Database error: " . $e->getMessage());
        
        // Delete uploaded image if database insertion failed
        if ($imagePath && file_exists("../" . $imagePath)) {
            unlink("../" . $imagePath);
        }
        
        header("Location: ../add_new_article.php?status=" . urlencode("An error occurred while adding the animal. Please try again."));
        exit();
    }
    
} else {
    // Redirect if accessed directly
    header("Location: ../add_new_article.php");
    exit();
}
?>
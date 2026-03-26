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

 function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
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
    
    // Validate category
    // if (empty($category) || $category == 0) {
    //     $errors[] = "Please select a category";
    // } else {
    //     // Check if category exists in database
    //     $stmt = $GLOBALS['conn']->prepare("SELECT id FROM categories WHERE id = ?");
    //     $stmt->bind_param("i", $category);
    //     $stmt->execute();
    //     $result = $stmt->get_result();
    //     if ($result->num_rows === 0) {
    //         $errors[] = "Invalid category selected";
    //     }
    //     $stmt->close();
    // }
    
    return $errors;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $category = $_POST['category'] ?? 0;
    $image = $_FILES['image'] ?? null;
    $id = validate_input($_POST['id']);
    
    // Validate form data
    $validationErrors = validateFormData($name, $description, $price);
    
    if (!empty($validationErrors)) {
        $errorMessage = implode("\\n", $validationErrors);
        header("Location: ../edit_article.php?status=" . urlencode($errorMessage));
        exit();
    }
    
    // Handle image upload
    $imagePath = null;
    if ($image && $image['error'] === UPLOAD_ERR_OK) {
        $uploadResult = handleImageUpload($image, $name);
        
        if ($uploadResult === "invalid_type") {
            header("Location: ../edit_article.php?id=$id&status=" . urlencode("Invalid image type. Please upload JPEG, PNG, or GIF images."));
            exit();
        } elseif ($uploadResult === "too_large") {
            header("Location: ../edit_article.php?id=$id&status=" . urlencode("Image is too large. Maximum size is 5MB."));
            exit();
        } elseif ($uploadResult === "upload_failed") {
            header("Location: ../edit_article.php?id=$id&status=" . urlencode("Failed to upload image. Please try again."));
            exit();
        } elseif ($uploadResult !== null) {
            $imagePath = $uploadResult;
        }
    }
    
    try {
        // Prepare SQL statement
        if ($imagePath) {
            $sql = "UPDATE articles SET article_name=?, description=?, price=?, category=?, img=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $data = array($name, $description, $price, $category, $imagePath, $id);
            $stmt->execute($data);
        } else {
            $sql = "UPDATE articles SET article_name=?, description=?, price=?, category=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $data = array($name, $description, $price, $category, $id);
            $stmt->execute($data);
        }
        
        // Execute the statement
        if ($stmt->execute()) {
            $successMessage = "Animal '$name' updated successfully!";
            header("Location: ../manage_articles.php?status=" . urlencode($successMessage) );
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
        
        header("Location: ../edit_article.php?id=$id&status=" . urlencode("An error occurred while adding the animal. Please try again."));
        exit();
    }
    
} else {
    // Redirect if accessed directly
    header("Location: ../add_new_article.php");
    exit();
}
?>
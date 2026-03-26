<?php
session_name("admin");
session_start();
if (isset($_SESSION["username"]) && isset($_SESSION["id"])){
    include "Db-connection.php";
    include "app/model/articles.php";
    include "app/model/category.php";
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
    $categories = get_all_categories($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Animal</title>
    <link rel="stylesheet" href="css/all.min.css">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="img/icon.jpg" type="image/x-icon">
    <style>
        :root {
            --primary: #2a6b3c;
            --primary-dark: #1e4d2a;
            --secondary: #d4af37;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --sidebar-width: 250px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background-color: #f5f7f9;
            min-height: 100vh;
            display: flex;
        }
        
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary), var(--primary-dark));
            color: white;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }
        
        .sidebar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .sidebar-nav {
            padding: 1rem 0;
        }
        
        .nav-item {
            margin-bottom: 0.25rem;
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: var(--secondary);
        }
        
        .nav-link i {
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 2rem;
        }
        
        .admin-header {
            background-color: white;
            border-radius: 12px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-title {
            color: var(--primary);
            font-weight: 700;
            margin: 0;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background-color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        /* Form Styling */
        .add_article {
            background-color: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .form-title {
            color: var(--primary);
            font-weight: 700;
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .form-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: var(--secondary);
            border-radius: 2px;
        }
        
        .form-floating {
            margin-bottom: 1.5rem;
        }
        
        .form-control, .form-select {
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            padding: 1rem 0.75rem;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(42, 107, 60, 0.15);
        }
        
        .form-label {
            color: var(--gray);
            font-weight: 500;
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
            width: 100%;
            margin-top: 1rem;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(42, 107, 60, 0.3);
        }
        
        /* Current Image Preview */
        .current-image {
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .image-preview {
            max-width: 300px;
            margin: 0 auto 1rem;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .image-preview img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        .no-image {
            background-color: var(--light-gray);
            padding: 3rem;
            border-radius: 8px;
            color: var(--gray);
            text-align: center;
        }
        
        /* Alert Styling */
        .alert-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1100;
            min-width: 300px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                overflow: hidden;
            }
            
            .sidebar-brand span, .nav-link span {
                display: none;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .admin-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }
        
        @media (max-width: 576px) {
            .main-content {
                padding: 1rem;
            }
            
            .add_article {
                padding: 1.5rem;
            }
            
            .image-preview {
                max-width: 100%;
            }
        }
        
        /* Form Validation */
        .is-invalid {
            border-color: #dc3545 !important;
        }
        
        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }
        
        .is-invalid ~ .invalid-feedback {
            display: block;
        }
        
        /* Back Button */
        .btn-back {
            background-color: var(--light-gray);
            border-color: var(--light-gray);
            color: var(--dark);
            padding: 0.5rem 1.5rem;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .btn-back:hover {
            background-color: var(--gray);
            border-color: var(--gray);
            color: white;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');

            if(status) {
                // Create a styled alert instead of default alert
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-success alert-dismissible fade show alert-notification';
                alertDiv.innerHTML = `
                    <strong>Success!</strong> ${status}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(alertDiv);
                
                // Remove after 5 seconds
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.parentNode.removeChild(alertDiv);
                    }
                }, 5000);
                
                history.replaceState(null, null, window.location.pathname);
            }
            
            // Set the current category as selected
            const currentCategoryId = <?= $article['category_id'] ?>;
            const categorySelect = document.getElementById('category');
            if (categorySelect && currentCategoryId) {
                categorySelect.value = currentCategoryId;
            }
            
            // Add real-time form validation
            const form = document.querySelector('.add_article');
            const inputs = form.querySelectorAll('input, select');
            
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateField(this);
                });
            });
            
            // Image preview for new image upload
            const imageInput = document.getElementById('image');
            if (imageInput) {
                imageInput.addEventListener('change', function() {
                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            document.getElementById('imagePreview').innerHTML = 
                                `<img src="${e.target.result}" alt="Preview" class="img-fluid">`;
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
        
        function validateField(field) {
            const value = field.value.trim();
            field.classList.remove('is-invalid');
            
            if (!value) {
                field.classList.add('is-invalid');
                return false;
            }
            
            if (field.id === 'price' && (isNaN(value) || value <= 0)) {
                field.classList.add('is-invalid');
                return false;
            }
            
            if (field.id === 'category' && value === '0') {
                field.classList.add('is-invalid');
                return false;
            }
            
            return true;
        }
        
        function validateFormIds() {
            const name = document.getElementById("name");
            const description = document.getElementById("description");
            const price = document.getElementById("price");
            const category = document.getElementById("category");
            
            let isValid = true;
            
            if (!name.value.trim()) {
                name.classList.add('is-invalid');
                isValid = false;
            }
            
            if (!description.value.trim()) {
                description.classList.add('is-invalid');
                isValid = false;
            }
            
            if (!price.value.trim() || isNaN(price.value) || price.value <= 0) {
                price.classList.add('is-invalid');
                isValid = false;
            }
            
            if (!category.value || category.value === '0') {
                category.classList.add('is-invalid');
                isValid = false;
            }
            
            if (!isValid) {
                // Scroll to first error
                const firstError = document.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
            
            return isValid;
        }
    </script>
</head>
<body>
    <!-- Sidebar -->
    <?php include "inc/sidebar.php"; ?>
    <script type="text/javascript">
        var active = document.querySelector("#manage_animal");
        active.classList.add("active");
    </script>

    <!-- Main Content -->
    <div class="main-content">
        <div class="admin-header">
            <h1 class="admin-title">Edit Animal</h1>
            <div class="user-info">
                <div class="user-avatar">
                    <?php 
                        // Get first letter of username for avatar
                        echo strtoupper(substr($_SESSION["username"], 0, 1)); 
                    ?>
                </div>
                <div>
                    <div class="fw-bold"><?php echo $_SESSION["username"]; ?></div>
                    <small class="text-muted">Administrator</small>
                </div>
            </div>
        </div>
        
        <a href="manage_articles.php" class="btn-back">
            <i class="fas fa-arrow-left"></i>Back to Animals
        </a>
        
        <form class="add_article" onsubmit="return validateFormIds()" method="post" action="app/edit_article.php" enctype="multipart/form-data">
            <h2 class="form-title">Edit Animal Details</h2>
            
            <!-- Current Image Display -->
            <div class="current-image">
                <h4>Current Image</h4>
                <div class="image-preview" id="currentImagePreview">
                    <?php if(!empty($article['img'])){ ?>
                        <img src="<?=$article['img']?>" alt="<?=$article['article_name']?>">
                    <?php } else { ?>
                        <div class="no-image">
                            <i class="fas fa-image fa-2x mb-2"></i>
                            <p>No Image Available</p>
                        </div>
                    <?php } ?>
                </div>
            </div>
            
            <div class="form-floating">
                <input type="text" class="form-control" name="name" id="name" placeholder="Animal Name" value="<?=htmlspecialchars($article["article_name"])?>">
                <label for="name">Animal Name</label>
                <div class="invalid-feedback">Please enter a valid animal name.</div>
            </div>
            
            <div class="form-floating">
                <input type="text" class="form-control" name="description" id="description" placeholder="Description" value="<?=htmlspecialchars($article["description"])?>">
                <label for="description">Description</label>
                <div class="invalid-feedback">Please enter a description for the animal.</div>
            </div>
            
            <div class="form-floating">
                <input type="number" class="form-control" name="price" id="price" placeholder="Price" min="1" step="0.01" value="<?=$article["price"]?>">
                <label for="price">Price (XAF)</label>
                <div class="invalid-feedback">Please enter a valid price.</div>
            </div>
            
            <div class="form-floating">
                <select name="category" id="category" class="form-select">
                    <option value="0">Select category</option>
                    <?php if ($categories != 0) { 
                        foreach ($categories as $category) {
                    ?>
                    <option value="<?=$category['id']?>"><?=$category['category_name']?></option>
                    <?php } } ?>
                </select>
                <label for="category">Category</label>
                <div class="invalid-feedback">Please select a category.</div>
            </div>
            
            <div class="form-floating">
                <input type="file" class="form-control" name="image" id="image" accept="image/*">
                <label for="image">Update Animal Image</label>
                <div class="form-text">Upload a new photo to replace the current image. Recommended size: 800x600px.</div>
                <div class="image-preview mt-2" id="imagePreview" style="display: none;">
                    <!-- New image preview will be shown here -->
                </div>
            </div>
            
            <input type="hidden" id="id" name="id" value="<?=$article["id"]?>">
            
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-save me-2"></i>Update Animal
            </button>
        </form>
    </div>

    <script src="javascript/all.min.js"></script>
    <script src="javascript/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php } else {
    header("Location: login.php");
} ?>
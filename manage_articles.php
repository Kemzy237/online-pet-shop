<?php
session_name("admin");
session_start();
if (isset($_SESSION["username"]) && isset($_SESSION["id"])){
    include "Db-connection.php";
    include "app/model/articles.php";
    include "app/model/category.php";
    
    // Get all articles and categories
    $articles = get_all_articles($conn);
    $categories = get_all_categories($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Articles</title>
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
        
        /* Articles Section */
        .available_articles {
            background-color: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        
        .section-title {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--secondary);
            border-radius: 2px;
        }
        
        .btn-add {
            background-color: var(--primary);
            border-color: var(--primary);
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-add:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(42, 107, 60, 0.3);
        }
        
        /* Articles Table */
        .articles_table {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        
        .articles_table thead {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }
        
        .articles_table th {
            border: none;
            padding: 1rem;
            font-weight: 600;
        }
        
        .articles_table td {
            padding: 1rem;
            vertical-align: middle;
            border-color: var(--light-gray);
        }
        
        .articles_table tbody tr {
            transition: all 0.3s;
        }
        
        .articles_table tbody tr:hover {
            background-color: rgba(42, 107, 60, 0.05);
        }
        
        .article-image {
            width: 60px;
            height: 60px;
            border-radius: 6px;
            object-fit: cover;
            border: 2px solid var(--light-gray);
        }
        
        .no-image {
            width: 60px;
            height: 60px;
            border-radius: 6px;
            background-color: var(--light-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray);
            font-size: 0.75rem;
            text-align: center;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-edit {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .btn-edit:hover {
            background-color: #c19b2a;
            border-color: #c19b2a;
            color: white;
            transform: translateY(-1px);
        }
        
        .btn-delete {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .btn-delete:hover {
            background-color: #c82333;
            border-color: #c82333;
            color: white;
            transform: translateY(-1px);
        }
        
        .price {
            font-weight: 600;
            color: var(--primary);
        }
        
        .category-badge {
            background-color: var(--light);
            color: var(--primary);
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 500;
            border: 1px solid var(--primary);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--gray);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--light-gray);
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
        
        /* Status Badges */
        .status-active {
            background-color: #d4edda;
            color: #155724;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .status-inactive {
            background-color: #f8d7da;
            color: #721c24;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 500;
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
            
            .action-buttons {
                flex-direction: column;
            }
            
            .section-title {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
        }
        
        @media (max-width: 576px) {
            .main-content {
                padding: 1rem;
            }
            
            .available_articles {
                padding: 1.5rem;
            }
            
            .articles_table {
                font-size: 0.875rem;
            }
            
            .article-image, .no-image {
                width: 50px;
                height: 50px;
            }
        }
        
        /* Search and Filter */
        .search-filter {
            background-color: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .search-box {
            flex: 1;
            min-width: 250px;
        }
        
        .filter-select {
            min-width: 200px;
        }
        
        .form-control, .form-select {
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            padding: 0.75rem;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(42, 107, 60, 0.15);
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
            
            // Add confirmation for delete actions
            const deleteButtons = document.querySelectorAll('.btn-delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const articleRow = this.closest('tr');
                    const articleName = articleRow.querySelector('.article-name').textContent;
                    const deleteUrl = this.getAttribute('href');
                    
                    // Custom confirmation dialog
                    if (confirm(`Are you sure you want to delete "${articleName}"? This action cannot be undone and all associated data will be permanently removed.`)) {
                        // Show loading state
                        const originalText = this.innerHTML;
                        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
                        this.style.opacity = '0.7';
                        this.style.pointerEvents = 'none';
                        
                        // Proceed with deletion
                        window.location.href = deleteUrl;
                    }
                });
            });
            
            // Enhanced search and filter functionality
            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');
            const articleRows = document.querySelectorAll('.article-row');
            
            function filterArticles() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                const categoryValue = categoryFilter.value;
                
                let visibleCount = 0;
                
                articleRows.forEach(row => {
                    const articleName = row.querySelector('.article-name').textContent.toLowerCase();
                    const articleCategory = row.querySelector('.article-category').textContent.trim();
                    const articleDescription = row.querySelector('.article-description').textContent.toLowerCase();
                    
                    // Check search term match
                    const matchesSearch = searchTerm === '' || 
                                         articleName.includes(searchTerm) || 
                                         articleDescription.includes(searchTerm);
                    
                    // Check category match
                    const matchesCategory = categoryValue === '' || 
                                           articleCategory === categoryValue;
                    
                    // Show or hide row based on both conditions
                    if (matchesSearch && matchesCategory) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                // Update table visibility or show no results message
                updateTableVisibility(visibleCount);
            }
            
            function updateTableVisibility(visibleCount) {
                const tableBody = document.getElementById('dataBody');
                const existingNoResults = document.getElementById('noResultsMessage');
                
                if (visibleCount === 0) {
                    // Remove existing no results message if any
                    if (existingNoResults) {
                        existingNoResults.remove();
                    }
                    
                    // Create and show no results message
                    const noResultsRow = document.createElement('tr');
                    noResultsRow.id = 'noResultsMessage';
                    noResultsRow.innerHTML = `
                        <td colspan="7" class="text-center py-4">
                            <div class="empty-state">
                                <i class="fas fa-search"></i>
                                <h4>No Animals Found</h4>
                                <p>Try adjusting your search terms or category filter.</p>
                            </div>
                        </td>
                    `;
                    tableBody.appendChild(noResultsRow);
                } else {
                    // Remove no results message if it exists
                    if (existingNoResults) {
                        existingNoResults.remove();
                    }
                }
            }
            
            // Event listeners for search and filter
            if (searchInput) {
                searchInput.addEventListener('input', filterArticles);
                // Clear search functionality
                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        this.value = '';
                        filterArticles();
                    }
                });
            }
            
            if (categoryFilter) {
                categoryFilter.addEventListener('change', filterArticles);
            }
            
            // Initialize filter on page load
            filterArticles();
        });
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
            <h1 class="admin-title">Manage Animals</h1>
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
        
        <!-- Search and Filter -->
        <div class="search-filter">
            <div class="search-box">
                <input type="text" class="form-control" id="searchInput" placeholder="Search animals...">
            </div>
            <div class="filter-select">
                <select class="form-select" id="categoryFilter">
                    <option value="">All Categories</option>
                    <?php if ($categories != 0) { 
                        foreach ($categories as $category) {
                    ?>
                    <option value="<?=$category['category_name']?>"><?=$category['category_name']?></option>
                    <?php } } ?>
                </select>
            </div>
        </div>

        <!-- Articles List -->
        <div class="available_articles">
            <h2 class="section-title">
                All Animals
                <a href="add_new_article.php" class="btn-add">
                    <i class="fas fa-plus"></i>Add New Animal
                </a>
            </h2>
            
            <?php if($articles != 0) { ?>
            <div class="table-responsive">
                <table class="table table-light table-bordered articles_table">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Animal Name</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody id="dataBody">
                    <?php $i=0; foreach($articles as $article){ ?>
                      <tr class="article-row">
                        <td><?=++$i?></td>
                        <td>
                            <?php if(!empty($article['img'])){ ?>
                                <img src="<?=$article['img']?>" alt="<?=$article['article_name']?>" class="article-image">
                            <?php } else { ?>
                                <div class="no-image">No Image</div>
                            <?php } ?>
                        </td>
                        <td class="article-name fw-semibold"><?=$article['article_name']?></td>
                        <td class="article-description"><?=substr($article['description'], 0, 100)?><?=strlen($article['description']) > 100 ? '...' : ''?></td>
                        <td>
                            <span class="category-badge article-category">
                                <?php 
                                    // Get category name from category ID
                                    $category_name = "Unknown";
                                    if ($categories != 0) {
                                        foreach ($categories as $cat) {
                                            if ($cat['id'] == $article['category']) {
                                                $category_name = $cat['category_name'];
                                                break;
                                            }
                                        }
                                    }
                                    echo $category_name;
                                ?>
                            </span>
                        </td>
                        <td class="price">XAF <?=number_format($article['price'], 0, '.', ',')?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit_article.php?id=<?=$article['id']?>" class="btn-edit">
                                    <i class="fas fa-edit"></i>Edit
                                </a>
                                <a href="delete_article.php?id=<?=$article['id']?>" class="btn-delete">
                                    <i class="fas fa-trash"></i>Delete
                                </a>
                            </div>
                        </td>
                      </tr>
                    <?php }?>
                    </tbody>
                </table>
            </div>
            <?php } else { ?>
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h3>No Animals Found</h3>
                    <p>Get started by adding your first animal to the farm.</p>
                    <a href="add_new_article.php" class="btn-add mt-3">
                        <i class="fas fa-plus"></i>Add Your First Animal
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>

    <script src="javascript/all.min.js"></script>
    <script src="javascript/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php } else {
    header("Location: login.php");
} ?>
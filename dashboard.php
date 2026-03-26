<?php
session_name("admin");
session_start();
if (isset($_SESSION["username"]) && isset($_SESSION["id"])) {
    include "Db-connection.php";
    include "app/model/articles.php";
    include "app/model/category.php";


    // Get all data for dashboard
    $articles = get_all_articles($conn);
    $categories = get_all_categories($conn);

    // Calculate pet statistics
    $total_animals = $articles != 0 ? count($articles) : 0;
    $total_categories = $categories != 0 ? count($categories) : 0;

    // Calculate total inventory value
    $total_value = 0;
    if ($articles != 0) {
        foreach ($articles as $article) {
            $total_value += $article['price'];
        }
    }

    // Get customer order statistics
    $total_orders = 0;
    $pending_orders = 0;
    $confirmed_orders = 0;
    $completed_orders = 0;
    $cancelled_orders = 0;
    $total_revenue = 0;
    $recent_orders = [];

    if ($conn) {
        // Get order statistics
        $order_stats = $conn->query("SELECT 
            COUNT(*) as total_orders,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
            SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_count,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
            SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count,
            SUM(CASE WHEN status != 'cancelled' THEN pet_price ELSE 0 END) as total_revenue
            FROM customers")->fetch(PDO::FETCH_ASSOC);

        $total_orders = $order_stats['total_orders'] ?? 0;
        $pending_orders = $order_stats['pending_count'] ?? 0;
        $confirmed_orders = $order_stats['confirmed_count'] ?? 0;
        $completed_orders = $order_stats['completed_count'] ?? 0;
        $cancelled_orders = $order_stats['cancelled_count'] ?? 0;
        $total_revenue = $order_stats['total_revenue'] ?? 0;

        // Get recent orders (last 5)
        $recent_orders = $conn->query("SELECT c.*, p.img as pet_img 
            FROM customers c 
            LEFT JOIN articles p ON c.pet_id = p.id 
            ORDER BY c.order_date DESC 
            LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get most popular pets (most ordered)
    $popular_pets = [];
    if ($conn) {
        $popular_pets = $conn->query("SELECT 
            pet_name, 
            COUNT(*) as order_count,
            SUM(pet_price) as total_sales
            FROM customers 
            WHERE status != 'cancelled'
            GROUP BY pet_name 
            ORDER BY order_count DESC 
            LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get recent animals (last 5)
    $recent_animals = $articles != 0 ? array_slice($articles, 0, 5, true) : [];

    // Get category distribution
    $category_distribution = [];
    if ($categories != 0 && $articles != 0) {
        foreach ($categories as $category) {
            $count = 0;
            foreach ($articles as $article) {
                if ($article['category'] == $category['id']) {
                    $count++;
                }
            }
            if ($count > 0) {
                $category_distribution[] = [
                    'name' => $category['category_name'],
                    'count' => $count,
                    'percentage' => round(($count / $total_animals) * 100, 1)
                ];
            }
        }
    }

    // Calculate monthly sales data for chart
    $monthly_sales = [];
    if ($conn) {
        $monthly_data = $conn->query("SELECT 
            DATE_FORMAT(order_date, '%Y-%m') as month,
            COUNT(*) as order_count,
            SUM(pet_price) as total_sales
            FROM customers 
            WHERE status != 'cancelled'
            GROUP BY DATE_FORMAT(order_date, '%Y-%m')
            ORDER BY month DESC
            LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
        $monthly_sales = array_reverse($monthly_data);
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard - Kevine Pet Shop</title>
        <link rel="stylesheet" href="css/all.min.css">
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">
        <link rel="shortcut icon" href="img/icon.jpg" type="image/x-icon">
        <!-- Chart.js for sales chart -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
            .welcome-text {
                color: var(--gray);
                margin-bottom: 0;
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
        
            /* Dashboard Stats */
            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                gap: 1.5rem;
                margin-bottom: 2rem;
            }
        
            .stat-card {
                background: white;
                border-radius: 12px;
                padding: 1.5rem;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
                display: flex;
                align-items: center;
                gap: 1rem;
                transition: all 0.3s;
                position: relative;
                overflow: hidden;
            }
        
            .stat-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }
        
            .stat-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, var(--primary), var(--secondary));
            }
        
            .stat-icon {
                width: 60px;
                height: 60px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.5rem;
            }
        
            .stat-icon.animals { background: linear-gradient(135deg, #2a6b3c, #34a853); color: white; }
            .stat-icon.orders { background: linear-gradient(135deg, #4285f4, #1a73e8); color: white; }
            .stat-icon.revenue { background: linear-gradient(135deg, #ea4335, #d93025); color: white; }
            .stat-icon.pending { background: linear-gradient(135deg, #fbbc05, #f9a825); color: white; }
            .stat-icon.completed { background: linear-gradient(135deg, #34a853, #0f9d58); color: white; }
        
            .stat-content {
                flex: 1;
            }
        
            .stat-number {
                font-size: 1.75rem;
                font-weight: 700;
                color: var(--dark);
                margin-bottom: 0.25rem;
            }
        
            .stat-label {
                color: var(--gray);
                font-size: 0.875rem;
                font-weight: 500;
            }
        
            /* Dashboard Sections */
            .dashboard-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
                margin-bottom: 2rem;
            }
        
            .dashboard-card {
                background: white;
                border-radius: 12px;
                padding: 1.5rem;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            }
        
            .full-width {
                grid-column: span 2;
            }
        
            .card-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1.5rem;
                padding-bottom: 1rem;
                border-bottom: 1px solid var(--light-gray);
            }
        
            .card-title {
                color: var(--primary);
                font-weight: 700;
                margin: 0;
                font-size: 1.25rem;
            }
        
            .view-all {
                color: var(--primary);
                text-decoration: none;
                font-size: 0.875rem;
                font-weight: 500;
                display: flex;
                align-items: center;
                gap: 0.5rem;
                transition: color 0.3s;
            }
        
            .view-all:hover {
                color: var(--primary-dark);
            }
        
            /* Recent Orders */
            .order-item {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 1rem 0;
                border-bottom: 1px solid var(--light-gray);
            }
        
            .order-item:last-child {
                border-bottom: none;
            }
        
            .order-info {
                flex: 1;
            }
        
            .order-customer {
                font-weight: 600;
                color: var(--dark);
                margin-bottom: 0.25rem;
            }
        
            .order-details {
                font-size: 0.875rem;
                color: var(--gray);
            }
        
            .order-price {
                font-weight: 600;
                color: var(--primary);
            }
        
            .status-badge {
                display: inline-block;
                padding: 0.25rem 0.75rem;
                border-radius: 50px;
                font-size: 0.75rem;
                font-weight: 600;
            }
        
            .status-pending { background-color: #fff3cd; color: #856404; }
            .status-confirmed { background-color: #d1ecf1; color: #0c5460; }
            .status-completed { background-color: #d4edda; color: #155724; }
            .status-cancelled { background-color: #f8d7da; color: #721c24; }
        
            /* Popular Pets */
            .pet-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.75rem 0;
                border-bottom: 1px solid var(--light-gray);
            }
        
            .pet-item:last-child {
                border-bottom: none;
            }
        
            .pet-name {
                font-weight: 500;
                color: var(--dark);
            }
        
            .pet-stats {
                text-align: right;
            }
        
            .pet-count {
                font-weight: 600;
                color: var(--primary);
            }
        
            .pet-sales {
                font-size: 0.75rem;
                color: var(--gray);
            }
        
            /* Recent Animals */
            .animal-item {
                display: flex;
                align-items: center;
                gap: 1rem;
                padding: 1rem 0;
                border-bottom: 1px solid var(--light-gray);
            }
        
            .animal-item:last-child {
                border-bottom: none;
            }
        
            .animal-image {
                width: 50px;
                height: 50px;
                border-radius: 8px;
                object-fit: cover;
                border: 2px solid var(--light-gray);
            }
        
            .no-image-small {
                width: 50px;
                height: 50px;
                border-radius: 8px;
                background-color: var(--light-gray);
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--gray);
                font-size: 0.75rem;
            }
        
            .animal-info {
                flex: 1;
            }
        
            .animal-name {
                font-weight: 600;
                color: var(--dark);
                margin-bottom: 0.25rem;
            }
        
            .animal-price {
                color: var(--primary);
                font-weight: 600;
                font-size: 0.875rem;
            }
        
            .animal-category {
                background-color: var(--light);
                color: var(--primary);
                padding: 0.25rem 0.5rem;
                border-radius: 50px;
                font-size: 0.75rem;
                font-weight: 500;
            }
        
            /* Category Distribution */
            .category-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.75rem 0;
                border-bottom: 1px solid var(--light-gray);
            }
        
            .category-item:last-child {
                border-bottom: none;
            }
        
            .category-name {
                font-weight: 500;
                color: var(--dark);
            }
        
            .category-stats {
                display: flex;
                align-items: center;
                gap: 1rem;
            }
        
            .category-count {
                background-color: var(--primary);
                color: white;
                padding: 0.25rem 0.5rem;
                border-radius: 50px;
                font-size: 0.75rem;
                font-weight: 600;
                min-width: 30px;
                text-align: center;
            }
        
            .category-percentage {
                color: var(--gray);
                font-size: 0.875rem;
                font-weight: 500;
                min-width: 40px;
                text-align: right;
            }
        
            /* Sales Chart */
            .chart-container {
                margin-top: 1rem;
                height: 300px;
            }
        
            /* Quick Actions */
            .quick-actions {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1rem;
                margin-top: 1rem;
            }
        
            .action-card {
                background: linear-gradient(135deg, var(--primary), var(--primary-dark));
                color: white;
                border-radius: 12px;
                padding: 1.5rem;
                text-decoration: none;
                transition: all 0.3s;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 1rem;
            }
        
            .action-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px rgba(42, 107, 60, 0.3);
                color: white;
                text-decoration: none;
            }
        
            .action-icon {
                width: 50px;
                height: 50px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.25rem;
            }
        
            .action-text {
                font-weight: 600;
            }
        
            /* Empty States */
            .empty-state {
                text-align: center;
                padding: 2rem;
                color: var(--gray);
            }
        
            .empty-state i {
                font-size: 2rem;
                margin-bottom: 1rem;
                color: var(--light-gray);
            }
        
            /* Responsive Design */
            @media (max-width: 1024px) {
                .dashboard-grid {
                    grid-template-columns: 1fr;
                }
                .full-width {
                    grid-column: span 1;
                }
            }
        
            @media (max-width: 768px) {
                .sidebar {
                    width: 70px;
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
                .stats-grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }
        
            @media (max-width: 576px) {
                .stats-grid {
                    grid-template-columns: 1fr;
                }
                .main-content {
                    padding: 1rem;
                }
            }
        </style>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Create monthly sales chart
                <?php if (!empty($monthly_sales)): ?>
                    const ctx = document.getElementById('salesChart')?.getContext('2d');
                    if (ctx) {
                        new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: [<?php echo implode(',', array_map(function ($item) {
                                    return '"' . date('M Y', strtotime($item['month'] . '-01')) . '"'; }, $monthly_sales)); ?>],
                                datasets: [{
                                    label: 'Total Sales (XAF)',
                                    data: [<?php echo implode(',', array_map(function ($item) {
                                        return $item['total_sales']; }, $monthly_sales)); ?>],
                                    borderColor: '#2a6b3c',
                                    backgroundColor: 'rgba(42, 107, 60, 0.1)',
                                    tension: 0.4,
                                    fill: true
                                }, {
                                    label: 'Order Count',
                                    data: [<?php echo implode(',', array_map(function ($item) {
                                        return $item['order_count']; }, $monthly_sales)); ?>],
                                    borderColor: '#d4af37',
                                    backgroundColor: 'rgba(212, 175, 55, 0.1)',
                                    tension: 0.4,
                                    fill: true,
                                    yAxisID: 'y1'
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'top',
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        title: {
                                            display: true,
                                            text: 'Sales (XAF)'
                                        }
                                    },
                                    y1: {
                                        position: 'right',
                                        beginAtZero: true,
                                        title: {
                                            display: true,
                                            text: 'Order Count'
                                        },
                                        grid: {
                                            drawOnChartArea: false
                                        }
                                    }
                                }
                            }
                        });
                    }
                <?php endif; ?>
            
                // Animate statistics
                setTimeout(() => {
                    const statNumbers = document.querySelectorAll('.stat-number');
                    statNumbers.forEach(stat => {
                        const originalText = stat.textContent;
                        let targetValue = parseFloat(originalText.replace(/[^0-9.-]/g, ''));
                        if (!isNaN(targetValue)) {
                            animateValue(stat, targetValue);
                        }
                    });
                }, 500);
            });
        
            function animateValue(element, target) {
                let current = 0;
                const increment = target / 60;
                const interval = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        element.textContent = element.textContent.replace(/[0-9,]/g, '') + Math.floor(target).toLocaleString();
                        clearInterval(interval);
                    } else {
                        element.textContent = element.textContent.replace(/[0-9,]/g, '') + Math.floor(current).toLocaleString();
                    }
                }, 20);
            }
        </script>
    </head>
    <body>
        <!-- Sidebar -->
        <?php include "inc/sidebar.php"; ?>
        <script type="text/javascript">
            var active = document.querySelector("#dashboard");
            if (active) active.classList.add("active");
        </script>

        <!-- Main Content -->
        <div class="main-content">
            <div class="admin-header">
                <div>
                    <h1 class="admin-title">Dashboard</h1>
                    <p class="welcome-text">Welcome back, <?php echo $_SESSION["username"]; ?>! Here's your farm's performance overview.</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION["username"], 0, 1)); ?>
                    </div>
                    <div>
                        <div class="fw-bold"><?php echo $_SESSION["username"]; ?></div>
                        <small class="text-muted">Administrator</small>
                    </div>
                </div>
            </div>
        
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon animals">
                        <i class="fas fa-paw"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $total_animals; ?></div>
                        <div class="stat-label">Total Animals</div>
                    </div>
                </div>
            
                <div class="stat-card">
                    <div class="stat-icon orders">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $total_orders; ?></div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                </div>
            
                <div class="stat-card">
                    <div class="stat-icon revenue">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">XAF <?php echo number_format($total_revenue, 0, '.', ','); ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                </div>
            
                <div class="stat-card">
                    <div class="stat-icon pending">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $pending_orders; ?></div>
                        <div class="stat-label">Pending Orders</div>
                    </div>
                </div>
            </div>
        
            <!-- Main Dashboard Grid -->
            <div class="dashboard-grid">
                <!-- Recent Orders -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Orders</h3>
                        <a href="manage_customers.php" class="view-all">
                            View All <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                
                    <?php if (!empty($recent_orders)) { ?>
                            <div class="recent-orders">
                                <?php foreach ($recent_orders as $order) { ?>
                                    <div class="order-item">
                                        <div class="order-info">
                                            <div class="order-customer"><?php echo htmlspecialchars($order['fullname']); ?></div>
                                            <div class="order-details">
                                                <?php echo htmlspecialchars($order['pet_name']); ?> • 
                                                <?php echo date('M d, Y', strtotime($order['order_date'])); ?>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="order-price">XAF <?php echo number_format($order['pet_price'], 0, '.', ','); ?></div>
                                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                    <?php } else { ?>
                            <div class="empty-state">
                                <i class="fas fa-shopping-cart"></i>
                                <h4>No Orders Yet</h4>
                                <p>Orders will appear here once customers make purchases.</p>
                            </div>
                    <?php } ?>
                </div>
            
                <!-- Popular Pets -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3 class="card-title">Most Popular Pets</h3>
                        <a href="manage_articles.php" class="view-all">
                            View All <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                
                    <?php if (!empty($popular_pets)) { ?>
                            <div class="popular-pets">
                                <?php foreach ($popular_pets as $pet) { ?>
                                    <div class="pet-item">
                                        <div class="pet-name"><?php echo htmlspecialchars($pet['pet_name']); ?></div>
                                        <div class="pet-stats">
                                            <div class="pet-count"><?php echo $pet['order_count']; ?> orders</div>
                                            <div class="pet-sales">XAF <?php echo number_format($pet['total_sales'], 0, '.', ','); ?></div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                    <?php } else { ?>
                            <div class="empty-state">
                                <i class="fas fa-chart-line"></i>
                                <h4>No Sales Data</h4>
                                <p>Popularity data will appear after orders are placed.</p>
                            </div>
                    <?php } ?>
                </div>
            
                <!-- Sales Chart -->
                <?php if (!empty($monthly_sales)): ?>
                    <div class="dashboard-card full-width">
                        <div class="card-header">
                            <h3 class="card-title">Sales Overview</h3>
                            <span class="text-muted">Last 6 months</span>
                        </div>
                        <div class="chart-container">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                <?php endif; ?>
            
                <!-- Recent Animals -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Additions</h3>
                        <a href="manage_articles.php" class="view-all">
                            View All <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                
                    <?php if (!empty($recent_animals)) { ?>
                            <div class="recent-animals">
                                <?php foreach ($recent_animals as $animal) {
                                    $category_name = "Unknown";
                                    if ($categories != 0) {
                                        foreach ($categories as $cat) {
                                            if ($cat['id'] == $animal['category']) {
                                                $category_name = $cat['category_name'];
                                                break;
                                            }
                                        }
                                    }
                                    ?>
                                    <div class="animal-item">
                                        <div>
                                            <?php if (!empty($animal['img'])) { ?>
                                                    <img src="<?= $animal['img'] ?>" alt="<?= $animal['article_name'] ?>" class="animal-image">
                                            <?php } else { ?>
                                                    <div class="no-image-small">No Image</div>
                                            <?php } ?>
                                        </div>
                                        <div class="animal-info">
                                            <div class="animal-name"><?= $animal['article_name'] ?></div>
                                            <div class="animal-price">XAF <?= number_format($animal['price'], 0, '.', ',') ?></div>
                                        </div>
                                        <span class="animal-category"><?= $category_name ?></span>
                                    </div>
                                <?php } ?>
                            </div>
                    <?php } else { ?>
                            <div class="empty-state">
                                <i class="fas fa-box-open"></i>
                                <h4>No Animals Yet</h4>
                                <p>Start by adding your first animal to the farm.</p>
                            </div>
                    <?php } ?>
                </div>
            
                <!-- Category Distribution -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3 class="card-title">Category Distribution</h3>
                        <a href="manage_categories.php" class="view-all">
                            View All <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                
                    <?php if (!empty($category_distribution)) { ?>
                            <div class="category-distribution">
                                <?php foreach ($category_distribution as $category) { ?>
                                    <div class="category-item">
                                        <span class="category-name"><?= $category['name'] ?></span>
                                        <div class="category-stats">
                                            <span class="category-count"><?= $category['count'] ?></span>
                                            <span class="category-percentage"><?= $category['percentage'] ?>%</span>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                    <?php } else { ?>
                            <div class="empty-state">
                                <i class="fas fa-tags"></i>
                                <h4>No Categories</h4>
                                <p>Create categories to organize your animals.</p>
                            </div>
                    <?php } ?>
                </div>
            </div>
        
            <!-- Quick Actions -->
            <div class="quick-actions">
                <a href="add_new_article.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="action-text">Add New Animal</div>
                </a>
            
                <a href="manage_articles.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="action-text">Manage Animals</div>
                </a>
            
                <a href="manage_customers.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="action-text">Manage Orders</div>
                </a>
            
                <a href="main_page.php" class="action-card" target="_blank">
                    <div class="action-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="action-text">View Website</div>
                </a>
            </div>
        </div>

        <script src="javascript/all.min.js"></script>
        <script src="javascript/bootstrap.bundle.min.js"></script>
    </body>
    </html>
<?php } else {
    header("Location: login.php");
}
?>
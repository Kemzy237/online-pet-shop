<?php
session_name("admin");
session_start();
if (isset($_SESSION["username"]) && isset($_SESSION["id"])) {
    include "Db-connection.php";

    // Handle status update
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
        $order_id = $_POST['order_id'];
        $new_status = $_POST['status'];

        try {
            $stmt = $conn->prepare("UPDATE customers SET status = :status WHERE id = :id");
            $stmt->execute(['status' => $new_status, 'id' => $order_id]);
            $success_message = "Order status updated successfully!";
        } catch (PDOException $e) {
            $error_message = "Error updating status: " . $e->getMessage();
        }
    }

    // Handle bulk status update
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bulk_update'])) {
        $selected_orders = isset($_POST['selected_orders']) ? $_POST['selected_orders'] : [];
        $bulk_status = $_POST['bulk_status'];

        if (!empty($selected_orders)) {
            try {
                $placeholders = str_repeat('?,', count($selected_orders) - 1) . '?';
                $stmt = $conn->prepare("UPDATE customers SET status = ? WHERE id IN ($placeholders)");
                $params = array_merge([$bulk_status], $selected_orders);
                $stmt->execute($params);
                $success_message = count($selected_orders) . " orders updated successfully!";
            } catch (PDOException $e) {
                $error_message = "Error updating orders: " . $e->getMessage();
            }
        }
    }

    // Handle order deletion
    if (isset($_GET['delete'])) {
        $order_id = $_GET['delete'];
        try {
            // Get order details for confirmation message
            $stmt = $conn->prepare("SELECT fullname, pet_name FROM customers WHERE id = ?");
            $stmt->execute([$order_id]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);

            $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
            $stmt->execute([$order_id]);
            $success_message = "Order #" . $order_id . " from " . $order['fullname'] . " has been deleted.";
        } catch (PDOException $e) {
            $error_message = "Error deleting order: " . $e->getMessage();
        }
    }

    // Get filter parameters
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $status_filter = isset($_GET['status']) ? $_GET['status'] : '';
    $date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
    $date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';

    // Build the query
    $query = "SELECT c.*, p.img as pet_img, p.article_name as original_pet_name 
              FROM customers c 
              LEFT JOIN articles p ON c.pet_id = p.id 
              WHERE 1=1";
    $params = [];

    if (!empty($search)) {
        $query .= " AND (c.fullname LIKE :search OR c.email LIKE :search OR c.phone LIKE :search OR c.pet_name LIKE :search)";
        $params['search'] = "%$search%";
    }

    if (!empty($status_filter)) {
        $query .= " AND c.status = :status";
        $params['status'] = $status_filter;
    }

    if (!empty($date_from)) {
        $query .= " AND DATE(c.order_date) >= :date_from";
        $params['date_from'] = $date_from;
    }

    if (!empty($date_to)) {
        $query .= " AND DATE(c.order_date) <= :date_to";
        $params['date_to'] = $date_to;
    }

    $query .= " ORDER BY c.order_date DESC";

    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get statistics
    $stats_query = "SELECT 
                        COUNT(*) as total_orders,
                        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                        SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_count,
                        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count,
                        SUM(pet_price) as total_revenue
                    FROM customers 
                    WHERE status != 'cancelled'";
    $stats_stmt = $conn->query($stats_query);
    $stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Customers - Kevine Pet Shop</title>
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

            .nav-link:hover,
            .nav-link.active {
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

            /* Stats Cards */
            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1.5rem;
                margin-bottom: 2rem;
            }

            .stat-card {
                background: white;
                border-radius: 12px;
                padding: 1.5rem;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
                transition: transform 0.3s;
            }

            .stat-card:hover {
                transform: translateY(-5px);
            }

            .stat-title {
                color: var(--gray);
                font-size: 0.875rem;
                text-transform: uppercase;
                letter-spacing: 1px;
                margin-bottom: 0.5rem;
            }

            .stat-value {
                font-size: 2rem;
                font-weight: 700;
                color: var(--primary);
            }

            .stat-icon {
                float: right;
                font-size: 2rem;
                color: var(--light-gray);
            }

            /* Search and Filter Section */
            .filter-section {
                background-color: white;
                border-radius: 12px;
                padding: 1.5rem;
                margin-bottom: 2rem;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            }

            .filter-form {
                display: flex;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .filter-group {
                flex: 1;
                min-width: 200px;
            }

            .form-control,
            .form-select {
                border: 1px solid var(--light-gray);
                border-radius: 8px;
                padding: 0.75rem;
                transition: all 0.3s;
            }

            .form-control:focus,
            .form-select:focus {
                border-color: var(--primary);
                box-shadow: 0 0 0 0.2rem rgba(42, 107, 60, 0.15);
            }

            /* Customers Table */
            .customers-container {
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
                flex-wrap: wrap;
                gap: 1rem;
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

            .bulk-actions {
                display: flex;
                gap: 0.5rem;
                align-items: center;
            }

            .btn-primary-custom {
                background-color: var(--primary);
                border-color: var(--primary);
                color: white;
                padding: 0.5rem 1rem;
                border-radius: 6px;
                text-decoration: none;
                transition: all 0.3s;
                font-size: 0.875rem;
                border: none;
            }

            .btn-primary-custom:hover {
                background-color: var(--primary-dark);
                transform: translateY(-2px);
            }

            .btn-secondary-custom {
                background-color: var(--gray);
                border-color: var(--gray);
                color: white;
                padding: 0.5rem 1rem;
                border-radius: 6px;
                text-decoration: none;
                transition: all 0.3s;
                font-size: 0.875rem;
                border: none;
            }

            .btn-danger-custom {
                background-color: #dc3545;
                border-color: #dc3545;
                color: white;
                padding: 0.5rem 1rem;
                border-radius: 6px;
                text-decoration: none;
                transition: all 0.3s;
                font-size: 0.875rem;
            }

            .btn-danger-custom:hover {
                background-color: #c82333;
                transform: translateY(-2px);
                color: white;
            }

            .customers-table {
                width: 100%;
                border-radius: 8px;
                overflow: hidden;
            }

            .customers-table thead {
                background: linear-gradient(135deg, var(--primary), var(--primary-dark));
                color: white;
            }

            .customers-table th {
                border: none;
                padding: 1rem;
                font-weight: 600;
            }

            .customers-table td {
                padding: 1rem;
                vertical-align: middle;
                border-color: var(--light-gray);
            }

            .customers-table tbody tr {
                transition: all 0.3s;
            }

            .customers-table tbody tr:hover {
                background-color: rgba(42, 107, 60, 0.05);
            }

            .status-badge {
                display: inline-block;
                padding: 0.25rem 0.75rem;
                border-radius: 50px;
                font-size: 0.75rem;
                font-weight: 600;
            }

            .status-pending {
                background-color: #fff3cd;
                color: #856404;
            }

            .status-confirmed {
                background-color: #d1ecf1;
                color: #0c5460;
            }

            .status-completed {
                background-color: #d4edda;
                color: #155724;
            }

            .status-cancelled {
                background-color: #f8d7da;
                color: #721c24;
            }

            .action-buttons {
                display: flex;
                gap: 0.5rem;
            }

            .btn-view {
                background-color: var(--secondary);
                color: white;
                padding: 0.5rem;
                border-radius: 6px;
                text-decoration: none;
                font-size: 0.75rem;
                display: inline-flex;
                align-items: center;
                gap: 0.25rem;
            }

            .btn-view:hover {
                background-color: #c19b2a;
                color: white;
            }

            .btn-edit-status {
                background-color: var(--primary);
                color: white;
                padding: 0.5rem;
                border-radius: 6px;
                text-decoration: none;
                font-size: 0.75rem;
                cursor: pointer;
            }

            .pet-thumb {
                width: 50px;
                height: 50px;
                object-fit: cover;
                border-radius: 8px;
            }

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

            /* Modal */
            .modal-content {
                border-radius: 12px;
            }

            .modal-header {
                background: linear-gradient(135deg, var(--primary), var(--primary-dark));
                color: white;
                border-radius: 12px 12px 0 0;
            }

            .alert-notification {
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 1100;
                min-width: 300px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                animation: slideIn 0.3s ease;
            }

            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }

                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }

            .checkbox-col {
                width: 40px;
                text-align: center;
            }

            @media (max-width: 768px) {
                .sidebar {
                    width: 70px;
                }

                .sidebar-brand span,
                .nav-link span {
                    display: none;
                }

                .main-content {
                    margin-left: 70px;
                }

                .stats-grid {
                    grid-template-columns: repeat(2, 1fr);
                }

                .customers-table {
                    font-size: 0.875rem;
                }

                .action-buttons {
                    flex-direction: column;
                }
            }
        </style>
    </head>

    <body>
        <!-- Sidebar -->
        <?php include "inc/sidebar.php"; ?>
        <script type="text/javascript">
            var active = document.querySelector("#manage_customers");
            if (active) active.classList.add("active");
        </script>

        <!-- Main Content -->
        <div class="main-content">
            <div class="admin-header">
                <h1 class="admin-title">Manage Customers & Orders</h1>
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
                    <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                    <div class="stat-title">Total Orders</div>
                    <div class="stat-value"><?php echo $stats['total_orders'] ?? 0; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-clock"></i></div>
                    <div class="stat-title">Pending</div>
                    <div class="stat-value"><?php echo $stats['pending_count'] ?? 0; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-title">Confirmed</div>
                    <div class="stat-value"><?php echo $stats['confirmed_count'] ?? 0; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                    <div class="stat-title">Total Revenue</div>
                    <div class="stat-value">XAF <?php echo number_format($stats['total_revenue'] ?? 0, 0, '.', ','); ?>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <form method="GET" class="filter-form" id="filterForm">
                    <div class="filter-group">
                        <input type="text" name="search" class="form-control"
                            placeholder="Search by name, email, phone, or pet..."
                            value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="filter-group">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending
                            </option>
                            <option value="confirmed" <?php echo $status_filter == 'confirmed' ? 'selected' : ''; ?>>Confirmed
                            </option>
                            <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed
                            </option>
                            <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled
                            </option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <input type="date" name="date_from" class="form-control" placeholder="From Date"
                            value="<?php echo htmlspecialchars($date_from); ?>">
                    </div>
                    <div class="filter-group">
                        <input type="date" name="date_to" class="form-control" placeholder="To Date"
                            value="<?php echo htmlspecialchars($date_to); ?>">
                    </div>
                    <div class="filter-group">
                        <button type="submit" class="btn-primary-custom">Apply Filters</button>
                        <a href="manage_customers.php" class="btn-secondary-custom">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Customers Table -->
            <div class="customers-container">
                <div class="section-title">
                    <span>Customer Orders</span>
                    <div class="bulk-actions">
                        <form method="POST" id="bulkForm" style="display: flex; gap: 0.5rem;">
                            <select name="bulk_status" class="form-select" style="width: auto;">
                                <option value="">Bulk Update Status</option>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <button type="submit" name="bulk_update" class="btn-primary-custom">Apply to Selected</button>
                        </form>
                    </div>
                </div>

                <?php if (count($customers) > 0): ?>
                    <div class="table-responsive">
                        <form method="POST" id="ordersForm">
                            <table class="table table-bordered customers-table">
                                <thead>
                                    <tr>
                                        <th class="checkbox-col">
                                            <input type="checkbox" id="selectAll">
                                        </th>
                                        <th>ID</th>
                                        <th>Customer</th>
                                        <th>Pet</th>
                                        <th>Price</th>
                                        <th>Order Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($customers as $customer): ?>
                                        <tr>
                                            <td class="checkbox-col">
                                                <input type="checkbox" name="selected_orders[]"
                                                    value="<?php echo $customer['id']; ?>" class="order-checkbox">
                                            </td>
                                            <td>#<?php echo $customer['id']; ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($customer['fullname']); ?></strong><br>
                                                <small
                                                    class="text-muted"><?php echo htmlspecialchars($customer['email']); ?></small><br>
                                                <small><i class="fas fa-phone"></i>
                                                    <?php echo htmlspecialchars($customer['phone']); ?></small>
                                            </td>
                                            <td>
                                                <?php if (!empty($customer['pet_img'])): ?>
                                                    <img src="<?php echo htmlspecialchars($customer['pet_img']); ?>" class="pet-thumb"
                                                        alt="Pet">
                                                <?php endif; ?>
                                                <div class="mt-1">
                                                    <strong><?php echo htmlspecialchars($customer['pet_name']); ?></strong>
                                                </div>
                                            </td>
                                            <td class="price">XAF <?php echo number_format($customer['pet_price'], 0, '.', ','); ?>
                                            </td>
                                            <td>
                                                <?php echo date('M d, Y', strtotime($customer['order_date'])); ?><br>
                                                <small
                                                    class="text-muted"><?php echo date('h:i A', strtotime($customer['order_date'])); ?></small>
                                            </td>
                                            <td>
                                                <span class="status-badge status-<?php echo $customer['status']; ?>">
                                                    <?php echo ucfirst($customer['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button type="button" class="btn-view"
                                                        onclick="viewOrderDetails(<?php echo $customer['id']; ?>, '<?php echo addslashes($customer['fullname']); ?>', '<?php echo addslashes($customer['email']); ?>', '<?php echo addslashes($customer['phone']); ?>', '<?php echo addslashes($customer['address']); ?>', '<?php echo addslashes($customer['pet_name']); ?>', '<?php echo $customer['pet_price']; ?>', '<?php echo addslashes($customer['notes']); ?>', '<?php echo $customer['order_date']; ?>')">
                                                        <i class="fas fa-eye"></i> View
                                                    </button>
                                                    <button type="button" class="btn-edit-status"
                                                        onclick="editStatus(<?php echo $customer['id']; ?>, '<?php echo $customer['status']; ?>')">
                                                        <i class="fas fa-edit"></i> Status
                                                    </button>
                                                    <a href="manage_customers.php?delete=<?php echo $customer['id']; ?>"
                                                        class="btn-danger-custom"
                                                        onclick="return confirm('Are you sure you want to delete this order? This action cannot be undone.')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <h3>No Orders Found</h3>
                        <p>No customer orders match your search criteria.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- View Order Modal -->
        <div class="modal fade" id="viewOrderModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Order Details</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="orderDetailsContent">
                        <!-- Dynamic content will be loaded here -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-secondary-custom" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Status Modal -->
        <div class="modal fade" id="editStatusModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Update Order Status</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST">
                        <div class="modal-body">
                            <input type="hidden" name="order_id" id="status_order_id">
                            <div class="mb-3">
                                <label for="status" class="form-label">Order Status</label>
                                <select name="status" id="status_select" class="form-select" required>
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-secondary-custom" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="update_status" class="btn-primary-custom">Update Status</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show alert-notification">
                <strong><i class="fas fa-check-circle"></i> Success!</strong> <?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show alert-notification">
                <strong><i class="fas fa-exclamation-circle"></i> Error!</strong> <?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <script src="javascript/all.min.js"></script>
        <script src="javascript/bootstrap.bundle.min.js"></script>
        <script>
            // Select all checkbox functionality
            document.getElementById('selectAll')?.addEventListener('change', function () {
                const checkboxes = document.querySelectorAll('.order-checkbox');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });

            // View order details
            function viewOrderDetails(id, fullname, email, phone, address, petName, petPrice, notes, orderDate) {
                const content = `
                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-user"></i> Customer Information</h5>
                        <p><strong>Name:</strong> ${fullname}</p>
                        <p><strong>Email:</strong> ${email}</p>
                        <p><strong>Phone:</strong> ${phone}</p>
                        <p><strong>Address:</strong> ${address || 'Not provided'}</p>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-paw"></i> Pet Information</h5>
                        <p><strong>Pet:</strong> ${petName}</p>
                        <p><strong>Price:</strong> XAF ${new Intl.NumberFormat().format(petPrice)}</p>
                        <p><strong>Order ID:</strong> #${id}</p>
                        <p><strong>Order Date:</strong> ${new Date(orderDate).toLocaleString()}</p>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <h5><i class="fas fa-sticky-note"></i> Additional Notes</h5>
                        <p>${notes || 'No additional notes provided.'}</p>
                    </div>
                </div>
            `;
                document.getElementById('orderDetailsContent').innerHTML = content;
                new bootstrap.Modal(document.getElementById('viewOrderModal')).show();
            }

            // Edit status
            function editStatus(orderId, currentStatus) {
                document.getElementById('status_order_id').value = orderId;
                document.getElementById('status_select').value = currentStatus;
                new bootstrap.Modal(document.getElementById('editStatusModal')).show();
            }

            // Auto-dismiss alerts after 5 seconds
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert-notification');
                alerts.forEach(alert => {
                    if (alert.parentNode) {
                        alert.parentNode.removeChild(alert);
                    }
                });
            }, 5000);

            // Form submission for bulk update
            document.getElementById('bulkForm')?.addEventListener('submit', function (e) {
                const selected = document.querySelectorAll('.order-checkbox:checked');
                if (selected.length === 0) {
                    e.preventDefault();
                    alert('Please select at least one order to update.');
                    return false;
                }

                const bulkStatus = document.querySelector('select[name="bulk_status"]').value;
                if (!bulkStatus) {
                    e.preventDefault();
                    alert('Please select a status to apply.');
                    return false;
                }

                // Add selected orders to form
                const form = this;
                selected.forEach(checkbox => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'selected_orders[]';
                    input.value = checkbox.value;
                    form.appendChild(input);
                });
            });
        </script>
    </body>

    </html>
<?php } else {
    header("Location: login.php");
    exit();
}
?>
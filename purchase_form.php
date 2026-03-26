<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// SMTP credentials — replace with your Gmail address and App Password
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USERNAME', 'kemzywil@gmail.com');   // <-- change this
define('SMTP_PASSWORD', 'xdkv nfpz snpy odrl');       // <-- change this (Google App Password, not your login password)
define('SMTP_PORT', 587);
define('ADMIN_EMAIL', 'kemzywil@gmail.com');
session_name("user");
session_start();
include "Db-connection.php";
include "app/model/articles.php"; // You'll need to create this

// Get pet details from URL
$pet_id = isset($_GET['pet_id']) ? intval($_GET['pet_id']) : 0;
$pet = null;

if ($pet_id > 0) {
    // Function to get pet by ID
    $stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$pet_id]);
    $pet = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$pet) {
    header("Location: main_page.php");
    exit();
}

// Handle form submission
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname  = $_POST['fullname'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $address   = $_POST['address'];
    $notes     = $_POST['notes'];
    $pet_id    = intval($_POST['pet_id']);
    $pet_name  = $_POST['pet_name'];
    $pet_price = intval($_POST['pet_price']);

    // Insert into database
    $insert_sql = "INSERT INTO customers (fullname, email, phone, address, pet_id, pet_name, pet_price, notes, status) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
    $stmt = $conn->prepare($insert_sql);

    if ($stmt->execute([$fullname, $email, $phone, $address, $pet_id, $pet_name, $pet_price, $notes])) {
        $customer_id = $conn->lastInsertId();

        // --- PHPMailer setup ---
        

        /**
         * Returns a configured PHPMailer instance ready to send.
         */
        function createMailer(): PHPMailer {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USERNAME;
            $mail->Password   = SMTP_PASSWORD;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = SMTP_PORT;
            $mail->CharSet    = 'UTF-8';
            $mail->isHTML(true);
            return $mail;
        }

        // Build admin email body
        $admin_body = "
        <html>
        <head>
            <title>New Pet Purchase Order</title>
            <style>
                body { font-family: Arial, sans-serif; }
                .order-details { background: #f5f5f5; padding: 20px; border-radius: 10px; }
                .pet-image { max-width: 300px; border-radius: 10px; }
                .header { background: #2a6b3c; color: white; padding: 10px 20px; border-radius: 10px; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h2>New Pet Purchase Order</h2>
            </div>
            <div class='order-details'>
                <h3>Customer Information:</h3>
                <p><strong>Name:</strong> $fullname</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Phone:</strong> $phone</p>
                <p><strong>Address:</strong> $address</p>
                
                <h3>Pet Information:</h3>
                <p><strong>Pet Name:</strong> $pet_name</p>
                <p><strong>Price:</strong> XAF " . number_format($pet_price, 0, '.', ',') . "</p>
                <p><strong>Pet ID:</strong> #$pet_id</p>";

        if (!empty($pet['img'])) {
            $admin_body .= "<p><strong>Pet Image:</strong><br><img src='" . $pet['img'] . "' class='pet-image' alt='$pet_name'></p>";
        }

        $admin_body .= "<h3>Additional Notes:</h3>
                <p>$notes</p>
                <p><strong>Order Date:</strong> " . date('Y-m-d H:i:s') . "</p>
                <p><strong>Order ID:</strong> #$customer_id</p>
            </div>
            <p>Please contact the customer to confirm the order.</p>
        </body>
        </html>";

        // Build customer confirmation email body
        $customer_body = "
        <html>
        <head>
            <title>Order Confirmation</title>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; }
                .header { background: #2a6b3c; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .footer { background: #333; color: white; padding: 10px; text-align: center; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Thank You for Your Purchase!</h2>
                </div>
                <div class='content'>
                    <p>Dear $fullname,</p>
                    <p>Thank you for your interest in adopting <strong>$pet_name</strong> from Kevine Pet Shop!</p>
                    <p>We have received your order request and will contact you within 24 hours to confirm the details and arrange delivery/pickup.</p>
                    
                    <h3>Order Summary:</h3>
                    <p><strong>Pet:</strong> $pet_name</p>
                    <p><strong>Price:</strong> XAF " . number_format($pet_price, 0, '.', ',') . "</p>
                    <p><strong>Order ID:</strong> #$customer_id</p>
                    
                    <h3>Contact Information:</h3>
                    <p>Phone: +237 684 357 951</p>
                    <p>Email: kevine@gmail.com</p>
                    
                    <p>If you have any questions, please don't hesitate to contact us.</p>
                    <p>Best regards,<br>Kevine Pet Shop Team</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date("Y") . " Kevine Pet Shop. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>";

        try {
            // Send email to admin
            $mail = createMailer();
            $mail->setFrom(SMTP_USERNAME, 'Kevine Pet Shop');
            $mail->addAddress(ADMIN_EMAIL);
            $mail->addReplyTo($email, $fullname);
            $mail->Subject = "New Pet Purchase Order - " . $pet_name;
            $mail->Body    = $admin_body;
            $mail->send();

            // Send confirmation email to customer
            $mail = createMailer();
            $mail->setFrom(SMTP_USERNAME, 'Kevine Pet Shop');
            $mail->addAddress($email, $fullname);
            $mail->Subject = "Order Confirmation - Kevine Pet Shop";
            $mail->Body    = $customer_body;
            $mail->send();

            

            $message = "Thank you! Your order has been placed successfully. We will contact you shortly to confirm the details.";

            // Redirect after 3 seconds
            echo "<script>
                    setTimeout(function() {
                        window.location.href = 'main_page.php?status=success';
                    }, 3000);
                  </script>";

        } catch (Exception $e) {
            $error = "There was an issue sending the email. Please try again or contact us directly.";
            // Uncomment the line below during development to see the exact error:
            // $error .= " (Details: " . $e->getMessage() . ")";
        }
    } else {
        $error = "Database error: " . implode(", ", $stmt->errorInfo());
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Pet - Kevine Pet Shop</title>
    <link rel="stylesheet" href="css/all.min.css">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --primary: #2a6b3c;
            --primary-dark: #1e4d2a;
            --secondary: #d4af37;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #6c757d;
            --light-gray: #e9ecef;
        }
        
        .navbar {
            background-color: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary) !important;
        }
        
        .navbar-nav .nav-link {
            color: var(--dark) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: color 0.3s;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--primary) !important;
        }
        
        .navbar-toggler {
            border: none;
            padding: 0.25rem 0.5rem;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
        }
        .purchase-form-container {
            max-width: 800px;
            margin: 120px auto 60px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .pet-summary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .pet-summary img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid var(--secondary);
            margin-bottom: 20px;
        }

        .pet-summary h3 {
            margin-bottom: 10px;
        }

        .pet-price {
            font-size: 28px;
            font-weight: bold;
            color: var(--secondary);
            margin-top: 10px;
        }

        .form-section {
            padding: 30px;
        }

        .form-section h2 {
            color: var(--primary);
            margin-bottom: 25px;
            font-size: 24px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 12px 15px;
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(42, 107, 60, 0.25);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 14px 30px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 50px;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(42, 107, 60, 0.3);
        }

        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .footer {
            background-color: var(--dark);
            color: white;
            padding: 3rem 0 1.5rem;
            /* position: relative;
            z-index: 1; */
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer-section h3 {
            color: var(--secondary);
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        
        .footer-section p, .footer-section a {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 0.5rem;
            display: block;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-section a:hover {
            color: white;
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background-color: var(--primary);
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .purchase-form-container {
                margin: 100px 20px 40px;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="main_page.php">
                <i class="fas fa-paw me-2"></i>Kevine Pet Shop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="main_page.php#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="main_page.php#products">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="main_page.php#about">About Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="purchase-form-container">
            <!-- Pet Summary -->
            <div class="pet-summary">
                <?php if (!empty($pet['img'])): ?>
                    <img src="<?= htmlspecialchars($pet['img']) ?>" alt="<?= htmlspecialchars($pet['article_name']) ?>">
                <?php else: ?>
                    <img src="img/no_image.jpeg" alt="Pet">
                <?php endif; ?>
                <h3><?= htmlspecialchars($pet['article_name']) ?></h3>
                <p><?= htmlspecialchars($pet['description']) ?></p>
                <div class="pet-price">XAF <?= number_format($pet['price'], 0, '.', ',') ?></div>
            </div>

            <!-- Form Section -->
            <div class="form-section">
                <h2><i class="fas fa-pencil-alt me-2"></i>Complete Your Purchase</h2>

                <?php if ($message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i><?= $message ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" name="pet_id" value="<?= $pet['id'] ?>">
                    <input type="hidden" name="pet_name" value="<?= htmlspecialchars($pet['article_name']) ?>">
                    <input type="hidden" name="pet_price" value="<?= $pet['price'] ?>">

                    <div class="mb-3">
                        <label for="fullname" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="fullname" name="fullname" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number *</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Delivery Address *</label>
                        <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label">Additional Notes (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"
                            placeholder="Any special requests or questions?"></textarea>
                    </div>

                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-shopping-cart me-2"></i>Complete Purchase
                    </button>
                </form>

                <div class="mt-4 text-center">
                    <p class="text-muted small">
                        <i class="fas fa-lock me-1"></i> Your information is secure and will only be used to process
                        your order.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Kevine Pet Shop</h3>
                    <p>Raising healthy, happy animals with care and dedication since 2012.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="main_page.php#home">Home</a>
                    <a href="main_page.php#products">Products</a>
                    <a href="main_page.php#about">About Us</a>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-map-marker-alt me-2"></i> Douala, Cameroon</p>
                    <p><i class="fas fa-phone me-2"></i> +237 684 357 951</p>
                    <p><i class="fas fa-envelope me-2"></i> kevine@gmail.com</p>
                </div>
            </div>
            <div class="copyright">
                &copy; <?php echo date("Y"); ?> Kevine Pet Shop. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="javascript/all.min.js"></script>
    <script src="javascript/bootstrap.bundle.min.js"></script>
</body>

</html>
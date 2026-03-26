<?php
    session_name("user");
    session_start();
    include "Db-connection.php";
    include "app/model/articles.php";
    include "app/model/category.php";
    $categories = get_all_categories($conn);
    if(isset($_GET['id'])){
        $id = $_GET["id"];
        $articles = get_articles_by_category($conn, $id);
    }else{
        $articles = get_all_articles($conn);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>David Family Farm | Premium Quality Animals</title>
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
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--dark);
            overflow-x: hidden;
        }
        
        /* Navigation */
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
        
        /* Hero Section */
        .hero {
            position: relative;
            height: 100vh;
            min-height: 650px;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .carousel-item {
            height: 100vh;
            min-height: 650px;
        }

        .carousel-item img {
            object-fit: cover;
            width: 100%;
            height: 100%;
            filter: brightness(0.45) contrast(1.05);
        }

        .hero-content {
            position: absolute;
            z-index: 5;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            width: 90%;
            max-width: 950px;
            padding: 1rem;
        }

        .hero-title {
            font-size: 3.8rem;
            font-weight: 800;
            letter-spacing: -1px;
            color: white;
            text-shadow: 0 4px 12px rgba(0,0,0,0.3);
            margin-bottom: 1.2rem;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            color: rgba(255,255,255,0.92);
            margin-bottom: 2rem;
            font-weight: 400;
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary);
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        
        /* Carousel */
        .carousel-item {
            height: 100vh;
        }
        
        .carousel-item img {
            object-fit: cover;
            height: 100%;
            width: 100%;
        }
        
        .carousel-control-prev, .carousel-control-next {
            width: 5%;
        }
        
        .carousel-indicators [data-bs-target] {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin: 0 5px;
        }
        
        /* Section Styling */
        section {
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 3rem;
            text-align: center;
            color: var(--primary);
            position: relative;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--secondary);
            border-radius: 2px;
        }
        
        /* Products Section */
        .products {
            background-color: var(--light);
        }
        
        .category-list {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 3rem;
        }
        
        .category-link {
            margin: 0.25rem;
        }
        
        .category-link a {
            text-decoration: none;
            color: inherit;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        .product-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            background: white;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .product-image {
            height: 220px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        
        .card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        
        .card-title {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.75rem;
        }
        
        .card-text {
            color: var(--gray);
            margin-bottom: 0.5rem;
            flex-grow: 1;
        }
        
        .price {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }
        
        .card-links {
            margin-top: auto;
        }
        
        .purchase-btn {
            display: block;
            width: 100%;
            background: linear-gradient(45deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 0.75rem;
            text-align: center;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .purchase-btn:hover {
            background: linear-gradient(45deg, var(--primary-dark), var(--primary));
            color: white;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(42, 107, 60, 0.3);
        }
        
        /* About Section */
        .about {
            background-color: white;
            min-height: auto;
            padding-bottom: 5rem;
        }
        
        .about-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: start;
        }
        
        .image-holder {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            height: 100%;
        }
        
        .image-holder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .image-holder:hover img {
            transform: scale(1.03);
        }
        
        .info-box h2 {
            color: var(--primary);
            margin-bottom: 1.5rem;
            font-weight: 700;
        }
        
        .info-box p {
            margin-bottom: 1.5rem;
            color: var(--gray);
        }
        
        .contact-img {
            margin: 2rem 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            max-height: 250px;
        }
        
        .contact-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        
        .contact-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        /* Footer */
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
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .about-box {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
        }
        
        @media (max-width: 768px) {
            section {
                padding: 3rem 0;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .hero-title {
                font-size: 2rem;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
            
            .contact-buttons {
                flex-direction: column;
            }
            
            .about {
                padding-bottom: 3rem;
            }
        }
        
        @media (max-width: 576px) {
            .hero-title {
                font-size: 1.75rem;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Utility Classes */
        .text-primary {
            color: var(--primary) !important;
        }
        
        .bg-light {
            background-color: var(--light) !important;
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
        
        /* Ensure proper spacing between sections */
        .spacer {
            height: 0;
            margin: 0;
            padding: 0;
            clear: both;
        }

        .btn-primary-custom {
            background-color: var(--primary);
            border: none;
            padding: 0.9rem 2.5rem;
            font-weight: 600;
            border-radius: 60px;
            transition: 0.25s;
            color: white;
            font-size: 1rem;
            box-shadow: 0 6px 14px rgba(0,0,0,0.2);
        }

        .btn-primary-custom:hover {
            background-color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 12px 22px rgba(0,0,0,0.2);
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded',function(){
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');

            if(status){
              alert(status);
              history.replaceState(null, null, window.location.pathname);
            }
            
            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('navbar-scrolled');
                } else {
                    navbar.classList.remove('navbar-scrolled');
                }
            });
        });
    </script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="login.php">
                <i class="fas fa-paw me-2"></i>Kevine Pet SHop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#products">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
    <div id="heroCarousel" class="carousel slide carousel-fade h-100 w-100" data-bs-ride="carousel">
        <div class="carousel-inner h-100">
            <div class="carousel-item active h-100">
                <img src="https://images.pexels.com/photos/4588065/pexels-photo-4588065.jpeg?auto=compress&cs=tinysrgb&w=1600" class="d-block w-100" alt="Happy puppy">
            </div>
            <div class="carousel-item h-100">
                <img src="https://images.pexels.com/photos/617278/pexels-photo-617278.jpeg?auto=compress&cs=tinysrgb&w=1600" class="d-block w-100" alt="Kitten playing">
            </div>
            <div class="carousel-item h-100">
                <img src="https://images.pexels.com/photos/2853254/pexels-photo-2853254.jpeg?auto=compress&cs=tinysrgb&w=1600" class="d-block w-100" alt="Rabbit & pet shop">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <div class="hero-content">
        <h1 class="hero-title">Where Tails & Smiles Begin</h1>
        <p class="hero-subtitle">Ethically bred puppies, kittens, bunnies & exotic pets — all health certified and socialized for your family.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="#products" class="btn btn-primary-custom"><i class="fas fa-heart me-2"></i>Meet Our Pets</a>
        </div>
    </div>
</section>

    <!-- Products Section -->
    <section class="products" id="products">
        <div class="container">
            <h2 class="section-title">Available Animals</h2>
            
            <!-- Category Filters -->
            <div class="category mb-5">
                <?php if($categories != 0){ ?>
                    <div class="category-list">
                        <a href="main_page.php#products" class="btn btn-outline-primary category-link">All</a>
                        <?php foreach($categories as $category){ ?>
                            <a href="main_page.php?id=<?= $category["id"] ?>#products" class="btn btn-outline-primary category-link"><?= $category["category_name"] ?></a>
                        <?php }?>
                    </div>
                <?php } else {?>
                    <div class="empty-state">
                        <i class="fas fa-tags"></i>
                        <h3>No Categories Available</h3>
                    </div>
                <?php } ?>
            </div>
            
            <!-- Products Grid -->
            <div class="products-grid">
                <?php if($articles != 0){ 
                    foreach($articles as $article){ ?>
                        <div class="product-card">
                            <div class="product-image">
                                <?php if(empty($article['img'])){ ?>
                                    <img src="img/no_image.jpeg" alt="No image available">
                                <?php }else{ ?>
                                    <img src="<?=$article['img']?>" alt="<?=$article['article_name']?>">
                                <?php } ?>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?=$article['article_name']?></h5>
                                <p class="card-text"><?=$article['description']?></p>
                                <div class="price">XAF <?=number_format($article['price'], 0, '.', ',')?></div>
                                <div class="card-links">
                                    <a href="purchase_form.php?pet_id=<?= $article['id'] ?>" class="purchase-btn">
                                        <i class="fas fa-shopping-cart me-2"></i>Purchase Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php }
                }else{ ?>
                    <div class="empty-state w-100">
                        <i class="fas fa-box-open"></i>
                        <h3>No Animals Available</h3>
                        <p>Please check back later for new arrivals.</p>
                    </div>
                <?php  } ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <h2 class="section-title">About Us</h2>
            <div class="about-box">
                <div class="image-holder">
                    <img src="img/bg_img1.jpg" alt="Our farm">
                </div>
                <div class="info-box">
                    <h2>The Heart of Our Homestead</h2>
                    <div class="text">
                        <p>We are a small, family-run pet shop dedicated to raising exceptional, healthy, and highly socialized pets. Our mission is to breed quality animals with a focus on health and ensuring they thrive in their newer homes.</p>
                        <p>With over 8 years of general breeding experience, we shifted our focus exclusively to household pets in 2020 and it is with this experience that we only place our animals in approved homes with adequate living conditions.</p>
                    </div>
                    
                    <h2 class="mt-5">Contact Us</h2>
                    <div class="contact-img">
                        <img src="img/bg_img3.jpg" alt="Contact us">
                    </div>
                    <div class="contact-buttons mt-4">
                        <a href="https://wa.me/237670078749" class="btn btn-primary"><i class="fab fa-whatsapp me-2"></i></a>
                        <a href="mailto:manfouo@gmail.com" class="btn btn-primary"><i class="fas fa-envelope me-2"></i></a>
                        <a href="https://m.me/username" class="btn btn-messenger btn-primary"><i class="fab fa-facebook-messenger me-2"></i></a>
                        <a href="tel:+237690935516" class="btn btn-primary"><i class="fas fa-phone-alt me-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Clear spacer to ensure no overlap -->
    <div class="spacer"></div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Kevine Pet Shop</h3>
                    <p>Raising healthy, happy animals with care and dedication since 2012.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="#home">Home</a>
                    <a href="#products">Products</a>
                    <a href="#about">About Us</a>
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
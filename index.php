<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>PawHarmony | Premium Pet Shop – Healthy Pets, Happy Hearts</title>
    <!-- Font Awesome 6 (free CDN) & Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts for extra refinement -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2a6b3c;
            --primary-dark: #1e4d2a;
            --primary-soft: #eaf6ef;
            --secondary: #d4af37;
            --accent: #f4a261;
            --light: #fefcf5;
            --dark: #2d2e2e;
            --gray: #5a6b5f;
            --light-gray: #f0f2f0;
            --white: #ffffff;
            --shadow-sm: 0 8px 20px rgba(0, 0, 0, 0.03), 0 2px 6px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 12px 28px rgba(0, 0, 0, 0.08);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        /* Navbar styling */
        .navbar {
            background: rgba(255, 255, 255, 0.96) !important;
            backdrop-filter: blur(2px);
            box-shadow: var(--shadow-sm);
            padding: 0.8rem 0;
            transition: all 0.25s ease;
        }

        .navbar-scrolled {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            background: rgba(255, 255, 255, 0.98) !important;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.7rem;
            letter-spacing: -0.3px;
            color: var(--primary) !important;
        }

        .navbar-brand i {
            color: var(--secondary);
            font-size: 1.6rem;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            color: var(--dark) !important;
            margin: 0 0.5rem;
            position: relative;
            transition: 0.2s;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--primary) !important;
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0%;
            height: 2px;
            background: var(--primary);
            transition: 0.25s;
        }

        .navbar-nav .nav-link:hover::after {
            width: 100%;
        }

        /* Hero Section with carousel + overlay */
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

        .btn-outline-light-custom {
            border: 2px solid white;
            background: transparent;
            border-radius: 60px;
            padding: 0.8rem 2rem;
            font-weight: 500;
            color: white;
            transition: 0.2s;
        }

        .btn-outline-light-custom:hover {
            background: white;
            color: var(--primary);
            border-color: white;
        }

        /* section common */
        section {
            padding: 5rem 0;
        }

        .section-title {
            font-size: 2.6rem;
            font-weight: 700;
            text-align: center;
            color: var(--primary);
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title:after {
            content: '';
            width: 80px;
            height: 4px;
            background: var(--secondary);
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 4px;
        }

        /* category chips */
        .category-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.7rem;
            margin-bottom: 3rem;
        }

        .category-chip {
            background: var(--white);
            border: 1px solid #dde0e0;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 500;
            transition: 0.2s;
            text-decoration: none;
            color: var(--dark);
            display: inline-block;
            font-size: 0.9rem;
        }

        .category-chip:hover, .category-chip.active-chip {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        /* product grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.2, 0, 0, 1);
            box-shadow: var(--shadow-sm);
            border: 1px solid #f0ede8;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
        }

        .product-image {
            height: 250px;
            background: #f5f3ef;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.04);
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-title {
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--primary);
            margin-bottom: 0.6rem;
        }

        .price {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--secondary);
            margin: 0.75rem 0;
        }

        .btn-purchase {
            background: linear-gradient(105deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            border-radius: 40px;
            padding: 0.7rem;
            font-weight: 600;
            width: 100%;
            transition: 0.2s;
            text-align: center;
            display: inline-block;
            text-decoration: none;
        }

        .btn-purchase i {
            margin-right: 8px;
        }

        .btn-purchase:hover {
            background: var(--primary-dark);
            color: white;
            transform: scale(0.98);
        }

        /* about section */
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: start;
        }

        .about-img img {
            width: 100%;
            border-radius: 32px;
            object-fit: cover;
            box-shadow: var(--shadow-md);
            height: 100%;
            min-height: 320px;
        }

        .info-box h2 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1.2rem;
        }

        .info-box p {
            color: var(--gray);
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .contact-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .btn-messenger {
            background-color: #0084ff;
            border: none;
            border-radius: 50px;
            padding: 0.7rem 1.6rem;
            font-weight: 500;
        }

        /* features bar */
        .features-bar {
            background: var(--primary-soft);
            padding: 3rem 0;
        }

        .feature-item {
            text-align: center;
        }

        .feature-icon {
            font-size: 2.8rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        /* footer */
        .footer {
            background-color: var(--dark);
            color: #ececec;
            padding: 3.5rem 0 1.8rem;
        }

        .footer h3 {
            color: var(--secondary);
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1.2rem;
        }

        .footer a {
            color: #cbd5c3;
            text-decoration: none;
            transition: 0.2s;
        }

        .footer a:hover {
            color: white;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            margin-right: 0.6rem;
        }

        /* responsive */
        @media (max-width: 992px) {
            .hero-title { font-size: 2.8rem; }
            .about-grid { grid-template-columns: 1fr; gap: 2rem; }
            .section-title { font-size: 2.2rem; }
        }
        @media (max-width: 768px) {
            .hero-title { font-size: 2.2rem; }
            .hero-subtitle { font-size: 1rem; }
            section { padding: 3rem 0; }
            .products-grid { gap: 1.5rem; }
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            background: #faf9f7;
            border-radius: 32px;
        }

        /* badge */
        .badge-new {
            background: var(--accent);
            color: white;
            font-size: 0.7rem;
            padding: 0.2rem 0.8rem;
            border-radius: 40px;
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
        }
        .relative {
            position: relative;
        }
    </style>
</head>
<body>

<!-- Navigation (same style but fresh) -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-paw me-2"></i>Kevine Pet Shop
        </a>
    </div>
</nav>

<!-- Hero with carousel + fresh overlay -->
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
            <a href="main_page.php" class="btn btn-primary-custom"><i class="fas fa-heart me-2"></i>Meet Our Pets</a>
        </div>
    </div>
</section>

<!-- Features / trust badges -->
<div class="features-bar">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6 feature-item">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h5 class="fw-bold">Health Guarantee</h5>
                <p class="small text-muted">Vet-checked & vaccinated</p>
            </div>
            <div class="col-md-3 col-6 feature-item">
                <div class="feature-icon"><i class="fas fa-truck-fast"></i></div>
                <h5 class="fw-bold">Nationwide Delivery</h5>
                <p class="small text-muted">Safe & climate-controlled</p>
            </div>
            <div class="col-md-3 col-6 feature-item">
                <div class="feature-icon"><i class="fas fa-hand-holding-heart"></i></div>
                <h5 class="fw-bold">Lifetime Support</h5>
                <p class="small text-muted">Expert advice always</p>
            </div>
            <div class="col-md-3 col-6 feature-item">
                <div class="feature-icon"><i class="fas fa-paw"></i></div>
                <h5 class="fw-bold">Socialized Pups</h5>
                <p class="small text-muted">Raised with love & care</p>
            </div>
        </div>
    </div>
</div>

<!-- Contact section integrated with about-like style -->
<section id="contact" class="pt-0 pb-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <img src="img/img11.jpg" class="img-fluid rounded-4 shadow" alt="Contact us">
            </div>
            <div class="col-md-6">
                <h2 class="text-primary fw-bold mb-3"><i class="fas fa-comment-dots me-2"></i> Let's Talk Tails</h2>
                <p class="text-secondary">Have questions about a specific pet, delivery, or adoption process? Our pet specialists are here 7 days a week.</p>
                <div class="contact-buttons mt-3">
                   <a href="https://wa.me/237670078749" class="btn btn-primary-custom px-3" target="_blank"><i class="fab fa-whatsapp me-2"></i></a>
                    <a href="mailto:kemgangwilfried53@gmail.com" class="btn btn-primary-custom px-3"><i class="fas fa-envelope me-2"></i></a>
                    <a href="https://m.me/username" class="btn btn-messenger btn-primary-custom px-3" style="background:#0084ff;"><i class="fab fa-facebook-messenger me-2"></i></a>
                    <a href="tel:+237690935516" class="btn btn-outline-primary-custom btn-outline-primary px-3"><i class="fas fa-phone-alt me-2"></i></a>
                </div>
                <hr class="my-4">
                <div class="d-flex gap-3">
                    <div>Douala, Cameroon</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-content row gy-4">
            <div class="col-md-4">
                <h3><i class="fas fa-paw me-2"></i>Kevine Pet Shop</h3>
                <p>Ethical pet adoption & premium care. Every adoption changes a life — both yours and theirs.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                
            </div>
            <div class="col-md-4">
                <h3>Visit Us</h3>
                <p><i class="fas fa-location-dot me-2"></i> Bepanda, Douala, Cameroon</p>
                <p><i class="fas fa-phone-alt me-2"></i> +237 670 078 749</p>
                <p><i class="far fa-envelope me-2"></i> manfouokevine@gmail.com</p>
            </div>
        </div>
        <div class="copyright text-center mt-4 pt-3 border-top border-secondary">
            &copy; <?php echo date("Y"); ?> Kevine pet shop – Where love meets loyalty. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
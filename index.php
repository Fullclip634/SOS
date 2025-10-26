<?php
require_once 'includes/config.php';
require_once BASE_PATH . 'includes/functions.php';

// Get featured products
$query = "SELECT * FROM Products WHERE StockQuantity > 0 ORDER BY RAND() LIMIT 6";
$result = $conn->query($query);
$featured_products = $result->fetch_all(MYSQLI_ASSOC);
?>
<?php include BASE_PATH . 'includes/header.php'; ?>

<style>
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #e74c3c;
        --accent-color: #3498db;
        --light-bg: #f8f9fa;
        --text-color: #2c3e50;
        --text-light: #6c757d;
    }

    /* Social Media Buttons Styles */
    .social-buttons {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-top: 1rem;
    }

    .social-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        font-size: 1.2rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        text-decoration: none;
    }

    .social-btn:hover {
        transform: translateY(-3px);
        color: white;
    }

    .social-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(45deg, rgba(255,255,255,0.1), rgba(255,255,255,0.2));
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }

    .social-btn:hover::before {
        transform: translateY(0);
    }

    .social-btn.facebook {
        background: #1877f2;
    }

    .social-btn.github {
        background: #333;
    }

    .social-btn.instagram {
        background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
    }

    .social-btn.twitter {
        background: #000000;
        color: #ffffff;
    }

    .social-btn.twitter:hover {
        background: #1a1a1a;
    }

    .social-btn i {
        position: relative;
        z-index: 1;
    }

    @media (max-width: 768px) {
        .social-buttons {
            gap: 0.5rem;
        }
        
        .social-btn {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
    }

    .hero-section {
        position: relative;
        min-height: 100vh;
        background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        padding: 2rem;
        max-width: 800px;
        margin: 0 auto;
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        line-height: 1.2;
        animation: fadeInUp 1s ease;
    }

    .hero-subtitle {
        font-size: 1.5rem;
        margin-bottom: 2.5rem;
        opacity: 0.9;
        animation: fadeInUp 1s ease 0.2s;
        animation-fill-mode: both;
    }

    .hero-buttons {
        display: flex;
        gap: 1.5rem;
        justify-content: center;
        animation: fadeInUp 1s ease 0.4s;
        animation-fill-mode: both;
    }

    .hero-btn {
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        font-size: 1.1rem;
    }

    .hero-btn-primary {
        background-color: var(--secondary-color);
        color: white;
        border: none;
        box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
    }

    .hero-btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        background-color: #c0392b;
    }

    .hero-btn-secondary {
        background-color: transparent;
        border: 2px solid white;
        color: white;
    }

    .hero-btn-secondary:hover {
        background-color: white;
        color: var(--primary-color);
        transform: translateY(-3px);
    }

    .features-section {
        padding: 6rem 0;
        background-color: var(--light-bg);
    }

    .feature-card {
        background: white;
        padding: 2.5rem;
        border-radius: 20px;
        text-align: center;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .feature-icon {
        font-size: 3.5rem;
        color: var(--accent-color);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .feature-card:hover .feature-icon {
        transform: scale(1.1);
        color: var(--secondary-color);
    }

    .feature-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: var(--text-color);
    }

    .feature-description {
        color: var(--text-light);
        line-height: 1.6;
    }

    .featured-products {
        padding: 6rem 0;
        background-color: white;
    }

    .section-title {
        text-align: center;
        margin-bottom: 4rem;
    }

    .section-title h2 {
        font-size: 2.8rem;
        font-weight: 700;
        color: var(--text-color);
        margin-bottom: 1rem;
        position: relative;
        display: inline-block;
    }

    .section-title h2:after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: var(--secondary-color);
        border-radius: 2px;
    }

    .section-title p {
        color: var(--text-light);
        font-size: 1.2rem;
    }

    .product-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        height: 100%;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .product-image {
        width: 100%;
        height: 300px;
        object-fit: cover;
        transition: all 0.3s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .product-content {
        padding: 1.5rem;
    }

    .product-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--text-color);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .product-brand {
        color: var(--text-light);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .product-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--secondary-color);
        margin-bottom: 1rem;
    }

    .view-details-btn {
        width: 100%;
        padding: 0.8rem;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 50px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .view-details-btn:hover {
        background: var(--accent-color);
        transform: translateY(-2px);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .floating-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        z-index: 1;
    }

    .shape {
        position: absolute;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 20s infinite linear;
    }

    .shape:nth-child(1) {
        width: 100px;
        height: 100px;
        top: 20%;
        left: 10%;
        animation-duration: 25s;
    }

    .shape:nth-child(2) {
        width: 150px;
        height: 150px;
        top: 60%;
        left: 80%;
        animation-duration: 30s;
    }

    .shape:nth-child(3) {
        width: 80px;
        height: 80px;
        top: 40%;
        left: 40%;
        animation-duration: 20s;
    }

    .shape:nth-child(4) {
        width: 120px;
        height: 120px;
        top: 80%;
        left: 20%;
        animation-duration: 35s;
    }

    @keyframes float {
        0% {
            transform: translate(0, 0) rotate(0deg);
        }
        25% {
            transform: translate(100px, 100px) rotate(90deg);
        }
        50% {
            transform: translate(0, 200px) rotate(180deg);
        }
        75% {
            transform: translate(-100px, 100px) rotate(270deg);
        }
        100% {
            transform: translate(0, 0) rotate(360deg);
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
        }
        
        .hero-buttons {
            flex-direction: column;
            gap: 1rem;
        }
        
        .section-title h2 {
            font-size: 2rem;
        }
    }

    /* Hide scrollbar for Chrome, Safari and Opera */
    ::-webkit-scrollbar {
        display: none;
    }

    /* Hide scrollbar for IE, Edge and Firefox */
    * {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
</style>

<div class="hero-section">
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Step Into Style</h1>
            <p class="hero-subtitle">Discover the perfect pair of shoes that matches your personality and lifestyle</p>
            <div class="hero-buttons">
                <a href="user/products.php" class="hero-btn hero-btn-primary">Shop Now</a>
                <a href="#featured" class="hero-btn hero-btn-secondary">Featured Products</a>
            </div>
        </div>
    </div>
</div>

<div class="features-section">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 class="feature-title">Fast Delivery</h3>
                    <p class="feature-description">Get your favorite shoes delivered to your doorstep with our fast and reliable shipping service.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-undo"></i>
                    </div>
                    <h3 class="feature-title">Easy Returns</h3>
                    <p class="feature-description">Not satisfied with your purchase? Our hassle-free return policy has got you covered.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="feature-title">24/7 Support</h3>
                    <p class="feature-description">Our customer support team is always ready to help you with any questions or concerns.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="featured-products" id="featured">
    <div class="container">
        <div class="section-title">
            <h2>Featured Products</h2>
            <p>Check out our latest and most popular shoes</p>
        </div>
        
        <div class="row">
            <?php foreach ($featured_products as $product): ?>
                <div class="col-md-4 mb-4">
                    <div class="product-card">
                        <img src="<?php echo $product['ImageURL'] ? BASE_URL . $product['ImageURL'] : BASE_URL . 'assets/images/placeholder.jpg'; ?>" 
                             class="product-image" 
                             alt="<?php echo $product['Name']; ?>">
                        <div class="product-content">
                            <h5 class="product-title"><?php echo $product['Name']; ?></h5>
                            <p class="product-brand"><?php echo $product['Brand']; ?></p>
                            <p class="product-price">$<?php echo number_format($product['Price'], 2); ?></p>
                            <a href="user/products.php?id=<?php echo $product['ProductID']; ?>" class="btn view-details-btn">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add parallax effect to floating shapes
    document.addEventListener('mousemove', function(e) {
        const shapes = document.querySelectorAll('.shape');
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;
        
        shapes.forEach((shape, index) => {
            const speed = (index + 1) * 0.1;
            const x = (mouseX - 0.5) * speed * 100;
            const y = (mouseY - 0.5) * speed * 100;
            
            shape.style.transform = `translate(${x}px, ${y}px)`;
        });
    });

    // Add scroll reveal animation
    const revealElements = document.querySelectorAll('.feature-card, .product-card');
    
    const revealOnScroll = function() {
        revealElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < window.innerHeight - elementVisible) {
                element.classList.add('animate__animated', 'animate__fadeInUp');
            }
        });
    };

    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll(); // Initial check
});
</script>

<?php include BASE_PATH . 'includes/footer.php'; ?>
</body>
</html>
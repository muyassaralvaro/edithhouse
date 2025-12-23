<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Edith House - Sustainable Fashion</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
        }
        
        .hero-content h1 {
            font-size: 4.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }
        
        .hero-content p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .btn-hero {
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-hero:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .section {
            padding: 80px 0;
        }
        
        .section-title {
            font-size: 3rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 3rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .card-modern {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .card-modern:hover {
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-custom .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .footer-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 0;
        }
        
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
                <img src="<?php echo e(asset('img/logohijau.jpeg')); ?>" alt="Edith House" width="40" height="40" class="me-2 rounded-circle">
                Edith House
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Layanan</a>
                    </li>
                    <?php if(session('login')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('logout')); ?>">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('login')); ?>">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary text-white px-3 rounded-pill" href="<?php echo e(route('register')); ?>">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1>Edith House</h1>
            <p>
                <?php echo e(session('login') ? "Hey! You look Familiar!" : "Hi there stranger!"); ?>

            </p>
            <p class="opacity-75 mb-4">
                Take a look around
            </p>
            <p class="lead">
                With great power, comes great responsibility.
            </p>
            <div>
                <a href="#about" class="btn btn-light btn-hero me-3">Explore</a>
                <?php if(!session('login')): ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-light btn-hero">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <h2 class="section-title">Tentang Kami</h2>
            <div class="row align-items-center mb-5">
                <div class="col-md-6">
                    <h3 class="fw-bold mb-4">The best choice, for your fashion needs</h3>
                    <p class="lead">
                        Kami menyediakan koleksi fashion berkualitas tinggi yang dirancang dengan penuh perhatian dan menggunakan bahan baku organik terbaik. Setiap produk kami dibuat dengan mengedepankan kenyamanan, keindahan, dan keberlanjutan.
                    </p>
                    <p>
                        Tim kami terdiri dari desainer dan pengrajin berpengalaman yang memahami pentingnya gaya yang tidak hanya indah, tetapi juga ramah lingkungan.
                    </p>
                    <blockquote class="blockquote mt-4">
                        <p class="mb-0">
                            <i>"Fashion yang berkelanjutan adalah investasi untuk masa depan bumi."</i>
                        </p>
                        <footer class="blockquote-footer mt-2">
                            <cite>Sustainable fashion is an investment in our planet's future.</cite>
                        </footer>
                    </blockquote>
                </div>
                <div class="col-md-6">
                    <img src="https://umkm.obs.ap-southeast-4.myhuaweicloud.com/products/2023/Edith%20House/kain_ecoprint_2023_08_10_04_37_17.jpg" 
                         class="img-fluid rounded-4 shadow-lg" alt="About Us">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Services Section -->
    <section id="services" class="section bg-light">
        <div class="container">
            <h2 class="section-title">Layanan Kami</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card card-modern h-100">
                        <img src="https://umkm.obs.ap-southeast-4.myhuaweicloud.com/products/2023/Edith%20House/blazer_edith_house_2023_08_10_04_32_33.jpg" 
                             class="card-img-top" alt="Service 1" style="height: 300px; object-fit: cover;">
                        <div class="card-body">
                            <h4 class="card-title fw-bold">Tujuan Utama</h4>
                            <p class="card-text">
                                Website ini dibuat untuk memberikan informasi dan layanan terbaik bagi pelanggan. Kami berkomitmen untuk menyediakan konten yang bermanfaat dan layanan yang berkualitas tinggi.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card card-modern h-100">
                        <div class="card-body text-center">
                            <div class="feature-icon">
                                <i class="fas fa-leaf"></i>
                            </div>
                            <h4 class="card-title fw-bold">Layanan Kami</h4>
                            <p class="card-text">
                                Kami menawarkan berbagai produk fashion berkualitas dengan bahan organik. Setiap produk dibuat dengan teliti dan memperhatikan aspek keberlanjutan lingkungan.
                            </p>
                            <p class="mt-3">
                                <strong>Motto kami:</strong> "Gaya Alami, Pilihan Bijak, Bumi Terjaga"
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Edith House</h5>
                    <p>© 2025 Edith House, Inc. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end">
                    <h5 class="mb-3">Follow Us</h5>
                    <a href="https://instagram.com" class="text-white me-3" style="font-size: 1.5rem;">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://facebook.com" class="text-white" style="font-size: 1.5rem;">
                        <i class="fab fa-facebook"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php /**PATH C:\laragon\www\edithhouse\resources\views/home.blade.php ENDPATH**/ ?>
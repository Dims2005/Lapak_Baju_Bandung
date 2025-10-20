<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapak Baju Bandung</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            background-color: #fffaf5;
            line-height: 1.6;
        }

        header {
            background: linear-gradient(135deg, #ffd1dc 0%, #fffaf5 100%);
            padding: 20px 0;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 600;
            color: #d46a1b;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease;
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 25px;
        }

        nav ul li a {
            text-decoration: none;
            color: #444;
            font-weight: 500;
            transition: color 0.3s ease;
            position: relative;
        }

        nav ul li a:hover {
            color: #d46a1b;
        }

        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #d46a1b;
            transition: width 0.3s ease;
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        .hero {
            padding: 80px 0;
            background: linear-gradient(135deg, #ffd1dc 0%, #fffaf5 100%);
            text-align: center;
            animation: fadeIn 1.5s ease;
        }

        .hero h1 {
            font-size: 2.8rem;
            margin-bottom: 20px;
            color: #333;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
            color: #555;
        }

        .btn {
            display: inline-block;
            background-color: #d46a1b;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(212, 106, 27, 0.3);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(212, 106, 27, 0.4);
        }

        .categories {
            padding: 80px 0;
            text-align: center;
        }

        .section-title {
            font-size: 2.2rem;
            margin-bottom: 50px;
            color: #333;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            height: 3px;
            background-color: #d46a1b;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .category-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeUp 1s ease;
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .category-img {
            height: 200px;
            background-color: #ffd1dc;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d46a1b;
            font-size: 3rem;
        }

        .category-info {
            padding: 20px;
        }

        .category-info h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .products {
            padding: 80px 0;
            background: linear-gradient(135deg, #fffaf5 0%, #ffd1dc 100%);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .product-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeUp 1s ease;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .product-img {
            height: 250px;
            background-color: #f9f9f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d46a1b;
            font-size: 3rem;
        }

        .product-info {
            padding: 20px;
        }

        .product-info h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .product-info .price {
            font-size: 1.2rem;
            color: #d46a1b;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .about {
            padding: 80px 0;
            text-align: center;
        }

        .about-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .about-content p {
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        footer {
            background-color: #333;
            color: white;
            padding: 40px 0;
            text-align: center;
        }

        .footer-content {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .social-links {
            margin-bottom: 20px;
        }

        .social-links a {
            color: white;
            margin: 0 10px;
            font-size: 1.5rem;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: #ffd1dc;
        }

        .copyright {
            margin-top: 20px;
            font-size: 0.9rem;
            color: #ccc;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
            }

            nav ul {
                margin-top: 20px;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .category-grid,
            .product-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">Lapak Baju Bandung</div>
                <nav>
                    <ul>
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#categories">Kategori</a></li>
                        <li><a href="#products">Produk</a></li>
                        <li><a href="#about">Tentang Kami</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <section class="hero" id="home">
        <div class="container">
            <h1>Fashion Terkini dengan Harga Terjangkau</h1>
            <p>Temukan berbagai pilihan baju, celana, dan aksesoris fashion terbaru dengan kualitas terbaik dan harga yang ramah di kantong.</p>
            <a href="#products" class="btn">Lihat Koleksi</a>
        </div>
    </section>

    <section class="categories" id="categories">
        <div class="container">
            <h2 class="section-title">Kategori Produk</h2>
            <div class="category-grid">
                <div class="category-card">
                    <div class="category-img"><i class="fa-solid fa-shirt"></i></div>
                    <div class="category-info">
                        <h3>Baju</h3>
                        <p>Koleksi baju terbaru dengan model terkini</p>
                    </div>
                </div>
                <div class="category-card">
                    <div class="category-img"><i class="fa-solid fa-user-tie"></i></div>
                    <div class="category-info">
                        <h3>Celana</h3>
                        <p>Celana dengan berbagai model dan ukuran</p>
                    </div>
                </div>
                <div class="category-card">
                    <div class="category-img"><i class="fa-solid fa-person-dress"></i></div>
                    <div class="category-info">
                        <h3>Dress</h3>
                        <p>Dress cantik untuk berbagai acara</p>
                    </div>
                </div>
                <div class="category-card">
                    <div class="category-img"><i class="fa-solid fa-bag-shopping"></i></div>
                    <div class="category-info">
                        <h3>Aksesoris</h3>
                        <p>Lengkapkan penampilan dengan aksesoris</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="products" id="products">
        <div class="container">
            <h2 class="section-title">Produk Terbaru</h2>
            <div class="product-grid">
                <div class="product-card">
                    <div class="product-img"><i class="fa-solid fa-shirt"></i></div>
                    <div class="product-info">
                        <h3>Kaos Polos Premium</h3>
                        <p>Kaos dengan bahan nyaman dan model casual</p>
                        <div class="price">Rp 99.000</div>
                        <a href="#" class="btn">Beli Sekarang</a>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img"><i class="fa-solid fa-user-tie"></i></div>
                    <div class="product-info">
                        <h3>Celana Chino</h3>
                        <p>Celana chino dengan bahan berkualitas tinggi</p>
                        <div class="price">Rp 199.000</div>
                        <a href="#" class="btn">Beli Sekarang</a>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img"><i class="fa-solid fa-person-dress"></i></div>
                    <div class="product-info">
                        <h3>Dress Floral</h3>
                        <p>Dress dengan motif floral yang cantik</p>
                        <div class="price">Rp 249.000</div>
                        <a href="#" class="btn">Beli Sekarang</a>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img"><i class="fa-solid fa-bag-shopping"></i></div>
                    <div class="product-info">
                        <h3>Tas Selempang</h3>
                        <p>Tas trendy dengan banyak kompartemen</p>
                        <div class="price">Rp 179.000</div>
                        <a href="#" class="btn">Beli Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about" id="about">
        <div class="container">
            <h2 class="section-title">Tentang Kami</h2>
            <div class="about-content">
                <p>Lapak Baju Bandung adalah toko fashion online yang menyediakan berbagai pilihan baju, celana, dan aksesoris terkini dengan kualitas terbaik dan harga yang terjangkau.</p>
                <p>Kami berkomitmen untuk memberikan pengalaman berbelanja yang menyenangkan dan memuaskan bagi setiap pelanggan kami.</p>
                <a href="#" class="btn">Hubungi Kami</a>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="logo">Lapak Baju Bandung</div>
                <div class="social-links">
                    <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="#"><i class="fa-brands fa-facebook-messenger"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                </div>
                <p>Jl. Fashion No. 123, Bandung, Indonesia</p>
                <p>Email: info@lapakbajubandung.com</p>
                <p>Telepon: (022) 1234-5678</p>
                <div class="copyright">
                    &copy; 2023 Lapak Baju Bandung. All rights reserved.
                </div>
            </div>
        </div>
    </footer>
</body>

</html>
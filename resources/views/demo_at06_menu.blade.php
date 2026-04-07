<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - AT06 FOODS</title>
    <link rel="stylesheet" href="{{ asset('at06_demo/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Playfair+Display:wght@400;700&family=Roboto+Slab:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Floating TOP button like demo */
        .top-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: var(--primary-color);
            color: #000;
            padding: 10px 15px;
            font-weight: bold;
            font-family: 'Oswald', sans-serif;
            text-decoration: none;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .menu-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        @media (max-width: 992px) {
            .menu-grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 600px) {
            .menu-grid-3 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<a href="#" class="top-btn">TOP</a>

<div class="top-bar">
    <div class="container">
        <div class="social-icons">
            <span>Mạng Xã Hội </span>
            <i class="fab fa-facebook-f"></i>
            <i class="fab fa-instagram"></i>
            <i class="fab fa-twitter"></i>
            <i class="fab fa-youtube"></i>
        </div>
        <div class="contact-info">
            <span>Bánh Mì Ngon: 0123.456.789</span>
            <span><i class="far fa-calendar-alt"></i></span>
        </div>
    </div>
</div>

<header>
    <div class="container">
        <div class="logo">
            <a href="{{ url('/demo-at06') }}"><img src="{{ asset('at06_demo/images/Logo.png') }}" alt="AT06" style="height: 60px;"></a>
        </div>

        <nav class="main-nav">
            <ul>
                <li><a href="{{ url('/demo-at06') }}"><i class="fas fa-home"></i> Trang chủ</a></li>
                <li><a href="{{ url('/demo-at06-menu') }}" class="active">Menu chính</a></li>
                <li><a href="#">Ăn trưa</a></li>
                <li><a href="#">Đặt món</a></li>
                <li><a href="#">Giới thiệu</a></li>
                <li><a href="#">Liên hệ</a></li>
            </ul>
        </nav>
        <div class="search-box">
            <input type="text" placeholder="Tìm kiếm ...">
            <button><i class="fas fa-search"></i></button>
        </div>
    </div>
</header>

<section class="menu-banner">
    <div class="menu-banner-logo">
        <h2>Menu</h2>
    </div>
</section>

<main class="menu-page">
    <div class="container">
        
        <h2 class="menu-category-title">Bánh Mì</h2>
        <div class="menu-grid">
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-12.jpg') }}" class="menu-item-img" alt="BANH MI HEO QUAY">
                <div class="menu-item-info">
                    <div class="menu-item-name">BANH MI HEO QUAY</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-11.jpg') }}" class="menu-item-img" alt="BANH MI GA XA">
                <div class="menu-item-info">
                    <div class="menu-item-name">BANH MI GA XA</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-10.jpg') }}" class="menu-item-img" alt="BANH MI SIÊU MAI">
                <div class="menu-item-info">
                    <div class="menu-item-name">BANH MI SIÊU MAI</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-9.jpg') }}" class="menu-item-img" alt="BANH MI XA XIU">
                <div class="menu-item-info">
                    <div class="menu-item-name">BANH MI XA XIU</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-8.jpg') }}" class="menu-item-img" alt="BANH MI CHAY">
                <div class="menu-item-info">
                    <div class="menu-item-name">BANH MI CHAY</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-7.jpg') }}" class="menu-item-img" alt="BANH MI NEM NUONG">
                <div class="menu-item-info">
                    <div class="menu-item-name">BANH MI NEM NUONG</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-6.jpg') }}" class="menu-item-img" alt="BANH MI BO KHO">
                <div class="menu-item-info">
                    <div class="menu-item-name">BANH MI BO KHO</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-5.jpg') }}" class="menu-item-img" alt="BANH MI CHA LUA">
                <div class="menu-item-info">
                    <div class="menu-item-name">BANH MI CHA LUA</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
        </div>

        <h2 class="menu-category-title">Cơm Dĩa</h2>
        <div class="menu-grid">
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-4.jpg') }}" class="menu-item-img" alt="COM SIÊU MAI">
                <div class="menu-item-info">
                    <div class="menu-item-name">COM SIÊU MAI</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-3.jpg') }}" class="menu-item-img" alt="COM CHAY">
                <div class="menu-item-info">
                    <div class="menu-item-name">COM CHAY</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-2.jpg') }}" class="menu-item-img" alt="COM BO KHO">
                <div class="menu-item-info">
                    <div class="menu-item-name">COM BO KHO</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-12.jpg') }}" class="menu-item-img" alt="COM GA XA">
                <div class="menu-item-info">
                    <div class="menu-item-name">COM GA XA</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-11.jpg') }}" class="menu-item-img" alt="COM XA XIEU">
                <div class="menu-item-info">
                    <div class="menu-item-name">COM XA XIEU</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-10.jpg') }}" class="menu-item-img" alt="COM NEM NUONG">
                <div class="menu-item-info">
                    <div class="menu-item-name">COM NEM NUONG</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
        </div>

        <h2 class="menu-category-title">Bún Phở ( Món Nước )</h2>
        <div class="menu-grid-3">
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-4.jpg') }}" class="menu-item-img" alt="COM SIÊU MAI">
                <div class="menu-item-info">
                    <div class="menu-item-name">COM SIÊU MAI</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-12.jpg') }}" class="menu-item-img" alt="COM GA XA">
                <div class="menu-item-info">
                    <div class="menu-item-name">COM GA XA</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-1.jpg') }}" class="menu-item-img" alt="BANH MI HEO QUAY">
                <div class="menu-item-info">
                    <div class="menu-item-name">BANH MI HEO QUAY</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-3.jpg') }}" class="menu-item-img" alt="COM CHAY">
                <div class="menu-item-info">
                    <div class="menu-item-name">COM CHAY</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-11.jpg') }}" class="menu-item-img" alt="COM XA XIEU">
                <div class="menu-item-info">
                    <div class="menu-item-name">COM XA XIEU</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-2.jpg') }}" class="menu-item-img" alt="BANH MI SIÊU MAI">
                <div class="menu-item-info">
                    <div class="menu-item-name">BANH MI SIÊU MAI</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-10.jpg') }}" class="menu-item-img" alt="COM BO KHO">
                <div class="menu-item-info">
                    <div class="menu-item-name">COM BO KHO</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-6.jpg') }}" class="menu-item-img" alt="COM NEM NUONG">
                <div class="menu-item-info">
                    <div class="menu-item-name">COM NEM NUONG</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
            <div class="menu-item">
                <img src="{{ asset('at06_demo/images/product-img-5.jpg') }}" class="menu-item-img" alt="BANH MI CHA LUA">
                <div class="menu-item-info">
                    <div class="menu-item-name">BANH MI CHA LUA</div>
                    <div class="menu-item-price">69,000 đ</div>
                    <div class="menu-item-desc">Bánh mì kẹp thịt heo Việt Nam</div>
                </div>
            </div>
        </div>

    </div>
</main>

<footer>
    <div class="container footer-grid">
        <div class="footer-col">
            <h4>AT06 FOODS</h4>
            <p>Món mới mỗi ngày, phục vụ vì sức khỏe của bạn.</p>
            <p><i class="fas fa-envelope"></i> contact@demo.com</p>
            <p><i class="fas fa-phone"></i> 0123.456.789</p>
            <p><i class="fas fa-map-marker-alt"></i> Số 123 Đường Phan Chu Trinh, Quận 10, TP.HCM</p>
        </div>
        <div class="footer-col">
            <h4>Giờ Mở Cửa</h4>
            <p>Thứ 2 - Thứ 6: 11:30 - 14:00, 16:30 - 21:00</p>
            <p>Thứ 7: 13:30 - 21:00</p>
            <p>Chủ Nhật: 13:30 - 21:00</p>
            <p>Thứ 7: 13:30 - 21:00</p>
            <p>Chủ Nhật: 13:30 - 21:00</p>
        </div>
        <div class="footer-col">
            <h4>AT06 FOODS</h4>
            <p>Món mới mỗi ngày, phục vụ vì sức khỏe của bạn.</p>
            <p><i class="fas fa-envelope"></i> contact@demo.com</p>
            <p><i class="fas fa-phone"></i> 0123.456.789</p>
            <p><i class="fas fa-map-marker-alt"></i> Số 123 Đường Phan Chu Trinh, Quận 10, TP.HCM</p>
        </div>
        <div class="footer-col">
            <h4>Giờ Mở Cửa</h4>
            <p>Thứ 2 - Thứ 6: 11:30 - 14:00, 16:30 - 21:00</p>
            <p>Thứ 7: 13:30 - 21:00</p>
            <p>Chủ Nhật: 13:30 - 21:00</p>
            <p>Thứ 7: 13:30 - 21:00</p>
            <p>Chủ Nhật: 13:30 - 21:00</p>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <p>Copyrights © 2021 AT06 Food.</p>
            <div class="social-icons" style="margin-bottom: 0;">
                <span>Mạng Xã Hội </span>
                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-twitter"></i>
                <i class="fab fa-youtube"></i>
            </div>
        </div>
    </div>
</footer>

<script src="{{ asset('at06_demo/js/script.js') }}"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AT06 FOODS - Bánh mì & Món ăn Việt</title>
    <link rel="stylesheet" href="{{ asset('at06_demo/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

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
                <li><a href="{{ url('/demo-at06') }}" class="active"><i class="fas fa-home"></i> Trang chủ</a></li>
                <li><a href="{{ url('/restaurant/menu') }}">Menu Năng Cao</a></li>
                <li><a href="{{ url('/restaurant/manage') }}">Quản Lý</a></li>
            </ul>
        </nav>
        <div class="search-box">
            <input type="text" placeholder="Tìm kiếm ...">
            <button><i class="fas fa-search"></i></button>
        </div>
    </div>
</header>

<section class="hero" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('{{ asset('at06_demo/images/hero.png') }}');">
    <div class="hero-content">
        <h2>Hương Vị Việt Trong Từng Miếng Bánh</h2>
        <a href="{{ url('/restaurant/menu') }}" class="btn-primary">Xem Menu Ngay <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<section class="categories container">
    <div class="section-title">
        <h2>Sản Phẩm Của Chúng Tôi</h2>
        <p>Chúng tôi tập hợp các món ăn truyền thống, tươi ngon với nhiều hương vị đặc trưng của ẩm thực Việt Nam.</p>
    </div>
    <div class="category-grid">
        <div class="category-card">
            <img src="{{ asset('at06_demo/images/cat1.png') }}" alt="Bánh mì">
            <h3>Bánh Mì</h3>
            <p>Bánh mì thịt viên, pate thơm ngon chuẩn vị đường phố Việt Nam.</p>
            <a href="{{ url('/restaurant/menu') }}" class="btn-primary">Xem Menu</a>
        </div>
        <div class="category-card">
            <img src="{{ asset('at06_demo/images/cat2.png') }}" alt="Cơm đĩa">
            <h3>Cơm Đĩa</h3>
            <p>Tuyển tập cơm chiên, cơm trắng với các món ăn kèm đa dạng và hấp dẫn.</p>
            <a href="{{ url('/restaurant/menu') }}" class="btn-primary">Xem Menu</a>
        </div>
        <div class="category-card">
            <img src="{{ asset('at06_demo/images/cat3.png') }}" alt="Bún phở">
            <h3>Bún Phở</h3>
            <p>Nước lèo thanh ngọt, sợi bún dai ngon cùng với nguyên liệu tươi sạch.</p>
            <a href="{{ url('/restaurant/menu') }}" class="btn-primary">Xem Menu</a>
        </div>
        <div class="category-card">
            <img src="{{ asset('at06_demo/images/cat4.png') }}" alt="Món chay">
            <h3>Món Chay</h3>
            <p>Hương vị thanh tịnh, cân bằng dinh dưỡng với các nguyên liệu thực vật.</p>
            <a href="{{ url('/restaurant/menu') }}" class="btn-primary">Xem Menu</a>
        </div>
    </div>
</section>

<section class="featured bg-light">
    <div class="container">
        <div class="section-title">
            <h2 style="color: #fac400;">Món Mới Mỗi Ngày</h2>
            <p>Khám phá bộ sưu tập những món ăn đặc sắc nhất của tuần này.</p>
        </div>
        <div class="category-grid">
            <div class="category-card">
                <div class="price-badge">35.000đ</div>
                <img src="{{ asset('at06_demo/images/hero.png') }}" alt="Product 1">
                <h3>Bánh Mì Thịt Nướng</h3>
                <p>Thịt nướng thơm lừng kết hợp với rau sống và đồ chua giòn rụm.</p>
                <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
            </div>
            <div class="category-card">
                <div class="price-badge">45.000đ</div>
                <img src="{{ asset('at06_demo/images/cat2.png') }}" alt="Product 2">
                <h3>CƠM TẤM SƯỜN BÌ CHẢ</h3>
                <p>Món ăn đặc sản Nam Bộ với sườn nướng và trứng ốp la béo ngậy.</p>
                <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
            </div>
            <div class="category-card">
                <div class="price-badge">55.000đ</div>
                <img src="{{ asset('at06_demo/images/cat3.png') }}" alt="Product 3">
                <h3>PHỞ BÒ ĐẶC BIỆT</h3>
                <p>Sự kết hợp hoàn hảo giữa thịt bò chín, tái, nạm và nước lèo ngọt thanh.</p>
                <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
            </div>
            <div class="category-card">
                <div class="price-badge">40.000đ</div>
                <img src="{{ asset('at06_demo/images/cat4.png') }}" alt="Product 4">
                <h3>CƠM CHAY THẬP CẨM</h3>
                <p>Sự bổ dưỡng từ nấm và đậu hũ, mang lại cảm giác nhẹ nhàng thanh tịnh.</p>
                <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i></div>
            </div>
        </div>
    </div>
</section>

<section class="opening-hours">
    <div class="container">
        <div class="hours-box">
            <h2>Giờ Mở Cửa</h2>
            <div class="day-row"><span>Thứ 2</span> <span>06:30 - 21:00</span></div>
            <div class="day-row"><span>Thứ 3</span> <span>06:30 - 21:00</span></div>
            <div class="day-row"><span>Thứ 4</span> <span>06:30 - 21:00</span></div>
            <div class="day-row"><span>Thứ 5</span> <span>06:30 - 21:00</span></div>
            <div class="day-row"><span>Thứ 6</span> <span>06:30 - 21:00</span></div>
            <div class="day-row"><span>Thứ 7</span> <span>06:30 - 21:00</span></div>
            <div class="day-row"><span>Chủ Nhật</span> <span>06:30 - 21:00</span></div>
        </div>
    </div>
</section>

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
        </div>
        <div class="footer-col">
            <h4>Liên Kết Nhanh</h4>
            <p><a href="{{ url('/demo-at06') }}">Trang chủ</a></p>
            <p><a href="#">Về chúng tôi</a></p>
            <p><a href="{{ url('/demo-at06-menu') }}">Menu đặc biệt</a></p>
            <p><a href="#">Liên hệ đặt món</a></p>
        </div>
        <div class="footer-col">
            <h4>Mạng Xã Hội</h4>
            <div class="social-icons">
                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-twitter"></i>
                <i class="fab fa-youtube"></i>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>Copyrights © 2026 <span>AT06 Food</span>. Designed by Google Deepmind Antigravity.</p>
    </div>
</footer>

<script src="{{ asset('at06_demo/js/script.js') }}"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item->name }} - AT06 FOODS</title>
    <link rel="stylesheet" href="{{ asset('at06_demo/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Playfair+Display:wght@400;700&family=Roboto+Slab:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Product Detail Specific Styles */
        .product-hero {
            background-image: url('{{ asset('at06_demo/images/cart-page-title-background-img.jpg') }}');
            background-size: cover;
            background-position: center;
            height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-align: center;
            position: relative;
        }
        .product-hero h1 {
            font-size: 50px;
            text-transform: uppercase;
            font-family: 'Oswald', sans-serif;
            margin: 0;
            letter-spacing: 2px;
        }
        .breadcrumb { font-size: 14px; margin-top: 10px; color: var(--primary-color); }
        .breadcrumb a { color: #fff; text-decoration: none; }

        .detail-wrapper {
            max-width: 1200px;
            margin: -100px auto 50px;
            background: #fff;
            position: relative;
            z-index: 10;
            display: grid;
            grid-template-columns: 8fr 4fr;
            gap: 50px;
            padding: 50px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }

        .product-main-img { width: 100%; border-radius: 4px; margin-bottom: 30px; }
        .product-detail-info h2 { font-family: 'Playfair Display', serif; font-size: 32px; margin-bottom: 15px; color: #111; }
        .product-detail-price { font-size: 28px; color: var(--primary-color); font-weight: 700; font-family: 'Oswald', sans-serif; margin-bottom: 20px; }
        .product-detail-desc { line-height: 1.8; color: #666; font-family: 'Roboto Slab', serif; margin-bottom: 30px; font-size: 16px; }

        .sidebar-title { font-family: 'Oswald', sans-serif; font-size: 20px; text-transform: uppercase; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px; margin-bottom: 20px; position: relative; }
        
        .ingredients-list { list-style: none; padding: 0; margin-bottom: 40px; }
        .ingredients-list li { margin-bottom: 15px; font-size: 15px; color: #555; display: flex; align-items: center; }
        .ingredients-list li::before { content: "\f00c"; font-family: "Font Awesome 6 Free"; font-weight: 900; color: var(--primary-color); margin-right: 15px; }

        .related-item { display: flex; gap: 15px; margin-bottom: 20px; text-decoration: none; color: inherit; }
        .related-thumb { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; }
        .related-info h4 { font-family: 'Oswald', sans-serif; font-size: 16px; margin: 0 0 5px 0; text-transform: uppercase; color: #111; transition: 0.3s; }
        .related-item:hover h4 { color: var(--primary-color); }
        .related-price { font-weight: 700; color: #333; font-size: 14px; }

        .share-icons { margin-top: 40px; border-top: 1px solid #eee; padding-top: 20px; display: flex; align-items: center; gap: 15px; color: #888; font-size: 14px; }
        .share-icons i { cursor: pointer; transition: 0.3s; padding: 10px; background: #f9f9f9; border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; }
        .share-icons i:hover { background: var(--primary-color); color: #000; }

        @media (max-width: 992px) {
            .detail-wrapper { grid-template-columns: 1fr; margin-top: -50px; padding: 30px; }
        }
    </style>
</head>
<body>

<header>
    <div class="container">
        <div class="logo">
            <a href="{{ url('/demo-at06') }}"><img src="{{ asset('at06_demo/images/Logo.png') }}" alt="AT06" style="height: 60px;"></a>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="{{ url('/demo-at06') }}">Trang chủ</a></li>
                <li><a href="{{ url('/restaurant/menu') }}">Thực Đơn</a></li>
                <li><a href="{{ url('/restaurant/manage') }}">Quản Lý</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="product-hero">
    <div class="container">
        <h1>{{ $item->name }}</h1>
        <div class="breadcrumb">
            <a href="{{ url('/demo-at06') }}">TRANG CHỦ</a> / 
            <a href="{{ url('/restaurant/menu') }}">{{ mb_strtoupper($item->category->name) }}</a> / 
            {{ mb_strtoupper($item->name) }}
        </div>
    </div>
</div>

<div class="detail-wrapper">
    <div class="product-info-col">
        @php
            $img = $item->image;
            $url = (str_starts_with($img, 'http')) ? $img : asset('at06_demo/images/' . $img);
        @endphp
        <img src="{{ $url }}" class="product-main-img" alt="{{ $item->name }}">
        
        <div class="product-detail-info">
            <h2>CÂU CHUYỆN MÓN ĂN</h2>
            <div class="product-detail-price">{{ number_format($item->price, 0, ',', '.') }} đ</div>
            <p class="product-detail-desc">
                {{ $item->description }}
            </p>
            <p class="product-detail-desc">
                Chúng tôi tin rằng ẩm thực không chỉ là việc lấp đầy dạ dày, mà còn là văn hóa, là tâm hồn và là sức khỏe. 
                Món <strong>{{ $item->name }}</strong> được đội ngũ đầu bếp của AT06 FOODS chuẩn bị kỹ lưỡng từ khâu chọn lựa nguyên liệu tươi ngon nhất, 
                đảm bảo quy trình chế biến vệ sinh và giữ trọn hương vị truyền thống tinh tế.
            </p>
        </div>

            <div class="share-icons">
                <span>SHARE MÓN ĂN:</span>
                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-twitter"></i>
                <i class="fab fa-pinterest"></i>
            </div>
        </div>

    <div class="product-sidebar">
        <h3 class="sidebar-title">THÀNH PHẦN CHÍNH</h3>
        <ul class="ingredients-list">
            <li>Nguyên liệu tươi sạch loại 1</li>
            <li>Gia vị gia truyền độc quyền</li>
            <li>Không chất bảo quản</li>
            <li>Chế biến ngay khi đặt món</li>
            <li>Nước soup hầm xương nguyên chất</li>
        </ul>

        @if($related->count() > 0)
        <h3 class="sidebar-title">MÓN NGON KHÁC</h3>
        <div class="related-list">
            @foreach($related as $r)
            @php
                $r_img = $r->image;
                $r_url = (str_starts_with($r_img, 'http')) ? $r_img : asset('at06_demo/images/' . $r_img);
            @endphp
            <a href="{{ url('/restaurant/detail/' . $r->id) }}" class="related-item">
                <img src="{{ $r_url }}" class="related-thumb" alt="{{ $r->name }}">
                <div class="related-info">
                    <h4>{{ $r->name }}</h4>
                    <span class="related-price">{{ number_format($r->price, 0, ',', '.') }} đ</span>
                </div>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</div>

<footer>
    <div class="footer-bottom">
        <p>Copyright © 2026 AT06 Restaurant System</p>
    </div>
</footer>

</body>
</html>

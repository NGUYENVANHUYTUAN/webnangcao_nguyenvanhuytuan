<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Năng Cao - AT06 FOODS</title>
    <link rel="stylesheet" href="{{ asset('at06_demo/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Playfair+Display:wght@400;700&family=Roboto+Slab:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .top-btn { position: fixed; bottom: 20px; right: 20px; background-color: var(--primary-color); color: #000; padding: 10px 15px; font-weight: bold; font-family: 'Oswald', sans-serif; text-decoration: none; z-index: 1000; }
        .menu-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px 40px; max-width: 1200px; margin: 0 auto; }
        @media (max-width: 992px) { .menu-grid-3 { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 600px) { .menu-grid-3 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<a href="#" class="top-btn">TOP</a>

<header>
    <div class="container">
        <div class="logo">
            <a href="{{ url('/demo-at06') }}"><img src="{{ asset('at06_demo/images/Logo.png') }}" alt="AT06" style="height: 60px;"></a>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="{{ url('/demo-at06') }}">Trang chủ</a></li>
                <li><a href="{{ url('/restaurant/menu') }}" class="active">Menu Năng Cao</a></li>
                <li><a href="{{ url('/restaurant/manage') }}">Quản Lý</a></li>
            </ul>
        </nav>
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
            @foreach($banh_mi as $item)
            <a href="{{ url('/restaurant/detail/' . $item->id) }}" class="menu-item" style="text-decoration: none; color: inherit; display: flex; transition: 0.3s; transform-origin: left;">
                @php
                    $img = $item->image;
                    $url = (str_starts_with($img, 'http')) ? $img : asset('at06_demo/images/' . $img);
                @endphp
                <img src="{{ $url }}" class="menu-item-img" alt="{{ $item->name }}">
                <div class="menu-item-info">
                    <div class="menu-item-name">{{ $item->name }}</div>
                    <div class="menu-item-price">{{ number_format($item->price, 0, ',', '.') }} đ</div>
                    <div class="menu-item-desc">{{ $item->description }}</div>
                </div>
            </a>
            @endforeach
        </div>

        <h2 class="menu-category-title">Cơm Dĩa</h2>
        <div class="menu-grid">
            @foreach($com_dia as $item)
            <div class="menu-item">
                @php
                    $img = $item->image;
                    $url = (str_starts_with($img, 'http')) ? $img : asset('at06_demo/images/' . $img);
                @endphp
                <img src="{{ $url }}" class="menu-item-img" alt="{{ $item->name }}">
                <div class="menu-item-info">
                    <div class="menu-item-name">{{ $item->name }}</div>
                    <div class="menu-item-price">{{ number_format($item->price, 0, ',', '.') }} đ</div>
                    <div class="menu-item-desc">{{ $item->description }}</div>
                </div>
            </div>
            @endforeach
        </div>

        <h2 class="menu-category-title">Bún Phở ( Món Nước )</h2>
        <div class="menu-grid-3">
            @foreach($bun_pho as $item)
            <div class="menu-item">
                @php
                    $img = $item->image;
                    $url = (str_starts_with($img, 'http')) ? $img : asset('at06_demo/images/' . $img);
                @endphp
                <img src="{{ $url }}" class="menu-item-img" alt="{{ $item->name }}">
                <div class="menu-item-info">
                    <div class="menu-item-name">{{ $item->name }}</div>
                    <div class="menu-item-price">{{ number_format($item->price, 0, ',', '.') }} đ</div>
                    <div class="menu-item-desc">{{ $item->description }}</div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</main>

<footer>
    <div class="footer-bottom">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <p>Copyrights © 2021 AT06 Food. Database: restaurant.sql</p>
        </div>
    </div>
</footer>

</body>
</html>

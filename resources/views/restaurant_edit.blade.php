<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Món Ăn - AT06 FOODS</title>
    <link rel="stylesheet" href="{{ asset('at06_demo/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Playfair+Display:wght@400;700&family=Roboto+Slab:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .edit-container { max-width: 800px; margin: 50px auto; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: 1px solid #ddd; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; font-family: 'Oswald', sans-serif; text-transform: uppercase; font-size: 14px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 15px; }
        .btn-update { background-color: var(--primary-color); color: #000; border: none; padding: 12px 30px; font-weight: 700; text-transform: uppercase; cursor: pointer; font-family: 'Oswald', sans-serif; width: 100%; font-size: 16px; margin-top: 10px; }
        .error-field { color: #e74c3c; font-size: 13px; margin-top: 5px; display: block; }
        .current-img { width: 150px; height: 100px; object-fit: cover; border-radius: 4px; margin-bottom: 10px; border: 1px solid #ddd; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #666; text-decoration: none; font-size: 14px; }
        .back-link:hover { color: var(--primary-color); }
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
                <li><a href="{{ url('/restaurant/manage') }}" class="active">Quản Lý</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="edit-container">
    <a href="{{ url('/restaurant/manage') }}" class="back-link"><i class="fas fa-arrow-left"></i> Quay lại danh sách</a>
    <h2 class="menu-category-title" style="margin-top: 0;">Chỉnh Sửa Món Ăn</h2>

    @if($errors->any())
        <div style="color: #fff; background: #e74c3c; padding: 15px; margin-bottom: 20px; border-radius: 4px; font-size: 14px;">
            <strong>Lỗi cập nhật:</strong>
            <ul style="margin: 5px 0 0 15px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/restaurant/update/' . $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Tên món ăn</label>
            <input type="text" name="name" value="{{ old('name', $item->name) }}">
            @error('name') <span class="error-field">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Mô tả chi tiết</label>
            <textarea name="description" rows="4">{{ old('description', $item->description) }}</textarea>
            @error('description') <span class="error-field">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Giá tiền (VNĐ)</label>
            <input type="number" name="price" value="{{ old('price', $item->price) }}">
            @error('price') <span class="error-field">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Hình ảnh hiện tại</label>
            @php
                $img = $item->image;
                $url = (str_starts_with($img, 'http')) ? $img : asset('at06_demo/images/' . $img);
            @endphp
            <div><img src="{{ $url }}" class="current-img" alt=""></div>
            
            <label style="margin-top: 15px;">Thay đổi ảnh (Tải lên hoặc dán link)</label>
            <input type="file" name="image_file" style="margin-bottom: 10px;">
            <input type="text" name="image_url" placeholder="Hoặc dán URL ảnh mới tại đây..." value="{{ old('image_url') }}">
            @error('image_file') <span class="error-field">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Danh mục</label>
            <select name="category_id">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $item->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <span class="error-field">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn-update">Cập Nhật Món Ăn</button>
    </form>
</div>

<footer>
    <div class="footer-bottom">
        <p>Copyright © 2026 AT06 Admin System</p>
    </div>
</footer>

</body>
</html>

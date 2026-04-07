<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Menu - AT06 FOODS</title>
    <link rel="stylesheet" href="{{ asset('at06_demo/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Playfair+Display:wght@400;700&family=Roboto+Slab:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .manage-container { display: flex; gap: 40px; padding: 40px; max-width: 1400px; margin: 0 auto; background: #fff; }
        .list-side { flex: 2; border-right: 1px solid #eee; padding-right: 40px; }
        .form-side { flex: 1; position: sticky; top: 120px; height: fit-content; background: #f9f9f9; padding: 25px; border-radius: 8px; border: 1px solid #ddd; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; font-family: 'Oswald', sans-serif; font-size: 14px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        
        .error-top { color: #fff; background: #e74c3c; padding: 10px; margin-bottom: 15px; font-size: 13px; border-radius: 4px; }
        .error-field { color: #e74c3c; font-size: 12px; margin-top: 3px; display: block; }
        .is-invalid { border-color: #e74c3c !important; }
        .success-msg { color: #fff; background: #2ecc71; padding: 10px; margin-bottom: 15px; font-size: 13px; border-radius: 4px; }
        
        .btn-submit { background-color: var(--primary-color); color: #000; border: none; padding: 10px; font-weight: 700; text-transform: uppercase; cursor: pointer; width: 100%; font-family: 'Oswald', sans-serif; }
        
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .admin-table th, .admin-table td { text-align: left; padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        .admin-table th { background: #f4f4f4; font-family: 'Oswald', sans-serif; text-transform: uppercase; }
        .admin-table img { width: 40px; height: 40px; object-fit: cover; border-radius: 4px; }
        
        .cat-badge { padding: 3px 8px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .bad-bm { background: #ffeaa7; color: #d35400; }
        .bad-cd { background: #fab1a0; color: #c0392b; }
        .bad-bp { background: #81ecec; color: #008b8b; }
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

<div class="manage-container">
    <div class="list-side">
        <h2 class="menu-category-title" style="margin-top: 0;">Danh Sách Món Ăn</h2>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên Món</th>
                    <th>Danh Mục</th>
                    <th>Giá</th>
                    <th>Mô Tả</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($all_items as $item)
                <tr>
                    <td>
                        @php
                            $imageSource = $item->image;
                            if (!str_starts_with($imageSource, 'http')) {
                                $imageSource = asset('at06_demo/images/' . $imageSource);
                            }
                        @endphp
                        <img src="{{ $imageSource }}" alt="">
                    </td>
                    <td><strong>{{ $item->name }}</strong></td>
                    <td>
                        @php
                            $class = 'bad-bm';
                            if($item->category && $item->category->name == 'Cơm Dĩa') $class = 'bad-cd';
                            if($item->category && $item->category->name == 'Bún phở') $class = 'bad-bp';
                        @endphp
                        <span class="cat-badge {{ $class }}">{{ $item->category->name ?? 'N/A' }}</span>
                    </td>
                    <td>{{ number_format($item->price, 0, ',', '.') }}đ</td>
                    <td><small>{{ Str::limit($item->description, 50) }}</small></td>
                    <td>
                        <div style="display: flex; gap: 10px;">
                            <a href="{{ url('/restaurant/edit/' . $item->id) }}" style="color: #3498db;"><i class="fas fa-edit"></i></a>
                            <form action="{{ url('/restaurant/delete/' . $item->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa không?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #e74c3c; cursor: pointer; padding: 0;"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="form-side">
        <h3 style="font-family: 'Oswald', sans-serif; text-transform: uppercase; margin-bottom: 20px; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">Thêm Món Mới</h3>

        @if($errors->any())
            <div class="error-top">
                <strong>Lỗi nhập liệu:</strong>
                <ul style="padding-left: 15px; margin-top: 5px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="success-msg">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/restaurant/store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Tên món ăn</label>
                <input type="text" name="name" value="{{ old('name') }}" class="{{ $errors->has('name') ? 'is-invalid' : '' }}">
                @error('name') <span class="error-field">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" rows="2" class="{{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description') }}</textarea>
                @error('description') <span class="error-field">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Giá (VNĐ)</label>
                <input type="number" name="price" value="{{ old('price') }}" class="{{ $errors->has('price') ? 'is-invalid' : '' }}">
                @error('price') <span class="error-field">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Hình Ảnh (Tải lên hoặc dán link)</label>
                <input type="file" name="image_file" class="{{ $errors->has('image_file') ? 'is-invalid' : '' }}" style="margin-bottom: 5px;">
                <input type="text" name="image_url" placeholder="Hoặc dán URL ảnh tại đây..." value="{{ old('image_url') }}" class="{{ $errors->has('image_url') ? 'is-invalid' : '' }}">
                @error('image_file') <span class="error-field">{{ $message }}</span> @enderror
                @error('image_url') <span class="error-field">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Danh mục</label>
                <select name="category_id" class="{{ $errors->has('category_id') ? 'is-invalid' : '' }}">
                    <option value="">-- Chọn --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <span class="error-field">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn-submit">Lưu Món Ăn</button>
        </form>
</div>
</div>

<footer>
    <div class="footer-bottom">
        <p>Copyright © 2026 AT06 Manage System</p>
    </div>
</footer>

</body>
</html>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Món Ăn - AT06 FOODS</title>
    <link rel="stylesheet" href="{{ asset('at06_demo/css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Playfair+Display:wght@400;700&family=Roboto+Slab:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .form-container { max-width: 600px; margin: 50px auto; padding: 30px; background: #fff; border: 1px solid #ddd; border-radius: 5px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; font-family: 'Oswald', sans-serif; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .error-top { color: white; background: #e74c3c; padding: 15px; border-left: 5px solid #c0392b; margin-bottom: 20px; border-radius: 4px; }
        .error-field { color: #e74c3c; font-size: 13px; margin-top: 5px; display: block; }
        .is-invalid { border-color: #e74c3c !important; }
        .success-msg { color: white; background: #2ecc71; padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .btn-submit { background-color: var(--primary-color); color: #000; border: none; padding: 12px 25px; font-weight: 700; text-transform: uppercase; cursor: pointer; display: block; width: 100%; font-family: 'Oswald', sans-serif; }
    </style>
    <title>Thêm món ăn mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Thêm món ăn mới</h4>
        </div>
        <div class="card-body">
            <!-- Hiển thị thông báo lỗi tổng quát ở trên cùng -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

<header>
    <div class="container">
        <nav class="main-nav">
            <ul>
                <li><a href="{{ url('/demo-at06') }}">Trang chủ</a></li>
                <li><a href="{{ url('/restaurant/menu') }}">Menu Năng Cao</a></li>
            </ul>
        </nav>
    </div>
</header>
            <form action="/restaurant/store" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Tên món ăn</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

<div class="form-container">
    <h2 class="menu-category-title" style="margin: 0 0 30px 0;">Thêm Món Ăn Mới</h2>
                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

    @if($errors->any())
        <div class="error-top">
            <strong>Có lỗi xảy ra!</strong>
            <ul style="margin: 10px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Giá (VNĐ)</label>
                        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}">
                        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Danh mục</label>
                        <select name="category" class="form-select @error('category') is-invalid @enderror">
                            <option value="">-- Chọn danh mục --</option>
                            <option value="Bánh mì" {{ old('category') == 'Bánh mì' ? 'selected' : '' }}>Bánh mì</option>
                            <option value="Cơm Dĩa" {{ old('category') == 'Cơm Dĩa' ? 'selected' : '' }}>Cơm Dĩa</option>
                            <option value="Bún phở" {{ old('category') == 'Bún phở' ? 'selected' : '' }}>Bún phở</option>
                        </select>
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

    @if(session('success'))
        <div class="success-msg">
            {{ session('success') }}
        </div>
    @endif
                <div class="mb-3">
                    <label class="form-label">Tải ảnh lên</label>
                    <input type="file" name="image_file" class="form-control @error('image_file') is-invalid @enderror">
                    @error('image_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

    <form action="{{ url('/restaurant/store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Tên món ăn</label>
            <input type="text" name="name" value="{{ old('name') }}" class="{{ $errors->has('name') ? 'is-invalid' : '' }}">
            @error('name')
                <span class="error-field">{{ $message }}</span>
            @enderror
        </div>
                <div class="mb-3 text-center">
                    <span class="text-muted">Hoặc</span>
                </div>

        <div class="form-group">
            <label>Mô tả</label>
            <textarea name="description" rows="3" class="{{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description') }}</textarea>
            @error('description')
                <span class="error-field">{{ $message }}</span>
            @enderror
        </div>
                <div class="mb-3">
                    <label class="form-label">Link ảnh (URL)</label>
                    <input type="text" name="image_url" class="form-control" value="{{ old('image_url') }}">
                </div>

        <div class="form-group">
            <label>Giá (VNĐ)</label>
            <input type="number" name="price" value="{{ old('price') }}" class="{{ $errors->has('price') ? 'is-invalid' : '' }}">
            @error('price')
                <span class="error-field">{{ $message }}</span>
            @enderror
                <button type="submit" class="btn btn-success w-100">Lưu món ăn</button>
            </form>
        </div>

        <div class="form-group">
            <label>Tên file ảnh (VD: product-img-1.jpg)</label>
            <input type="text" name="image" value="{{ old('image') }}" class="{{ $errors->has('image') ? 'is-invalid' : '' }}">
            @error('image')
                <span class="error-field">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Danh mục</label>
            <select name="category" class="{{ $errors->has('category') ? 'is-invalid' : '' }}">
                <option value="">-- Chọn danh mục --</option>
                <option value="Bánh mì" {{ old('category') == 'Bánh mì' ? 'selected' : '' }}>Bánh mì</option>
                <option value="Cơm Dĩa" {{ old('category') == 'Cơm Dĩa' ? 'selected' : '' }}>Cơm Dĩa</option>
                <option value="Bún phở" {{ old('category') == 'Bún phở' ? 'selected' : '' }}>Bún phở</option>
            </select>
            @error('category')
                <span class="error-field">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn-submit">Lưu Món Ăn</button>
    </form>
    </div>
</div>

</body>
</html>

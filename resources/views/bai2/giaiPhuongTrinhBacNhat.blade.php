<!doctype html>
<html lang="vi">
<head>
    <title>Bài Tập Cơ Bản</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS để làm giao diện đẹp hơn -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <!-- Thanh điều hướng giữa các tab -->
                <div class="card-header bg-white">
                    <ul class="nav nav-tabs card-header-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link {{ (session('active_tab', $active_tab ?? 'solve') == 'solve') ? 'active' : '' }}" 
                               id="solve-tab" data-toggle="tab" href="#solve" role="tab">Giải phương trình bậc nhất</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ (session('active_tab', $active_tab ?? 'solve') == 'calc') ? 'active' : '' }}" 
                               id="calc-tab" data-toggle="tab" href="#calc" role="tab">Bảng tính</a>
                        </li>
                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        
                        <!-- Tab 1: Giải phương trình bậc nhất -->
                        <div class="tab-pane fade {{ (session('active_tab', $active_tab ?? 'solve') == 'solve') ? 'show active' : '' }}" 
                             id="solve" role="tabpanel">
                            <h5 class="card-title">Giải phương trình bậc nhất (ax + b = 0)</h5>
                            <form action="{{ route('solve') }}" method="POST" id="solveForm">
                                @csrf
                                <div class="form-group">
                                    <label>Hệ số a</label>
                                    <input type="text" name="a" id="input_a" value="{{ old('a', $a ?? '') }}" 
                                           class="form-control @error('a') is-invalid @enderror">
                                    @error('a')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>Hệ số b</label>
                                    <input type="text" name="b" id="input_b" value="{{ old('b', $b ?? '') }}" 
              ~                             class="form-control @error('b') is-invalid @enderror">
                                    @error('b')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Giải</button>
                                <!-- Nút làm mới sử dụng JavaScript -->
                                <button type="button" class="btn btn-secondary" onclick="resetForm('solveForm', 'input_a')">Làm mới</button>
                            </form>

                            <!-- Hiển thị kết quả giải phương trình nếu có -->
                            @if(isset($result))
                                <div class="alert alert-info mt-3 result-box">
                                    <strong>Kết quả:</strong> {{ $result }}
                                </div>
                            @endif
                        </div>

                        <!-- Tab 2: Bảng tính (Máy tính bỏ túi) -->
                        <div class="tab-pane fade {{ (session('active_tab', $active_tab ?? 'calc') == 'calc') ? 'show active' : '' }}" 
                             id="calc" role="tabpanel">
                            <h5 class="card-title">Bảng tính cơ bản</h5>
                            <form action="{{ route('calculate') }}" method="POST" id="calcForm">
                                @csrf
                                <div class="form-group">
                                    <label>Số thứ nhất</label>
                                    <input type="text" name="num1" id="input_num1" value="{{ old('num1', $num1 ?? '') }}" 
                                           class="form-control @error('num1') is-invalid @enderror">
                                    @error('num1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>Số thứ hai</label>
                                    <input type="text" name="num2" id="input_num2" value="{{ old('num2', $num2 ?? '') }}" 
                                           class="form-control @error('num2') is-invalid @enderror">
                                    @error('num2')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label class="d-block">Phép tính</label>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="op1" name="operation" value="add" class="custom-control-input" {{ old('operation', $operation ?? 'add') == 'add' ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="op1">+</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline"> 
                                        <input type="radio" id="op2" name="operation" value="sub" class="custom-control-input" {{ old('operation', $operation ?? '') == 'sub' ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="op2">-</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="op3" name="operation" value="mul" class="custom-control-input" {{ old('operation', $operation ?? '') == 'mul' ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="op3">x</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="op4" name="operation" value="div" class="custom-control-input" {{ old('operation', $operation ?? '') == 'div' ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="op4">/</label>
                                    </div>
                                    @error('operation')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Tính</button>
                                <button type="button" class="btn btn-secondary" onclick="resetForm('calcForm', 'input_num1')">Xóa trống</button>
                            </form>

                            <!-- Hiển thị kết quả tính toán nếu có -->
                            @if(isset($calc_result))
                                <div class="alert alert-success mt-3 result-box">
                                    <strong>Kết quả:</strong> {{ $num1 }} {{ $op_text }} {{ $num2 }} = {{ $calc_result }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Các thư viện bổ trợ cho Bootstrap -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

<script>
    /**
     * Hàm xóa các trường nhập liệu trong form
     * @param formId ID của form cần xóa
     * @param focusId ID của ô input cần focus sau khi xóa
     */
    function resetForm(formId, focusId) {
        const form = document.getElementById(formId);
        
        // Xóa giá trị các ô nhập liệu văn bản
        const inputs = form.querySelectorAll('input[type="text"]');
        inputs.forEach(input => {
            input.value = '';
            input.classList.remove('is-invalid'); // Xóa class báo lỗi Bootstrap
        });
        
        // Ẩn các thông báo lỗi cũ
        const feedback = form.querySelectorAll('.invalid-feedback');
        feedback.forEach(f => f.style.display = 'none');
        
        // Ẩn khu vực hiển thị kết quả cũ
        const results = document.querySelectorAll('.result-box');
        results.forEach(r => r.style.display = 'none');
        
        // Nếu là form máy tính, đặt lại phép tính mặc định là "Cộng"
        if (formId === 'calcForm') {
            document.getElementById('op1').checked = true;
        }
        
        // Đưa con trỏ chuột vào ô nhập liệu đầu tiên
        document.getElementById(focusId).focus();
    }
</script>

</body>
</html>
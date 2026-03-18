<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use App\Http\Controllers\Phb1Controller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Đây là nơi bạn có thể đăng ký các route cho ứng dụng của mình.
| Các route này được tải bởi RouteServiceProvider trong nhóm "web".
|
*/

// Trang chủ - hiển thị view welcome
Route::get('/', function () {
    return view('welcome');
});

// Route /hello - hiển thị view hello
Route::get('/hello', function () {
    return view('hello');
});

// Sử dụng UserController để hiển thị trang hello1
Route::get('/hello1', [UserController::class, 'show']);

// Nhóm các route liên quan đến giải phương trình và máy tính bỏ túi
// Trang chính hiển thị form giải phương trình bậc nhất và máy tính
Route::get('/giaiPhuongTrinhBacNhat', [Phb1Controller::class, 'index']);

// Xử lý logic giải phương trình bậc nhất (POST)
Route::post('/solve', [Phb1Controller::class, 'solve'])->name('solve');

// Nếu truy cập /solve bằng GET, chuyển hướng về trang nhập liệu
Route::get('/solve', function () {
    return redirect('/giaiPhuongTrinhBacNhat');
});

// Xử lý logic máy tính bỏ túi (POST)
Route::post('/calculate', [Phb1Controller::class, 'calculate'])->name('calculate');

// Nếu truy cập /calculate bằng GET, chuyển hướng về trang nhập liệu
Route::get('/calculate', function () {
    return redirect('/giaiPhuongTrinhBacNhat');
});
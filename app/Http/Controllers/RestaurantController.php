<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Restaurant;
use App\Http\Requests\StoreRestaurantRequest;

class RestaurantController extends Controller
{
    // Hiển thị menu phân theo category
    public function index()
    {
        $banh_mi = Restaurant::whereHas('category', function($q) { $q->where('name', 'Bánh mì'); })->get();
        $com_dia = Restaurant::whereHas('category', function($q) { $q->where('name', 'Cơm Dĩa'); })->get();
        $bun_pho = Restaurant::whereHas('category', function($q) { $q->where('name', 'Bún phở'); })->get();

        return view('demo_at06_menu_dynamic', compact('banh_mi', 'com_dia', 'bun_pho'));
    }

    // Hiển thị form input
    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('restaurant_create', compact('categories'));
    }

    // Hiển thị trang quản lý (List & Form side-by-side)
    public function manage()
    {
        $all_items = Restaurant::with('category')->orderBy('id', 'desc')->get();
        $categories = \App\Models\Category::all();
        return view('restaurant_manage', compact('all_items', 'categories'));
    }

    // Lưu dữ liệu vào bảng T_restaurant
    public function store(StoreRestaurantRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('at06_demo/images'), $fileName);
            $data['image'] = $fileName;
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        } else {
            return redirect()->back()->withErrors(['image_file' => 'Vui lòng tải ảnh lên hoặc dán link ảnh.'])->withInput();
        }

        Restaurant::create($data);
        return redirect()->back()->with('success', 'Món ăn đã được lưu và thêm vào danh sách thành công!');
    }

    // Chi tiết món ăn
    public function show($id)
    {
        $item = Restaurant::with('category')->findOrFail($id);
        $related = Restaurant::where('category_id', $item->category_id)
                    ->where('id', '!=', $id)
                    ->take(3)
                    ->get();
        return view('restaurant_detail', compact('item', 'related'));
    }

    // Trang sửa món ăn
    public function edit($id)
    {
        $item = Restaurant::findOrFail($id);
        $categories = \App\Models\Category::all();
        return view('restaurant_edit', compact('item', 'categories'));
    }

    // Cập nhật món ăn
    public function update(StoreRestaurantRequest $request, $id)
    {
        $item = Restaurant::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('at06_demo/images'), $fileName);
            $data['image'] = $fileName;
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        }

        $item->update($data);
        return redirect('/restaurant/manage')->with('success', 'Món ăn đã được cập nhật thành công!');
    }

    // Xóa món ăn
    public function destroy($id)
    {
        $item = Restaurant::findOrFail($id);
        $item->delete();
        return redirect()->back()->with('success', 'Món ăn đã được xóa thành công!');
    }
}

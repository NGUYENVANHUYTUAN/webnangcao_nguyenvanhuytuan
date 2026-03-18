<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Phb1Controller extends Controller
{
    /**
     * Hiển thị giao diện chính (form giải phương trình và máy tính)
     */
    public function index()
    {
        return view('bai2.giaiPhuongTrinhBacNhat');
    }

    /**
     * Xử lý giải phương trình bậc nhất ax + b = 0
     * @param Request $request Chứa dữ liệu từ form (hệ số a và b)
     */
    public function solve(Request $request)
    {
        // 1. Kiểm tra dữ liệu đầu vào (Validation)
        $request->validate([
            'a' => 'required|numeric',
            'b' => 'required|numeric',
        ], [
            'a.required' => 'Vui lòng nhập hệ số a',
            'a.numeric' => 'Hệ số a phải là một con số',
            'b.required' => 'Vui lòng nhập hệ số b',
            'b.numeric' => 'Hệ số b phải là một con số',
        ]);

        $a = $request->a;
        $b = $request->b;

        // 2. Logic giải phương trình
        if ($a == 0) {
            if ($b == 0) {
                // a = 0 và b = 0 => 0 = 0 (luôn đúng)
                $result = "Phương trình vô số nghiệm";
            } else {
                // a = 0 và b != 0 => b = 0 (vô lý)
                $result = "Phương trình vô nghiệm";
            }
        } else {
            // ax + b = 0 => x = -b/a
            $x = -$b / $a;
            $result = "Nghiệm của phương trình là x = " . round($x, 2);
        }

        // 3. Trả về view kèm theo kết quả
        return view('bai2.giaiPhuongTrinhBacNhat', [
            'result' => $result,
            'a' => $a,
            'b' => $b,
            'active_tab' => 'solve' // Đánh dấu tab đang hoạt động
        ]);
    }

    /**
     * Xử lý các phép tính cơ bản cho máy tính bỏ túi
     * @param Request $request Chứa dữ liệu (số thứ nhất, số thứ hai và phép tính)
     */
    public function calculate(Request $request)
    {
        // 1. Kiểm tra dữ liệu đầu vào
        $request->validate([
            'num1' => 'required|numeric',
            'num2' => 'required|numeric',
            'operation' => 'required|in:add,sub,mul,div',
        ], [
            'num1.required' => 'Vui lòng nhập số thứ nhất',
            'num1.numeric' => 'Số thứ nhất phải là một con số',
            'num2.required' => 'Vui lòng nhập số thứ hai',
            'num2.numeric' => 'Số thứ hai phải là một con số',
            'operation.required' => 'Vui lòng chọn phép tính',
            'operation.in' => 'Phép tính không hợp lệ',
        ]);

        $num1 = $request->num1;
        $num2 = $request->num2;
        $operation = $request->operation;
        $calc_result = 0;
        $op_text = "";

        // 2. Thực hiện phép tính dựa trên lựa chọn của người dùng
        switch ($operation) {
            case 'add':
                $calc_result = $num1 + $num2;
                $op_text = "+";
                break;
            case 'sub':
                $calc_result = $num1 - $num2;
                $op_text = "-";
                break;
            case 'mul':
                $calc_result = $num1 * $num2;
                $op_text = "x";
                break;
            case 'div':
                // Kiểm tra chia cho số 0
                if ($num2 == 0) {
                    return back()->withErrors(['num2' => 'Không thể chia cho số 0'])->withInput()->with('active_tab', 'calc');
                }
                $calc_result = $num1 / $num2;
                $op_text = "/";
                break;
        }

        // 3. Trả về view kèm theo kết quả tính toán
        return view('bai2.giaiPhuongTrinhBacNhat', [
            'calc_result' => round($calc_result, 2),
            'num1' => $num1,
            'num2' => $num2,
            'operation' => $operation,
            'op_text' => $op_text,
            'active_tab' => 'calc'
        ]);
    }
}
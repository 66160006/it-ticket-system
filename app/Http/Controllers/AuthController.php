<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // แสดงหน้า Login Form
    public function showLoginForm()
    {
        return view('auth.login');  // เราจะสร้างไฟล์นี้ในขั้นตอนถัดไป
    }

    // การล็อกอิน
    public function login(Request $request)
    {
        // Validate ข้อมูลที่ผู้ใช้กรอก
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // ลองล็อกอินโดยใช้ข้อมูลที่ผู้ใช้กรอก
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->intended('/');  // หากล็อกอินสำเร็จ จะกลับไปที่หน้าแรก
        }

        // ถ้าไม่สำเร็จ ให้กลับไปที่หน้า Login พร้อมข้อความผิดพลาด
        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ]);
    }

    // ฟังก์ชันสำหรับแสดงฟอร์มการสมัครสมาชิก
    public function showRegistrationForm()
    {
        return view('auth.register');  // เราจะสร้างไฟล์นี้ในขั้นตอนถัดไป
    }

    // ฟังก์ชันสำหรับการสมัครสมาชิก (การบันทึกข้อมูลผู้ใช้)
    public function register(Request $request)
    {
        // Validate ข้อมูลที่ผู้ใช้กรอก
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // สร้างผู้ใช้ใหม่ในฐานข้อมูล
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),  // เข้ารหัสรหัสผ่าน
        ]);

        // ล็อกอินอัตโนมัติหลังจากสมัครสมาชิก
        Auth::loginUsingId(User::where('email', $request->email)->first()->id);

        // รีไดเรกต์ไปที่หน้าแรกหลังจากสมัครสำเร็จ
        return redirect()->route('home');  // หรือหน้าอื่นๆ ที่คุณต้องการ
    }

    // ฟังก์ชันการออกจากระบบ (logout)
    public function logout()
    {
        Auth::logout();  // ทำการ logout
        return redirect('/');  // รีไดเรกต์ไปที่หน้าแรก
    }
}

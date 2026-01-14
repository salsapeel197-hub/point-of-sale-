<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * عرض صفحة تسجيل الدخول
     */
    public function showLoginForm()
    {
        return view('login');
    }
    
    /**
     * معالجة عملية تسجيل الدخول
     */
    public function login(Request $request)
    {
        // التحقق من البيانات المدخلة
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);
        
        // البحث عن المستخدم
        $user = User::where('username', $request->username)->first();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'اسم المستخدم غير صحيح'
            ], 401);
        }
        
        // التحقق من كلمة المرور
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'كلمة المرور غير صحيحة'
            ], 401);
        }
        
        // التحقق من حالة المستخدم
        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'الحساب غير مفعل'
            ], 401);
        }
        
        // تسجيل دخول المستخدم
        Auth::login($user, $request->remember);
        
        // إنشاء رمز الجلسة
        $token = $user->createToken('pos-token')->plainTextToken;
        
        // حفظ اسم المستخدم إذا طلب التذكر
        if ($request->remember) {
            $request->session()->put('saved_username', $user->username);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل الدخول بنجاح',
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'full_name' => $user->full_name,
                'role' => $user->role
            ],
            'token' => $token
        ]);
    }
    
    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل الخروج'
        ]);
    }
    
    /**
     * التحقق من حالة الدخول
     */
    public function checkAuth()
    {
        if (Auth::check()) {
            return response()->json([
                'authenticated' => true,
                'user' => Auth::user()
            ]);
        }
        
        return response()->json([
            'authenticated' => false
        ], 401);
    }
}
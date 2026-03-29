<?php

namespace App\Http\Controllers; // تعريف المسار الخاص بالكنترولر

use Illuminate\Http\Request; // استدعاء كلاس Request للحصول على بيانات الفورم

class FirstController extends Controller
{

    // دالة لعرض صفحة تسجيل الدخول
    public function showForm(){

        // عرض ملف الواجهة الموجود في resources/views/login.blade.php
        return view('lisa');

    }


    // دالة لمعالجة بيانات تسجيل الدخول
    public function login(Request $request){

        // الحصول على البريد من الفورم
        $email = $request->email;

        // الحصول على كلمة المرور من الفورم
        $password = $request->password;


        // هنا نتحقق من صحة البيانات (مثال بسيط فقط)
        if($email == "admin@gmail.com" && $password == "1234"){

            // إذا كانت البيانات صحيحة
            return "تم تسجيل الدخول بنجاح";

        }else{

            // إذا كانت البيانات خاطئة
            return "البريد أو كلمة المرور غير صحيحة";

        }

    }

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // បង្ហាញ Form Login
    public function showLoginForm()
    {
        // ប្រសិនបើ Login រួចហើយ ឲ្យ Redirect ទៅកាន់ Dashboard តែម្តង
        if (Session::has('user_id')) {
            return redirect()->route('hw6.dashboard');
        }

        return view('homework6.login');
    }

    // ដោះស្រាយ Logic Login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->input('username');
        // Hash password ជាមួយ MD5 តាមតម្រូវការ Homework
        $password = md5($request->input('password'));

        // ស្វែងរក User ក្នុង Database
        $user = DB::table('users')
                    ->where('username', $username)
                    ->where('password', $password)
                    ->first();

        if ($user) {
            // រក្សាទុកព័ត៌មាន User ទៅក្នុង Session (Default Session)
            Session::put('user_id', $user->id);
            Session::put('username', $user->username);
            Session::put('user_name', $user->name ?? $user->username);

            return redirect()->route('hw6.dashboard')->with('success', 'ចូលប្រើប្រាស់បានជោគជ័យ!');
        }

        return back()->withErrors(['login_error' => 'Username ឬ Password មិនត្រឹមត្រូវឡើយ!'])->withInput();
    }

    // ទំព័រ Dashboard បន្ទាប់ពី Login ជោគជ័យ (មាន Navbar)
    public function dashboard()
    {
        // ពិនិត្យ Session ថាបាន Login ឬនៅ
        if (!Session::has('user_id')) {
            return redirect()->route('hw6.login')->withErrors(['login_error' => 'សូម Login ជាមុនសិន!']);
        }

        return view('homework6.dashboard');
    }

    // Logic សម្រាប់ Logout (Clear Session)
    public function logout()
    {
        // លុប Session ទាំងអស់ដែលបាន Store ពេល Login
        Session::forget(['user_id', 'username', 'user_name']);
        // ឬអាចប្រើ Session::flush(); ដើម្បី Clear ទាំងអស់

        return redirect()->route('hw6.login')->with('success', 'ចាកចេញបានជោគជ័យ!');
    }
}
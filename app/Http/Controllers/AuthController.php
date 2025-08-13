<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    //Mengakses Halaman Login
    public function LoginPage(){
        return view('Auth.Login');
    }

    // Logic Untuk Menentukan Role Akses Users
    public function LoginPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:5',
        ]);
    
        $user = User::where('Email_Karyawan', $request->email)->first();
    
        Log::info('Login attempt for email: ' . $request->email);
    
        if ($user && Hash::check($request->password, $user->Password)) {
            Auth::login($user);
    
            Log::info('User logged in: ' . $user->Email_Karyawan . ', Role: ' . $user->Role);
    
            Log::info('Session after login: ' . session()->getId());
            Log::info('Auth check after login: ' . (Auth::check() ? 'User is logged in' : 'User is not logged in'));
    
            $role = $user->Role;
    
            // Redirect berdasarkan role
            Log::info('Redirecting based on role: ' . $role);
            if ($role === 'Admin') {
                return redirect()->route('Admin.dashboard');
            } elseif ($role === 'Employee') {
                return redirect()->route('Karyawan.dashboard');
            } elseif ($role === 'Manager') {
                return redirect()->route('Manager.dashboard');
            } else {
                return redirect()->route('Login.page')->withErrors(['message' => 'Role Tidak Terdaftar. Hubungi IT Admin']);
            }
        } else {
            Log::warning('Login failed for email: ' . $request->email . ' - Invalid credentials');
    
            return back()->withErrors([
                'email' => 'Email atau password anda salah.',
            ]);
        }
    }
    

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('Login.page');
    }

    //Mengakses Halaman Login Khusus Portal Vendor
    public function LoginVendorPage(){
        return view('Auth.LoginVendor');
    }

    // Proses Login Vendor
    public function LoginVendor(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $vendor = Vendor::where('Email_Vendor', $request->email)->first();

        if ($vendor && Hash::check($request->password, $vendor->Password)) {
            if ($vendor->Status_Vendor === 'Active') {
                // Simpan informasi ke session
                Session::put('vendor', [
                    'Kode_Vendor' => $vendor->Kode_Vendor,
                    'Nama_Vendor' => $vendor->Nama_Vendor,
                    'Status_Vendor' => $vendor->Status_Vendor,
                ]);

                return redirect()->route('Vendor.Orders')->with('success', 'Login successful!');
            }

            return back()->withErrors(['email' => 'Your account is not active. Please contact support.']);
        }

        // Jika email/password salah
        return back()->withErrors(['email' => 'Email or password is incorrect.']);
    }

    public function LogoutVendor()
    {
        Auth::logout();
        return redirect()->route('Login.VendorPage');
    }





}

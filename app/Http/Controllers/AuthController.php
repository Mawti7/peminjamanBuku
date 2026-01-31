<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index(){
    return view('auth.auth');
}
    public function login(Request $request) {
        $validate = $request->validate([
            'username_login' => 'required',
            'password_login' => 'required'
        ]);

        try {
            $credentials = [
                'username' => $validate['username_login'],
                'password' => $validate['password_login']
            ];

            if(!Auth::attempt($credentials)){
                return redirect()->back()->with('error','Username Atau Password Salah');
            }

            $request->session()->regenerate();

            return redirect()->route('dashboard');
        } catch(Exception $e){
            return redirect()->back()->with('error', 'Gagal Melakukan Logout ');
        }
    }
     public function logout(Request $request) {
            try {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login');
            } catch(Exception $e){
                return redirect()->route('dashboard')->with('error', 'Gagal Melakukan Logout ');
            }
     }

     public function register(Request $request) {
        $request->session()->flash('halaman_register',true);

        $validate = $request->validate ([
            'nama' => 'required|min:3',
            'username' => 'required|min:3|unique:user,username',
            'password' => 'required|min:3|confirmed'
        ]);
        try {
            $validate['password'] = Hash::make($validate['password']);
            $validate['role_id'] = 2;  // otomatis menjadi user
            User::create($validate);

            Auth::attempt($request->only('username','password'));

            return redirect()->route('dashboard');
        } catch(Exception $e){
            return redirect()->back()->with('error', 'Gagal Melakukan Registrasi')->with('halaman_register',true);
        }
     }
}

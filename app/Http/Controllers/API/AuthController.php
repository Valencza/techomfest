<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerApi(Request $request){
        $validatedData = $request->validate([
            'nama' => 'required|max:255', 
            'email' => 'required|unique:users',
            'password' => 'required',
            'nim' => 'required|max:10',
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);
        $validatedData['level'] = 3;
        $validatedData['nama'] = $validatedData['nama'];
        $validatedData['nomor_induk'] = $validatedData['nim'];

        User::create($validatedData);
        return response()->json(['message' => 'Registrasi berhasil'], 201);
    }

    public function loginApi(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        $user = User::where('email', $credentials['email'])->first();
    
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }
        
        $ability = ["auth_token" => ["read", "create", "update", "delete"]];
        $token = $user->createToken('auth_token', $ability['auth_token'])->plainTextToken;    
    
        return response()->json([
            'message' => 'Login berhasil',
            'token' => $token,
            'redirect' => '/dashboard',
            'app_url' => config('app.url')
        ], 200);
    }    

    public function logoutApi(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logout berhasil'], 200);
    }

    public function resetPasswordApi(Request $request){
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        if (!Hash::check($request->old_password, auth()->user()->password)) {
            return response()->json(['message' => 'Password lama salah'], 400);
        }

        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json(['message' => 'Password berhasil diubah'], 200);
    }

    public function dashboardApi(){
        $data['menu_aktif'] = "dashboard";
        return view('page.dashboard', $data);
        // return response()->json([
        //     'message' => 'Dashboard berhasil diakses',
        //     'data' => [
        //         'menu_aktif' => 'dashboard',
        //     ]
        // ]);
    }

}

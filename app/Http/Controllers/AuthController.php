<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function register()
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return view('register');
    }

    public function registerStore(Request $request)
    {
        $messages = [
            'attributes' => [
                'nama' => __('nama'),
                'password' => __('password'),
                'nim' => __('nim'),
                'level' => __('kelas'),
            ],
        ];

        $validatedData = $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|unique:users',
            'password' => 'required|min:6',
            'nim' => 'required|max:10',
            'level' => 'required'
        ], [], $messages['attributes']);

        $validatedData['password'] = Hash::make($validatedData['password']);
        $validatedData['level'] = $validatedData['level'];
        $validatedData['nama'] = $validatedData['nama'];
        $validatedData['nomor_induk'] = $validatedData['nim'];

        $user = User::create($validatedData);

        Profile::create([
            'user_id' => $user->id,
            'level_id' => 1,
            'avatar_id'=> 1,
        ]);

        return redirect('/register')->with('notif', '<div class="alert alert-success">' . __("depan")["registrasi berhasil"] . '</div>');
    }

    public function login()
    {
        if (Auth::check()) {
            if (Auth::user()->level == '1') {
                return redirect('/admin/dashboard');
            } elseif (Auth::user()->level == '2') {
                return redirect('/asesor/dashboard');
            } elseif (Auth::user()->level == '3') {
                return redirect('/peserta/dashboard');
            }
            // return redirect('/dashboard');
        }

        return view('login');
    }

    public function loginProccess(Request $request)
    {
        $messages = [
            'attributes' => [
                'password' => __('password'),
            ],
        ];

        $credentials = request()->validate([
            'email' => 'required|min:5',
            'password' => 'required|min:5',
        ], [], $messages['attributes']);

        if (Auth::attempt($credentials)) {
            request()->session()->regenerate();

            if (Auth::user()->level == '1') {
                return redirect('/admin/dashboard');
            } elseif (Auth::user()->level == '2') {
                return redirect('/asesor/dashboard');
            } elseif (Auth::user()->level != '1' || Auth::user()->level != '2') {
                return redirect('/peserta/dashboard');
            }
            // return redirect()->intended('/dashboard');
        }

        return back()->with('notif', '<div class="alert alert-danger">' . __("depan")["kesalahan login"] . '</div>')->onlyInput('email');
    }

    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    }

    public function resetPassword()
    {
        return view('page.user.reset_password');
    }

    public function resetPasswordProccess(Request $request)
    {
        $messages = [
            'attributes' => [
                'old_password' => __('depan')['old pass'],
                'new_password' => __('depan')['new pass'],
            ],
        ];

        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed|min:6',
        ], [], $messages['attributes']);


        #Match The Old Password
        if (!Hash::check($request->old_password, auth()->user()->password)) {
            return back()->with('notif', '<div class="alert alert-danger">' . __('depan')['old pass salah'] . '</div>');
        }


        #Update the new Password
        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('notif', '<div class="alert alert-success">' . __('depan')['reset'] . '</div>');
    }

    public function dashboard()
    {
        $data['menu_aktif'] = "dashboard";
        return view('page.dashboard', $data);
    }

    public function themesChange()
    {
        session('themes', request('to'));

        return redirect('dashboard');
    }

    public function profileIndex()
    {
        $user = Auth::user();

        $data['menu_aktif'] = "profile";
        $data['data'] = $user;
        return view('page.user.profile', $data);
    }

    public function profileUpdate()
    {
        $user = User::find(request('id'));

        $messages = [
            'attributes' => [
                'nama' => __('nama'),
                'password' => __('password'),
                'level' => __('level'),
                "nim" => __("nim"),
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id), // Cek email unik kecuali ID pengguna saat ini
            ],
            'nama' => 'required|max:255',
            'password' => 'nullable|min:6',
            'nim' => 'max:10',
        ], [], $messages['attributes']);

        $update = [
            'nama' => $validatedData['nama'],
            'email' => $validatedData['email'],
        ];

        if ($user->level != '1' && $user->level != '2') {
            $update['nomor_induk'] = $validatedData['nim'];
        }

        if (strlen(request('password')) > 5) {
            $update['password'] = Hash::make($validatedData['password']);
        }

        $user->update($update);

        return redirect()->to('/profile')->with('notif', __("user application") . " " . __("notification")["edited successfully"]);
    }
}

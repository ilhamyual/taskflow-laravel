<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

// buat forgot password dan reset password
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

// buat validasi password lebih aman
use Illuminate\Validation\Rules\Password as PasswordRule;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        $request->merge([
            'name' => trim($request->name),
            'email' => Str::lower(trim($request->email)),
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'confirmed',
                PasswordRule::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email, // email sudah lowercase dari merge di atas
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Account created successfully. Please sign in.');
    }

    public function login(Request $request)
    {
        $request->merge([
            'email' => Str::lower(trim($request->email)),
        ]);

        $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
            'password' => ['required'],
        ]);

        $credentials = [
            'email' => $request->email, // email sudah lowercase
            'password' => $request->password,
        ];

        $remember = $request->boolean('remember'); // artinya Laravel mengecek apakah checkbox remember dicentang atau tidak. centang=true

        if (Auth::attempt($credentials, $remember)) { // Login pakai email dan password - aktifkan remember me kalau checkbox dicentang
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // buat forget password
    public function sendResetLink(Request $request)
    {
        $request->merge([
            'email' => Str::lower(trim($request->email)),
        ]);

        $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
        ]);

        $status = Password::sendResetLink([
            'email' => $request->email, // email reset password sudah lowercase
        ]);

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', 'Link reset password sudah dikirim. Silakan cek email atau Mailtrap.')
            : back()->withErrors([
                'email' => 'Email tidak ditemukan.',
            ]);
    }

    // ini untuk reset password
    public function resetPassword(Request $request)
    {
        $request->merge([
            'email' => Str::lower(trim($request->email)),
        ]);

        $request->validate([
            'token' => ['required'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
            'password' => [
                'required',
                'confirmed',
                PasswordRule::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        $status = Password::reset(
            [
                'email' => $request->email, // email dari link reset sudah lowercase
                'password' => $request->password,
                'password_confirmation' => $request->password_confirmation,
                'token' => $request->token,
            ],
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Password berhasil direset. Silakan login.')
            : back()->withErrors([
                'email' => 'Token reset password tidak valid atau sudah expired.',
            ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
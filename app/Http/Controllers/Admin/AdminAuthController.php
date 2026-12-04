<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use App\Http\Requests\Admin\UpdatePasswordRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    /**
     * Сторінка входу.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()
                ->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Авторизація.
     */
    public function login(
        LoginRequest $request
    ) {
        $data = $request->validated();

        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
        ];

        if (
            Auth::attempt(
                $credentials,
                $data['remember']
            )
        ) {
            $request
                ->session()
                ->regenerate();

            return redirect()
                ->intended(
                    route('admin.dashboard')
                );
        }

        throw ValidationException::withMessages([
            'email' =>
                'Неправильний email або пароль.',
        ]);
    }

    /**
     * Сторінка зміни пароля.
     */
    public function showChangePassword()
    {
        return view(
            'admin.auth.password'
        );
    }

    /**
     * Зміна пароля.
     */
    public function updatePassword(
        UpdatePasswordRequest $request
    ) {
        $data = $request->validated();

        $request
            ->user()
            ->update([
                'password' =>
                    Hash::make(
                        $data['password']
                    ),
            ]);

        return back()->with(
            'success',
            'Пароль успішно змінено.'
        );
    }

    /**
     * Вихід.
     */
    public function logout(
        Request $request
    ) {
        Auth::logout();

        $request
            ->session()
            ->invalidate();

        $request
            ->session()
            ->regenerateToken();

        return redirect()
            ->route('admin.login');
    }
}

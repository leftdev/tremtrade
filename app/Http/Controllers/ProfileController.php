<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile.show', ['user' => Auth::user()]);
    }

    public function updateInfo(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'timezone' => ['required', 'string', 'timezone:all'],
        ]);

        $user->fill($validated)->save();

        return back()->with('success_info', 'Informações atualizadas com sucesso.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ], [
            'current_password.current_password' => 'A senha atual está incorreta.',
            'password.confirmed' => 'A confirmação da nova senha não confere.',
            'password.min' => 'A senha deve ter no mínimo 8 caracteres.',
        ]);

        Auth::user()->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success_password', 'Senha alterada com sucesso.');
    }

    public function updateNotifications(Request $request)
    {
        Auth::user()->update([
            'notify_trades' => $request->boolean('notify_trades'),
            'notify_alerts' => $request->boolean('notify_alerts'),
        ]);

        return back()->with('success_notifications', 'Preferências de notificação salvas.');
    }
}

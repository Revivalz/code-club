<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth', ['mode' => 'in']);
    }

    public function showRegister()
    {
        return view('auth', ['mode' => 'up']);
    }

    public function login(Request $request)
    {
        $data = $request->validate(
            ['email' => ['required', 'email'], 'password' => ['required']],
            ['email.required' => 'Ievadiet e-pastu.', 'email.email' => 'Ievadiet derīgu e-pasta adresi.', 'password.required' => 'Ievadiet paroli.']
        );
        $email = strtolower(trim($data['email']));

        if (Auth::guard('admin')->attempt(['email' => $email, 'password' => $data['password']])) {
            $request->session()->regenerate();
            return redirect()->route('admin.panel');
        }

        if (Auth::guard('member')->attempt(['email' => $email, 'password' => $data['password'], 'is_active' => true])) {
            $request->session()->regenerate();
            return redirect()->route('events.index');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Nepareizs e-pasts vai parole.']);
    }

    public function register(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:60'],
            'last_name'  => ['required', 'string', 'max:60'],
            'email'      => ['required', 'email', 'max:150', 'unique:members,email', 'unique:admins,email'],
            'password'   => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'first_name.required' => 'Ievadiet vārdu.',
            'last_name.required'  => 'Ievadiet uzvārdu.',
            'email.required'      => 'Ievadiet e-pastu.',
            'email.email'         => 'Ievadiet derīgu e-pasta adresi, piem. vards@epasts.lv.',
            'email.unique'        => 'Šis e-pasts jau ir reģistrēts.',
            'password.required'   => 'Ievadiet paroli.',
            'password.min'        => 'Parole ir pārāk īsa (vismaz 6 simboli).',
            'password.confirmed'  => 'Paroles nesakrīt.',
        ]);

        $member = Member::create([
            'first_name'    => trim($data['first_name']),
            'last_name'     => trim($data['last_name']),
            'email'         => $data['email'],
            'password_hash' => Hash::make($data['password']),
        ]);

        Auth::guard('member')->login($member);
        $request->session()->regenerate();

        return redirect()->route('events.index');
    }

    public function logout(Request $request)
    {
        Auth::guard('member')->logout();
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

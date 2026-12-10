<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentAuthController extends Controller
{
    /**
     * Self-registration disabled: member accounts are created by Admin.
     */
    public function showRegisterForm(): RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isStudent()
                ? redirect()->route('student.dashboard')
                : redirect()->route('dashboard');
        }

        return redirect()->route('login')
            ->with('info', 'Akun member Visi Academy dibuatkan oleh Admin. Silakan hubungi Admin untuk pendaftaran.');
    }

    /**
     * Self-registration disabled: member accounts are created by Admin.
     */
    public function register(Request $request): RedirectResponse
    {
        return redirect()->route('login')
            ->with('info', 'Akun member Visi Academy dibuatkan oleh Admin. Silakan hubungi Admin untuk pendaftaran.');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:client,provider,serviceman'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'is_active' => true,
            'is_verified' => false,
        ]);

        // Set role-specific profile data
        $profileData = [];
        switch ($request->role) {
            case 'provider':
                $profileData = [
                    'business_name' => '',
                    'business_type' => '',
                    'experience_years' => 0,
                    'specializations' => [],
                    'portfolio_url' => '',
                    'certifications' => [],
                ];
                break;
            case 'serviceman':
                $profileData = [
                    'skills' => [],
                    'experience_years' => 0,
                    'availability' => 'full_time',
                    'hourly_rate' => 0,
                    'certifications' => [],
                ];
                break;
            case 'client':
                $profileData = [
                    'company_name' => '',
                    'industry' => '',
                    'company_size' => '',
                    'preferred_contact_method' => 'email',
                ];
                break;
        }
        
        $user->update(['profile_data' => $profileData]);

        event(new Registered($user));

        Auth::login($user);

        // Redirect based on role
        switch ($user->role) {
            case 'provider':
                return redirect()->route('provider.dashboard');
            case 'serviceman':
                return redirect()->route('serviceman.dashboard');
            case 'client':
            default:
                return redirect()->route('client.dashboard');
        }
    }
}

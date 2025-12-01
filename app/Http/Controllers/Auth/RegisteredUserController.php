<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|string|email|max:255|unique:'.User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'type' => 'required|in:company,applicant',
            'company_name' => 'required_if:type,company|string|max:255|nullable',
            'industry' => 'required_if:type,company|string|max:255|nullable',
            'full_name' => 'required_if:type,applicant|string|max:255|nullable',
            'phone' => 'required_if:type,applicant|string|max:255|nullable',
        ]);

        $userData = [
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'type' => $request->type,
        ];

        if ($request->type === 'company') {
            $userData['name'] = $request->company_name;
            $userData['company_name'] = $request->company_name;
            $userData['industry'] = $request->industry;
        } else {
            $userData['name'] = $request->full_name;
            $userData['full_name'] = $request->full_name;
            $userData['phone'] = $request->phone;
        }

        $user = User::create($userData);

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::redirectTo($request));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request, CartService $cartService)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $guestToken = session('void_cart_token');

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'The provided archive credentials do not match our records.']);
        }

        $request->session()->regenerate();

        // Merge guest cart into authenticated user's cart if applicable
        $guestCart = $guestToken ? \App\Models\Cart::with('items')
            ->whereNull('user_id')
            ->where('session_id', $guestToken)
            ->first() : null;

        if ($guestCart && $guestCart->items->isNotEmpty()) {
            $userCart = $cartService->getCart();
            foreach ($guestCart->items as $item) {
                $existing = $userCart->items()->where('product_variant_id', $item->product_variant_id)->first();
                if ($existing) {
                    $existing->update(['quantity' => $existing->quantity + $item->quantity]);
                } else {
                    $item->update(['cart_id' => $userCart->id]);
                }
            }
            $guestCart->delete();
        }

        if (Auth::user()->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Welcome back to the VOID DEPT. Backoffice.');
        }

        return redirect()->intended(route('account.index'))->with('success', 'Signed in to VOID DEPT.');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request, CartService $cartService)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $guestToken = session('void_cart_token');

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => 'customer',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $guestCart = $guestToken ? \App\Models\Cart::whereNull('user_id')->where('session_id', $guestToken)->first() : null;
        if ($guestCart) {
            $guestCart->update([
                'user_id' => $user->id,
            ]);
        }

        return redirect()->route('account.index')->with('success', 'Your VOID DEPT. membership has been created.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have signed out.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user) {
            return back()->with('status', 'If an account matches that email address, a password reset link has been generated.');
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);
        logger()->info('VOID DEPT. Password Reset Link', ['email' => $user->email, 'url' => $resetUrl]);

        return back()
            ->with('status', 'A password recovery link has been generated (dispatched to application log in local environment).')
            ->with('dev_reset_url', app()->environment('local') ? $resetUrl : null);
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $validated['email'])->first();

        if (! $record || ! Hash::check($validated['token'], $record->token)) {
            return back()->withErrors(['email' => 'Invalid or expired password reset token.']);
        }

        if (now()->subMinutes(60)->gt($record->created_at)) {
            return back()->withErrors(['email' => 'Password reset token has expired. Please request a new one.']);
        }

        $user = User::where('email', $validated['email'])->firstOrFail();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        return redirect()->route('login')->with('success', 'Your password has been updated. Sign in with your new credentials.');
    }
}

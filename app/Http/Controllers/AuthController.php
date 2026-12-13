<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\PasswordResetToken;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    private const RESET_TOKEN_TTL_MINUTES = 30;

    /** Shared by register, password reset and "change password". */
    public static function passwordRule(): Password
    {
        return Password::min(8)->letters()->numbers()->max(200);
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = Str::lower(trim($credentials['email']));

        // Check the password first, so the "suspended" message never reveals that an email is registered.
        if (! Auth::validate($credentials)) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'Invalid email or password.']);
        }
        if (User::where('email', $credentials['email'])->value('status') === 'Suspended') {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'This account has been suspended.']);
        }
        Auth::attempt($credentials, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->intended(Auth::user()->homeUrl())
            ->with('toast', ['Welcome back!', 'success']);
    }

    public function showRegister()
    {
        return view('auth.register', ['registrationOpen' => SiteSetting::current()->allow_registration]);
    }

    public function register(Request $request)
    {
        if (! SiteSetting::current()->allow_registration) {
            return back()->withErrors(['email' => 'New registrations are temporarily disabled.']);
        }

        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', function ($attr, $value, $fail) {
                if (User::emailTaken($value)) {
                    $fail('An account with that email already exists.');
                }
            }],
            'password' => ['required', 'string', self::passwordRule()],
        ], ['email.unique' => 'An account with that email already exists.']);

        $user = User::create(['name' => trim($data['name']), 'email' => $data['email'], 'password' => $data['password']]);
        ActivityLog::record('user', "{$user->name} created a new account.", $user->id);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('toast', ['Account created — welcome to StudyCirclePak!', 'success']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function forgot(Request $request)
    {
        $email = Str::lower(trim((string) $request->validate(['email' => ['required', 'email']])['email']));
        $user = User::where('email', $email)->first();

        // Same response whether or not the account exists, so this can't be used to enumerate emails.
        $devResetUrl = null;
        if ($user) {
            $token = bin2hex(random_bytes(32));
            PasswordResetToken::create([
                'user_id' => $user->id,
                'token_hash' => hash('sha256', $token),
                'expires_at' => now()->addMinutes(self::RESET_TOKEN_TTL_MINUTES),
                'created_at' => now(),
            ]);
            $resetUrl = route('password.reset', ['token' => $token]);

            try {
                Mail::raw(
                    "Hi {$user->name},\n\nUse the link below to reset your StudyCirclePak password. It expires in "
                    . self::RESET_TOKEN_TTL_MINUTES . " minutes.\n\n{$resetUrl}\n\nIf you didn't request this, you can ignore this email.",
                    fn ($mail) => $mail->to($user->email)->subject('Reset your StudyCirclePak password'),
                );
            } catch (\Throwable $e) {
                Log::error('Password reset mail failed: ' . $e->getMessage());
            }

            // Only in debug mode: show the link on screen, since local dev usually has no mail server.
            if (config('app.debug')) {
                $devResetUrl = $resetUrl;
            }
        }

        return back()->with(['resetSentTo' => $email, 'devResetUrl' => $devResetUrl]);
    }

    public function showReset(Request $request)
    {
        return view('auth.reset-password', ['token' => (string) $request->query('token', '')]);
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'password' => ['required', 'string', self::passwordRule()],
        ]);

        $reset = PasswordResetToken::where('token_hash', hash('sha256', $data['token']))->first();
        if (! $reset || $reset->used_at || $reset->expires_at->isPast()) {
            return back()->withErrors(['password' => 'This reset link is invalid or has expired.']);
        }

        DB::transaction(function () use ($reset, $data) {
            $user = User::whereKey($reset->user_id)->firstOrFail();
            $user->password = $data['password'];
            $user->setRememberToken(Str::random(60)); // invalidates every "remember me" cookie
            $user->save();
            $reset->update(['used_at' => now()]);
            // Any other unused links for this account stop working too.
            PasswordResetToken::where('user_id', $user->id)->whereNull('used_at')->update(['used_at' => now()]);
        });

        return redirect()->route('password.reset')->with('resetDone', true);
    }
}

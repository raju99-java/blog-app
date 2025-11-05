<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Spatie\Permission\Models\Role;

class SocialiteController extends Controller
{
    public function redirectToProvider(string $provider)
    {
        try {
            return Socialite::driver($provider)->redirect();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Unable to connect with ' . ucfirst($provider) . '. Please try again.');
        }
    }

    public function handleProviderCallback(string $provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();

            if (!$socialUser->getEmail()) {
                return redirect()->route('login')
                    ->with('error', ucfirst($provider) . ' account does not have an email address.');
            }

            $user = User::firstOrCreate(
                ['email' => $socialUser->getEmail()],
                [
                    'name' => $socialUser->getName() ?: ($socialUser->getNickname() ?: 'User ' . Str::random(6)),
                    'password' => Hash::make(Str::random(32)),
                    'email_verified_at' => now(),
                ]
            );

            // Assign default 'user' role if user doesn't have any roles
            if ($user->roles->isEmpty()) {
                $userRole = Role::firstOrCreate(['name' => 'user']);
                $user->assignRole($userRole);
            }

            Auth::login($user, true);

            return redirect()->intended('/posts');
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Unable to login with ' . ucfirst($provider) . '. Please try again.');
        }
    }
}



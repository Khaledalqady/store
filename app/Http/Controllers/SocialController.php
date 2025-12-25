<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    public function index($provider){
        $user = Auth::user();

        /** @var \Laravel\Socialite\Two\AbstractProvider $socialiteProvider */
        $socialiteProvider = Socialite::driver($provider);
        $provider_user = $socialiteProvider->userFromToken($user->provider_token);
    }
}

<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class LoginResponse implements LoginResponseContract, RegisterResponseContract
{
    public function toResponse($request)
    {
        $user = auth()->user();

        
        if ($user && $user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        
        return redirect()->route('dashboard');
    }
}

<?php

namespace App\Http\Controllers;

use Laravel\Fortify\Fortify;

class AccountController extends Controller
{
    public function __invoke()
    {
        $this->title('Your Account');

        $this->data['user'] = auth()->user();
        $this->data['destination'] = $this->destination();

        return $this->view('account.edit');
    }

    private function destination(): ?string
    {
        if (session()->has('status')) {
            if (session('status') === Fortify::TWO_FACTOR_AUTHENTICATION_ENABLED) {
                return 'two-factor';
            }
        }

        if (session()->has('errors')) {
            $errors = session('errors');
            if ($errors->hasBag('confirmTwoFactorAuthentication')) {
                return 'two-factor';
            }
            if ($errors->hasBag('updateProfileInformation')) {
                return 'account';
            }
            if ($errors->hasBag('updatePassword')) {
                return 'password';
            }
        }

        return null;
    }
}

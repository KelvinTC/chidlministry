<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void

    {



        Schema::defaultStringLength(191);

        //Current User Password Validation

        Validator::extendImplicit('current_password', function ($attribute, $value, $parameters, $validator) {
            return Hash::check($value, auth()->user()->password);
        });

        // Password Histories Validation

        Validator::extendImplicit('password_history_id', function ($attribute, $value, $parameters, $validator) {

            /** @var User $user */
            $user = User::query()->where('id' ,'=' , $parameters)->first();
            $history = $user->passwords;
            foreach ($history as $item)
            {
                if (Hash::check($value, $item->password))
                {
                    return false;
                }
            }
            return !Hash::check($value, $user->password);

        } , 'You have used this password before');
    }
}

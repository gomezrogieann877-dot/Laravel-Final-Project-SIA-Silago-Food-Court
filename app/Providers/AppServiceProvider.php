<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        // Define Gate authorization for Admin Role-Based Access Control
        Gate::define('admin-only', function (User $user) {
            return $user->isAdmin();
        });

        // Define Gate authorization for Stall Master / Merchant Role-Based Access Control
        Gate::define('merchant-only', function (User $user) {
            return $user->isMerchant() && $user->food_stall_id !== null;
        });

        // Run migrations and seed merchant owners dynamically
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            
            // Check if merchant accounts exist; if not, seed them
            if (User::where('role', 'merchant')->count() === 0) {
                $stall1 = \App\Models\FoodStall::where('name', "Nene's Lutong Bahay")->first();
                if ($stall1) {
                    User::updateOrCreate(
                        ['email' => 'nene@silagofoodcourt.com'],
                        [
                            'name' => 'Nene Valenzuela',
                            'password' => \Illuminate\Support\Facades\Hash::make('merchant123'),
                            'role' => 'merchant',
                            'phone' => '+63 945 111 2222',
                            'food_stall_id' => $stall1->id
                        ]
                    );
                }

                $stall2 = \App\Models\FoodStall::where('name', 'Silago Sizzlers & Grill')->first();
                if ($stall2) {
                    User::updateOrCreate(
                        ['email' => 'rodolfo@silagofoodcourt.com'],
                        [
                            'name' => 'Chef Rodolfo',
                            'password' => \Illuminate\Support\Facades\Hash::make('merchant123'),
                            'role' => 'merchant',
                            'phone' => '+63 945 333 4444',
                            'food_stall_id' => $stall2->id
                        ]
                    );
                }
            }
        } catch (\Exception $e) {
            // Silence any DB initialization errors during compile/dry runs
        }
    }
}

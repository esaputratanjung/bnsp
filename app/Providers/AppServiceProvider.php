<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Hak akses: hanya petugas yang boleh mengelola peminjaman.
        Gate::define('manage-loans', fn (User $user): bool => $user->isOfficer());

        // Saat development, query N+1 dan salah nama kolom langsung menjadi error.
        Model::shouldBeStrict(! app()->isProduction());
    }
}

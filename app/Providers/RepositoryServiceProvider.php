<?php

namespace App\Providers;

use App\Utils\RegisterClass;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{  
    public function register()
    {
        RegisterClass::boot('App', 'Repositories');
    }
    
    public function boot()
    {
        //
    }
}
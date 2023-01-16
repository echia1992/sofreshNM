<?php

namespace App\Providers;

use App\Mixins\ResponseMixin;
use App\Scopes\PaginateScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Routing\ResponseFactory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Model::preventLazyLoading(! app()->isProduction());
        
        ResponseFactory::mixin(new ResponseMixin());

        Http::macro('shiip', function(string $authorization_key = null) {
            return Http::withHeaders([
                'Authorization' => "Bearer $authorization_key",
                'Accept' => 'application/json'
            ])->baseUrl(config('services.shiip.base_url'));
        });


        Http::macro('paystack', function(string $authorization_key = null) {
            return Http::withHeaders([
                'Authorization' => "Bearer " . config('services.paystack.secret_key'),
                'Accept' => 'application/json'
            ])->baseUrl(config('services.paystack.base_url'));
        });
    }
}

<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Builder;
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
//     * @param $searchTerm
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

//        Builder::macro('whereLike', function ($attributes, $searchTerm) {
//            return $this->where(function (Builder $query) use ($attributes, $searchTerm) {
//                foreach ((array) $attributes as $attribute) {
//                    $query->orWhere($attribute, 'LIKE', "%{$searchTerm}%");
//                }
//            });
//        });
//        Search::query()
//            ->where(['title' => 'like', 'body' => 'like'] $searchTerm)->get();


    }
}

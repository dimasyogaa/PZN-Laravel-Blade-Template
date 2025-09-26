<?php

namespace App\Providers;

use App\Models\_28_\Person;
use App\Services\_25_\SayHello;
use Illuminate\Support\Facades\Blade;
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

        // _25_ Service Injection
        $this->app->singleton(SayHello::class, function(){
            return new SayHello();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // _27_ Extending Blade Template
        Blade::directive("hello", function ($expression){
            return "<?php echo 'Hello ' . $expression; ?>";
        });

        // _28_ Custom Echo Handler
        Blade::stringable(Person::class, function (Person $person){
            return "$person->name : $person->address";
        });
    }
}

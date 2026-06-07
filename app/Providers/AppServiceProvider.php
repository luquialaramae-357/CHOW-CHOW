<?php

namespace App\Providers;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;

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
        VerifyEmail::toMailUsing(function ($notifiable, $url) {
            return (new MailMessage)
                ->subject('Verify Your Email Address')
                ->line('Click the button below to verify your email address.')
                ->action('Verify Email', $url)
                ->line('If you did not create an account, no action is required.');
        });

        Event::listen(Login::class, function ($event) {
        $cart = [];
        $items = DB::table('cart_items')->where('u_id', $event->user->id)->get();

        foreach ($items as $item) {

            $dish = \App\Models\Dish::find($item->d_id);

            if ($dish) {
                $cart[$item->d_id] = [
                    'title'    => $dish->title,
                    'quantity' => $item->quantity,
                    'price'    => (float) $dish->price,
                    'img'      => $dish->img ? asset('uploads/dishes/'.$dish->img) : asset('customer_css/images/pizza.jpg'),
                ];
            }
        }

        session()->put('cart', $cart);
    });
    }
}

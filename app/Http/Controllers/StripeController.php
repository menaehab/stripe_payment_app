<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StripeController extends Controller
{
    public $stripe;
    public function __construct()
    {
        $this->stripe = new \Stripe\StripeClient(config('stripe.secret'));
    }

    public function pay()
    {
        // $product = $this->stripe->products->create([
        //     'name' => 'T-shirt',
        //     'description' => 'T-shirt',
        //     'images' => ['https://via.placeholder.com/600x600'],
        // ]);
        // $price = $this->stripe->prices->create([
        //     'product' => $product->id,
        //     'unit_amount' => 20 * 100,
        //     'currency' => 'usd',
        // ]);

        // $coupon = $this->stripe->coupons->create([
        //     'name' => '10% Off',
        //     'percent_off' => 10,
        //     'duration' => 'once',
        // ]);

        $promotionCode = $this->stripe->promotionCodes->create([
            'promotion' => [
                'coupon' => 'Nisirvbn',
                'type' => 'coupon',
            ],
            'code' => 'lol',
            'max_redemptions' => 2,
        ]);

        $checkout_session = $this->stripe->checkout->sessions->create([
            'line_items' => [
                [
                    'price' => 'price_1SVr7lJ4WnQ1QxbCCxgWl7Ng',
                    'quantity' => 1,
                ],
            ],
            'mode' => 'payment',
            // 'discounts' => [
            //     [
            //         'coupon' => 'Nisirvbn',
            //     ],
            // ],
            'allow_promotion_codes' => true,
            'custom_fields' => [
                [
                    'key' => 'phone_number',
                    'label' => [
                        'type' => 'custom',
                        'custom' => 'Phone Number'
                    ],
                    'type' => 'text',
                ],
                [
                    'key' => 'notes',
                    'label' => [
                        'type' => 'custom',
                        'custom' => 'Order Notes'
                    ],
                    'type' => 'text',
                ]
            ],
            'customer_email' => 'no-email@example.com',
            'success_url' => 'http://stripe-payment-app.test',
            'cancel_url' => 'http://stripe-payment-app.test',
        ]);

        return redirect()->away($checkout_session->url);
    }
}

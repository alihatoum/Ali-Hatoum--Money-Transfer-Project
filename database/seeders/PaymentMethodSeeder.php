<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentMethod::insert([

    // LOCAL METHODS
    [
        'method_name' => 'Bank Transfer',
        'provider' => 'Local Banks',
        'type' => 'local',
        'active' => true
    ],
    [
        'method_name' => 'Cash Pickup',
        'provider' => 'OMT',
        'type' => 'local',
        'active' => true
    ],
    [
        'method_name' => 'Mobile Wallet',
        'provider' => 'Touch',
        'type' => 'local',
        'active' => true
    ],
    [
        'method_name' => 'Mobile Wallet',
        'provider' => 'M-Pesa',
        'type' => 'local',
        'active' => true
    ],

    // ONLINE METHODS
    [
        'method_name' => 'PayPal',
        'provider' => 'PayPal Inc',
        'type' => 'online',
        'active' => true
    ],
    [
        'method_name' => 'Skrill',
        'provider' => 'Skrill Ltd',
        'type' => 'online',
        'active' => true
    ],
    [
        'method_name' => 'Visa Card',
        'provider' => 'Visa',
        'type' => 'online',
        'active' => true
    ],
    [
        'method_name' => 'Mastercard',
        'provider' => 'Mastercard',
        'type' => 'online',
        'active' => true
    ],
]);

        
    }
}

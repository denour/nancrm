<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Client;
use App\Models\MessageTemplate;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@nancrm.com',
            'password' => bcrypt('password'),
        ]);

        // Clients with orders and payments
        $clients = Client::factory()->count(10)->create();

        foreach ($clients as $client) {
            $orderCount = fake()->numberBetween(1, 5);
            $orders = Order::factory()
                ->count($orderCount)
                ->create([
                    'client_id' => $client->id,
                    'status' => fake()->randomElement(OrderStatus::cases()),
                ]);

            // Some payments for each client
            $paymentCount = fake()->numberBetween(0, $orderCount);
            Payment::factory()
                ->count($paymentCount)
                ->create([
                    'client_id' => $client->id,
                    'payment_method' => fake()->randomElement(PaymentMethod::cases()),
                ]);
        }

        // Message templates
        MessageTemplate::factory()->create([
            'name' => 'Cobro WhatsApp',
            'type' => 'whatsapp',
            'body' => 'Hola [cliente], te recordamos que tu saldo pendiente es [saldo]. Fecha: [fecha]. Gracias por tu preferencia.',
        ]);

        MessageTemplate::factory()->create([
            'name' => 'Pedido Listo WhatsApp',
            'type' => 'whatsapp',
            'body' => 'Hola [cliente], tu pedido [pedido] está listo para entrega. ¡Te esperamos!',
        ]);

        MessageTemplate::factory()->create([
            'name' => 'Estado de Cuenta Email',
            'type' => 'email',
            'subject' => 'Estado de Cuenta - [cliente]',
            'body' => 'Estimado/a [cliente], adjunto encontrarás tu estado de cuenta. Tu saldo actual es [saldo]. Fecha de generación: [fecha].',
        ]);
    }
}

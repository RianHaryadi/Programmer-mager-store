<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\User;
use Illuminate\Console\Command;

class FixOrderOwnership extends Command
{
    protected $signature = 'order:fix-owner
                            {order_id : The order ID (numeric)}
                            {user_email : The email of the user who should own this order}';

    protected $description = 'Reassign an order to the correct user (fixes user_id mismatch in production)';

    public function handle(): int
    {
        $orderId  = $this->argument('order_id');
        $email    = $this->argument('user_email');

        $order = Order::find($orderId);
        if (!$order) {
            $this->error("Order ID {$orderId} not found.");
            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            $this->error("User with email '{$email}' not found.");
            return self::FAILURE;
        }

        $this->info("Order found: {$order->order_number} (current user_id: {$order->user_id})");
        $this->info("Reassigning to: {$user->name} <{$user->email}> (user_id: {$user->id})");

        if (!$this->confirm('Proceed?', true)) {
            $this->warn('Aborted.');
            return self::SUCCESS;
        }

        // Also fix any downloads linked to this order
        $order->downloads()->update(['user_id' => $user->id]);
        $order->update(['user_id' => $user->id]);

        $this->info("✅ Done! Order #{$orderId} is now owned by {$user->email}");
        return self::SUCCESS;
    }
}

<?php

namespace App\Services;

use App\Models\Order;

class WhatsAppOrderMessageBuilder
{
    public function build(Order $order): string
    {
        $order->loadMissing('items');

        $lines = [
            'Nouvelle commande City Auto Tech',
            'Commande: '.$order->order_number,
            'Client: '.$order->customer_name,
            'Telephone: '.$order->customer_phone,
            'Ville: '.($order->customer_city ?: '-'),
            'Adresse: '.($order->customer_address ?: '-'),
            '',
            'Produits:',
        ];

        foreach ($order->items as $item) {
            $lines[] = "- {$item->product_name} ({$item->product_sku}) x{$item->quantity}: $".number_format((float) $item->line_total, 2);
        }

        $lines[] = '';
        $lines[] = 'Total: $'.number_format((float) $order->total, 2);

        if ($order->notes) {
            $lines[] = 'Notes: '.$order->notes;
        }

        return implode("\n", $lines);
    }

    public function urlFor(Order $order, string $phoneNumber): string
    {
        $number = preg_replace('/\D+/', '', $phoneNumber);

        return 'https://wa.me/'.$number.'?text='.rawurlencode($this->build($order));
    }
}

<?php

namespace App\Services;

use App\Models\DeliverySetting;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Sends Telegram messages through the bot configured in
 * Admin → Shop Setting → Telegram Order Alert. Used both for the
 * admin "send test message" button and for real new-order alerts.
 */
class TelegramNotifier
{
    public function isConfigured(DeliverySetting $setting): bool
    {
        return trim((string) ($setting->telegram_bot_token ?? '')) !== ''
            && trim((string) ($setting->telegram_chat_id ?? '')) !== '';
    }

    /**
     * Send one message. Never throws — Telegram being down must not
     * break checkout.
     *
     * @return array{ok: bool, description: string|null}
     */
    public function send(DeliverySetting $setting, string $text): array
    {
        if (! $this->isConfigured($setting)) {
            return ['ok' => false, 'description' => 'Bot token or Chat ID is missing.'];
        }

        try {
            $response = Http::timeout(15)->post(
                'https://api.telegram.org/bot'.trim((string) $setting->telegram_bot_token).'/sendMessage',
                [
                    'chat_id' => trim((string) $setting->telegram_chat_id),
                    'text' => $text,
                ]
            );

            if ($response->successful() && $response->json('ok') === true) {
                return ['ok' => true, 'description' => null];
            }

            return [
                'ok' => false,
                'description' => (string) ($response->json('description') ?? 'Telegram rejected the message.'),
            ];
        } catch (Throwable $e) {
            Log::warning('Telegram message failed: '.$e->getMessage());

            return ['ok' => false, 'description' => 'Could not reach Telegram.'];
        }
    }

    /**
     * Alert for a newly placed order (storefront checkout or POS).
     * Only sends when the admin enabled alerts and saved bot credentials.
     */
    public function notifyNewOrder(Order $order): bool
    {
        $setting = DeliverySetting::current();

        if (! $setting->telegram_alerts_enabled || ! $this->isConfigured($setting)) {
            return false;
        }

        $result = $this->send($setting, $this->orderMessage($order));

        if (! $result['ok']) {
            Log::warning("Telegram order alert for {$order->order_number} failed: {$result['description']}");
        }

        return $result['ok'];
    }

    public function orderMessage(Order $order): string
    {
        $order->loadMissing('items');

        $lines = [
            '🛍 New order received!',
            'Order: '.$order->order_number,
            'Customer: '.$order->customer_name,
            'Phone: '.$order->phone,
            'Channel: '.$order->channel,
            '',
            'Items:',
        ];

        foreach ($order->items as $item) {
            $variant = filled($item->variant) ? ' ('.$item->variant.')' : '';
            $lines[] = '• '.$item->product_title.$variant.' ×'.$item->quantity.' — '.Order::formatRupees($item->line_total);
        }

        $lines[] = '';
        $lines[] = 'Subtotal: '.Order::formatRupees($order->subtotal);
        if ((float) $order->discount > 0) {
            $lines[] = 'Discount: −'.Order::formatRupees($order->discount);
        }
        $lines[] = 'Delivery: '.Order::formatRupees($order->delivery_charge);
        $lines[] = 'Total: '.Order::formatRupees($order->total);
        $lines[] = 'Address: '.$order->address;

        return implode("\n", $lines);
    }
}

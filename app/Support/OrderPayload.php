<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Turns a partner's basket into the body order-service's POST /api/orders
 * expects. No Laravel here, so it is tested on its own.
 */
final class OrderPayload
{
    /** order-service refuses larger orders from the partner channel. */
    public const MAX_LINES = 200;

    /**
     * @param array<string, int|string> $basket sku => quantity, as the form posts it
     * @return array{customerRef: string, channel: string, lines: list<array{sku: string, quantity: int}>}
     */
    public static function fromBasket(string $customerNo, array $basket): array
    {
        $lines = [];
        foreach ($basket as $sku => $quantity) {
            $qty = filter_var($quantity, FILTER_VALIDATE_INT);
            if ($qty === false || $qty < 0) {
                throw new InvalidArgumentException("Quantity for {$sku} must be a whole number.");
            }
            if ($qty === 0) {
                continue; // the form posts every catalogue row; zero means "not this one"
            }
            $lines[] = ['sku' => (string) $sku, 'quantity' => $qty];
        }

        if ($lines === []) {
            throw new InvalidArgumentException('Choose at least one product.');
        }
        if (count($lines) > self::MAX_LINES) {
            throw new InvalidArgumentException('At most ' . self::MAX_LINES . ' products per order.');
        }

        return ['customerRef' => $customerNo, 'channel' => 'partner', 'lines' => $lines];
    }
}

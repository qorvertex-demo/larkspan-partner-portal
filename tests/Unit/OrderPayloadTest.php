<?php

namespace Tests\Unit;

use App\Support\OrderPayload;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class OrderPayloadTest extends TestCase
{
    public function testABasketBecomesAPartnerOrder(): void
    {
        $this->assertSame(
            [
                'customerRef' => 'C-000042',
                'channel' => 'partner',
                'lines' => [['sku' => 'TNT-2P-GRN', 'quantity' => 2], ['sku' => 'STV-CMP-01', 'quantity' => 1]],
            ],
            OrderPayload::fromBasket('C-000042', ['TNT-2P-GRN' => '2', 'PCK-45L-BLU' => '0', 'STV-CMP-01' => 1]),
        );
    }

    public function testAnEmptyBasketIsRefused(): void
    {
        $this->expectExceptionMessage('Choose at least one product.');
        OrderPayload::fromBasket('C-000042', ['TNT-2P-GRN' => '0']);
    }

    public function testAQuantityThatIsNotAWholeNumberIsRefused(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Quantity for TNT-2P-GRN must be a whole number.');
        OrderPayload::fromBasket('C-000042', ['TNT-2P-GRN' => '1.5']);
    }

    public function testANegativeQuantityIsRefused(): void
    {
        $this->expectException(InvalidArgumentException::class);
        OrderPayload::fromBasket('C-000042', ['TNT-2P-GRN' => '-1']);
    }

    public function testTooManyLinesAreRefused(): void
    {
        $basket = [];
        for ($i = 0; $i <= OrderPayload::MAX_LINES; $i++) {
            $basket["SKU-{$i}"] = 1;
        }
        $this->expectExceptionMessage('At most 200 products per order.');
        OrderPayload::fromBasket('C-000042', $basket);
    }
}

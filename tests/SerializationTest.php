<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\Tests;

use PHPUnit\Framework\TestCase;
use WrDev\AtolV5Client\Client;
use WrDev\AtolV5Client\DTO\Correction\Correction;
use WrDev\AtolV5Client\DTO\Correction\CorrectionInfo;
use WrDev\AtolV5Client\DTO\Correction\CorrectionRequest;
use WrDev\AtolV5Client\DTO\Correction\CorrectionType;
use WrDev\AtolV5Client\DTO\Register\Client as Customer;
use WrDev\AtolV5Client\DTO\Register\Company;
use WrDev\AtolV5Client\DTO\Register\Item;
use WrDev\AtolV5Client\DTO\Register\Measure;
use WrDev\AtolV5Client\DTO\Register\Payment;
use WrDev\AtolV5Client\DTO\Register\PaymentMethod;
use WrDev\AtolV5Client\DTO\Register\PaymentObject;
use WrDev\AtolV5Client\DTO\Register\PaymentType;
use WrDev\AtolV5Client\DTO\Register\Sno;
use WrDev\AtolV5Client\DTO\Register\Vat;
use WrDev\AtolV5Client\DTO\Register\VatType;

final class SerializationTest extends TestCase
{
    public function testSaleItemUsesV5MeasureAndPaymentObject(): void
    {
        $serializer = Client::createDefaultSerializer();
        $item = new Item(
            'Тестовый товар',
            100.0,
            1.0,
            100.0,
            Measure::PIECE,
            PaymentMethod::FULL_PAYMENT,
            PaymentObject::COMMODITY,
            new Vat(VatType::NONE, 0.0),
        );

        $payload = json_decode($serializer->serialize($item, 'atol_client'), true, 512, JSON_THROW_ON_ERROR);

        self::assertIsArray($payload);
        self::assertSame(0, $payload['measure']);
        self::assertSame(1, $payload['payment_object']);
        self::assertArrayNotHasKey('measurement_unit', $payload);
        self::assertArrayNotHasKey('nomenclature_code', $payload);
    }

    public function testCorrectionBodyIncludesItemsAndTotal(): void
    {
        $serializer = Client::createDefaultSerializer();
        $company = new Company('shop@example.com', '7701234567', 'https://shop.example.com', Sno::OSN);
        $item = new Item(
            'Тестовый товар',
            100.0,
            1.0,
            100.0,
            Measure::PIECE,
            PaymentMethod::FULL_PAYMENT,
            PaymentObject::SERVICE,
            new Vat(VatType::VAT22, 18.03),
        );
        $correction = new Correction(
            $company,
            new CorrectionInfo(CorrectionType::SELF, new \DateTime('2026-11-30')),
            [$item],
            [new Payment(PaymentType::ELECTRONIC, 100.0)],
            100.0,
        );
        $request = new CorrectionRequest('order-1', $correction, new \DateTime('2026-11-30 12:00:00'));

        $payload = json_decode($serializer->serialize($request, 'atol_client'), true, 512, JSON_THROW_ON_ERROR);

        self::assertIsArray($payload);
        self::assertEquals(100.0, $payload['correction']['total']);
        self::assertCount(1, $payload['correction']['items']);
        self::assertSame(4, $payload['correction']['items'][0]['payment_object']);
        self::assertArrayNotHasKey('cashless_payments', $payload['correction']);
    }
}

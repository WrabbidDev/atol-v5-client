<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\Tests;

use JMS\Serializer\SerializerInterface;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use WrDev\AtolV5Client\Client;
use WrDev\AtolV5Client\Client\ApiClientInterface;
use WrDev\AtolV5Client\Client\TokenProvider;
use WrDev\AtolV5Client\Common\ApiException;
use WrDev\AtolV5Client\Common\BadRequestException;
use WrDev\AtolV5Client\DTO\Correction\Correction;
use WrDev\AtolV5Client\DTO\Correction\CorrectionInfo;
use WrDev\AtolV5Client\DTO\Correction\CorrectionRequest;
use WrDev\AtolV5Client\DTO\Correction\CorrectionResponse;
use WrDev\AtolV5Client\DTO\Correction\CorrectionType;
use WrDev\AtolV5Client\DTO\Register\Client as Customer;
use WrDev\AtolV5Client\DTO\Register\Company;
use WrDev\AtolV5Client\DTO\Register\Item;
use WrDev\AtolV5Client\DTO\Register\Measure;
use WrDev\AtolV5Client\DTO\Register\Payment;
use WrDev\AtolV5Client\DTO\Register\PaymentMethod;
use WrDev\AtolV5Client\DTO\Register\PaymentObject;
use WrDev\AtolV5Client\DTO\Register\PaymentType;
use WrDev\AtolV5Client\DTO\Register\Receipt;
use WrDev\AtolV5Client\DTO\Register\RegisterRequest;
use WrDev\AtolV5Client\DTO\Register\RegisterResponse;
use WrDev\AtolV5Client\DTO\Register\Sno;
use WrDev\AtolV5Client\DTO\Register\Vat;
use WrDev\AtolV5Client\DTO\Register\VatType;
use WrDev\AtolV5Client\DTO\Report\ReportResponse;
use WrDev\AtolV5Client\Factory\ResponseFactoryInterface;

final class ClientTest extends TestCase
{
    #[DataProvider('registerOperationsProvider')]
    public function testRegisterOperationsUseExpectedPath(string $method, string $operationPath): void
    {
        $api = $this->createMock(ApiClientInterface::class);
        $call = 0;
        $api->expects($this->exactly(2))
            ->method('post')
            ->willReturnCallback(function (string $path, array $payload, ?string $token) use (&$call, $operationPath): array {
                $call++;
                if ($call === 1) {
                    self::assertSame('getToken', $path);
                    self::assertNull($token);

                    return ['token' => 'token-1'];
                }

                self::assertSame('group-code/' . $operationPath, $path);
                self::assertSame('token-1', $token);

                return ['timestamp' => '25.09.2026 11:00:00', 'status' => 'wait'];
            });

        $serializer = $this->createMock(SerializerInterface::class);
        $serializer->expects($this->once())
            ->method('serialize')
            ->with($this->isType('object'), 'atol_client')
            ->willReturn('{}');

        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects($this->once())
            ->method('validate')
            ->with($this->isType('object'))
            ->willReturn(new ConstraintViolationList());

        $responseFactory = $this->createMock(ResponseFactoryInterface::class);
        $responseFactory->expects($this->once())
            ->method('createRegisterResponse')
            ->with($this->isType('array'))
            ->willReturn(new RegisterResponse());

        $client = new Client(
            $api,
            new TokenProvider('login', 'password'),
            'group-code',
            $validator,
            $serializer,
            $responseFactory,
        );

        /** @var RegisterResponse $response */
        $response = $client->{$method}($this->createRegisterRequest());

        self::assertInstanceOf(RegisterResponse::class, $response);
    }

    #[DataProvider('correctionOperationsProvider')]
    public function testCorrectionOperationsUseExpectedPath(string $method, string $operationPath): void
    {
        $api = $this->createMock(ApiClientInterface::class);
        $call = 0;
        $api->expects($this->exactly(2))
            ->method('post')
            ->willReturnCallback(function (string $path, array $payload, ?string $token) use (&$call, $operationPath): array {
                $call++;
                if ($call === 1) {
                    self::assertSame('getToken', $path);
                    self::assertNull($token);

                    return ['token' => 'token-1'];
                }

                self::assertSame('group-code/' . $operationPath, $path);
                self::assertSame('token-1', $token);

                return ['timestamp' => '25.09.2026 11:00:00', 'status' => 'wait'];
            });

        $serializer = $this->createMock(SerializerInterface::class);
        $serializer->expects($this->once())
            ->method('serialize')
            ->with($this->isType('object'), 'atol_client')
            ->willReturn('{}');

        $validator = $this->createMock(ValidatorInterface::class);
        $validator->expects($this->once())
            ->method('validate')
            ->with($this->isType('object'))
            ->willReturn(new ConstraintViolationList());

        $responseFactory = $this->createMock(ResponseFactoryInterface::class);
        $responseFactory->expects($this->once())
            ->method('createCorrectionResponse')
            ->with($this->isType('array'))
            ->willReturn(new CorrectionResponse());

        $client = new Client(
            $api,
            new TokenProvider('login', 'password'),
            'group-code',
            $validator,
            $serializer,
            $responseFactory,
        );

        /** @var CorrectionResponse $response */
        $response = $client->{$method}($this->createCorrectionRequest());

        self::assertInstanceOf(CorrectionResponse::class, $response);
    }

    public function testReportRetriesOnceWhenTokenExpired(): void
    {
        $api = $this->createMock(ApiClientInterface::class);
        $api->expects($this->exactly(2))
            ->method('post')
            ->with('getToken', $this->isType('array'), null)
            ->willReturnOnConsecutiveCalls(
                ['token' => 'token-1'],
                ['token' => 'token-2'],
            );

        $requestAttempt = 0;
        $api->expects($this->exactly(2))
            ->method('get')
            ->with('group-code/report/uuid-1', $this->isType('string'))
            ->willReturnCallback(function (string $path, string $token) use (&$requestAttempt): array {
                $requestAttempt++;

                if ($requestAttempt === 1) {
                    self::assertSame('token-1', $token);
                    throw new ApiException('Token expired.', 401, ['error' => ['code' => 4, 'text' => 'Expired token']]);
                }

                self::assertSame('token-2', $token);

                return [
                    'timestamp' => '25.09.2026 11:00:00',
                    'status' => 'wait',
                ];
            });

        $serializer = $this->createMock(SerializerInterface::class);
        $serializer->expects($this->once())
            ->method('deserialize')
            ->with($this->isType('string'), ReportResponse::class, 'atol_client')
            ->willReturn(new ReportResponse());

        $validator = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
        $client = new Client($api, new TokenProvider('login', 'password'), 'group-code', $validator, $serializer);
        $response = $client->report('uuid-1');

        self::assertInstanceOf(ReportResponse::class, $response);
    }

    public function testReportValidatesUuid(): void
    {
        $api = $this->createMock(ApiClientInterface::class);
        $serializer = $this->createMock(SerializerInterface::class);
        $validator = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
        $client = new Client($api, new TokenProvider('login', 'password'), 'group-code', $validator, $serializer);

        $this->expectException(BadRequestException::class);
        $this->expectExceptionMessage('UUID can not be empty.');

        $client->report('   ');
    }

    /** @return array<string, array{string, string}> */
    public static function registerOperationsProvider(): array
    {
        return [
            'sell' => ['sell', 'sell'],
            'sell_refund' => ['sellRefund', 'sell_refund'],
            'buy' => ['buy', 'buy'],
            'buy_refund' => ['buyRefund', 'buy_refund'],
        ];
    }

    /** @return array<string, array{string, string}> */
    public static function correctionOperationsProvider(): array
    {
        return [
            'sell_correction' => ['sellCorrection', 'sell_correction'],
            'buy_correction' => ['buyCorrection', 'buy_correction'],
            'sell_refund_correction' => ['sellRefundCorrection', 'sell_refund_correction'],
            'buy_refund_correction' => ['buyRefundCorrection', 'buy_refund_correction'],
        ];
    }

    private function createRegisterRequest(): RegisterRequest
    {
        $customer = new Customer('customer@example.com', '+79990000000');
        $company = new Company('shop@example.com', '7701234567', 'shop.example.com', Sno::OSN);
        $item = new Item(
            'Item',
            100.0,
            1.0,
            100.0,
            Measure::PIECE,
            PaymentMethod::FULL_PAYMENT,
            PaymentObject::COMMODITY,
            new Vat(VatType::NONE, 0.0),
        );
        $payment = new Payment(PaymentType::ELECTRONIC, 100.0);
        $receipt = new Receipt($customer, $company, [$item], [$payment], 100.0);

        return new RegisterRequest('external-1', $receipt, new \DateTime('2026-11-30 12:00:00'));
    }

    private function createCorrectionRequest(): CorrectionRequest
    {
        $company = new Company('shop@example.com', '7701234567', 'shop.example.com', Sno::OSN);
        $item = new Item(
            'Item',
            100.0,
            1.0,
            100.0,
            Measure::PIECE,
            PaymentMethod::FULL_PAYMENT,
            PaymentObject::SERVICE,
            new Vat(VatType::NONE, 0.0),
        );
        $payment = new Payment(PaymentType::ELECTRONIC, 100.0);
        $correction = new Correction(
            $company,
            new CorrectionInfo(CorrectionType::SELF, new \DateTime('2026-11-30')),
            [$item],
            [$payment],
            100.0,
        );

        return new CorrectionRequest('external-1', $correction, new \DateTime('2026-11-30 12:00:00'));
    }
}

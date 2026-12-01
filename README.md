# API-клиент для АТОЛ.Онлайн

PHP-клиент для API сервиса онлайн-фискализации платежей АТОЛ.Онлайн v5 (ФФД 1.2)

- Документация АТОЛ: https://atol.online/library/?tab=devs
- Поддерживаемая версия PHP: `8.2+`

## Установка

```bash
composer require wrdev/atol-v5-client
```

## Пример использования

Подробный пример (включая настройку токена) вынесен в `docs/usage.md`:

- [Как использовать пакет](docs/usage.md)

## Поддерживаемые операции

- `sell(RegisterRequest): RegisterResponse`
- `sellRefund(RegisterRequest): RegisterResponse`
- `buy(RegisterRequest): RegisterResponse`
- `buyRefund(RegisterRequest): RegisterResponse`
- `sellCorrection(CorrectionRequest): CorrectionResponse`
- `buyCorrection(CorrectionRequest): CorrectionResponse`
- `sellRefundCorrection(CorrectionRequest): CorrectionResponse`
- `buyRefundCorrection(CorrectionRequest): CorrectionResponse`
- `report(string $uuid): ReportResponse`
- `checkStatus(string $uuid): ReportResponse` (alias `report`)

## Обработка ошибок

Пакет выбрасывает типизированные исключения:

- `WrDev\AtolV5Client\Common\BadRequestException` - валидация данных клиента или DTO.
- `WrDev\AtolV5Client\Common\AuthenticationException` - ошибка получения токена.
- `WrDev\AtolV5Client\Common\TransportException` - сетевые/транспортные проблемы.
- `WrDev\AtolV5Client\Common\ApiException` - API-ошибка АТОЛ (включая детали ответа).

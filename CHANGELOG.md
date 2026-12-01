# Changelog

All notable changes to this project will be documented in this file.

## 1.0.0 - 01.12.2026

- Initial release of the ATOL Online API v5 client (FFD 1.2) for PHP 8.2+.
- Package `wrdev/atol-v5-client`, namespace `WrDev\AtolV5Client`, base URLs `https://online.atol.ru/possystem/v5/` and `https://testonline.atol.ru/possystem/v5/`.
- Document operations: `sell`, `sellRefund`, `buy`, `buyRefund`, `sellCorrection`, `buyCorrection`, `sellRefundCorrection`, `buyRefundCorrection`, plus `report` and `checkStatus`.
- Token retrieval, caching, invalidation, and a single retry when the token has expired.
- Token transport in the `Token` header by default, with an optional query-string mode.
- Receipt and correction DTOs for FFD 1.2, including numeric `measure`, integer `payment_object`, marking fields, and correction line items with a total.
- `ResponseFactory` for register, correction, report, and callback payloads, including `marks_result` and `permissive_mode_result`.

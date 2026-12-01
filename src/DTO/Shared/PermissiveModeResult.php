<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Shared;

use JMS\Serializer\Annotation as Serializer;

final class PermissiveModeResult
{
    #[Serializer\Type("integer")]
    private ?int $code = null;

    #[Serializer\Type("string")]
    private ?string $description = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("req_id")]
    private ?string $reqId = null;

    #[Serializer\Type("integer")]
    #[Serializer\SerializedName("req_timestamp")]
    private ?int $reqTimestamp = null;

    #[Serializer\Type("boolean")]
    #[Serializer\SerializedName("is_checked_offline")]
    private ?bool $isCheckedOffline = null;

    #[Serializer\Type("string")]
    private ?string $inst = null;

    #[Serializer\Type("string")]
    private ?string $version = null;

    /** @var PermissiveModeCode[]|null */
    #[Serializer\Type("array<WrDev\AtolV5Client\DTO\Shared\PermissiveModeCode>")]
    private ?array $codes = null;

    public function getCode(): ?int
    {
        return $this->code;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getReqId(): ?string
    {
        return $this->reqId;
    }

    public function getReqTimestamp(): ?int
    {
        return $this->reqTimestamp;
    }

    public function getIsCheckedOffline(): ?bool
    {
        return $this->isCheckedOffline;
    }

    public function getInst(): ?string
    {
        return $this->inst;
    }

    public function getVersion(): ?string
    {
        return $this->version;
    }

    /**
     * @return PermissiveModeCode[]|null
     */
    public function getCodes(): ?array
    {
        return $this->codes;
    }
}

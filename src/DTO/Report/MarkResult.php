<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Report;

use JMS\Serializer\Annotation as Serializer;

final class MarkResult
{
    #[Serializer\Type("integer")]
    private ?int $position = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("mark_code")]
    private ?string $markCode = null;

    #[Serializer\Type("Enum<'WrDev\AtolV5Client\DTO\Report\MarkCheckResult', 'integer'>")]
    private ?MarkCheckResult $result = null;

    #[Serializer\Type("WrDev\AtolV5Client\DTO\Report\MarkPermissiveModeResult")]
    #[Serializer\SerializedName("permissive_mode_result")]
    private ?MarkPermissiveModeResult $permissiveModeResult = null;

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function getMarkCode(): ?string
    {
        return $this->markCode;
    }

    public function getResult(): ?MarkCheckResult
    {
        return $this->result;
    }

    public function getPermissiveModeResult(): ?MarkPermissiveModeResult
    {
        return $this->permissiveModeResult;
    }
}

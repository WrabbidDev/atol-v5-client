<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Report;

use JMS\Serializer\Annotation as Serializer;

final class MarkPermissiveModeResult
{
    #[Serializer\Type("bool")]
    #[Serializer\SerializedName("can_be_sold")]
    private ?bool $canBeSold = null;

    /** @var string[]|null */
    #[Serializer\Type("array<string>")]
    private ?array $reason = null;

    public function getCanBeSold(): ?bool
    {
        return $this->canBeSold;
    }

    /**
     * @return string[]|null
     */
    public function getReason(): ?array
    {
        return $this->reason;
    }
}

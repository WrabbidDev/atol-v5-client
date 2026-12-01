<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Register;

use JMS\Serializer\Annotation as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

final class SectoralItemProp
{
    #[Serializer\Type("string")]
    #[Serializer\SerializedName("federal_id")]
    #[Assert\Regex(pattern: '/(^00[1-9]$)|(^0[1-6][0-9]$)|(^07[0-3]$)/')]
    private string $federalId;

    #[Serializer\Type("string")]
    #[Assert\Regex(pattern: '/^(0[1-9]|[12]\d|3[01])\.(0[1-9]|1[0-2])\.(19|20)\d\d$/')]
    private string $date;

    #[Serializer\Type("string")]
    #[Assert\Length(max: 32)]
    private string $number;

    #[Serializer\Type("string")]
    #[Serializer\SkipWhenEmpty]
    #[Assert\Length(max: 256)]
    private ?string $value = null;

    public function __construct(string $federalId, string $date, string $number, ?string $value = null)
    {
        $this->federalId = $federalId;
        $this->date = $date;
        $this->number = $number;
        $this->value = $value;
    }

    public function getFederalId(): string
    {
        return $this->federalId;
    }

    public function setFederalId(string $federalId): self
    {
        $this->federalId = $federalId;

        return $this;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function setDate(string $date): self
    {
        $this->date = $date;

        return $this;
    }

    public function getNumber(): string
    {
        return $this->number;
    }

    public function setNumber(string $number): self
    {
        $this->number = $number;

        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): self
    {
        $this->value = $value;

        return $this;
    }
}

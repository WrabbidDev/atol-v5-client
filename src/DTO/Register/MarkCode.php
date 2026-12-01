<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Register;

use JMS\Serializer\Annotation as Serializer;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final class MarkCode
{
    #[Serializer\Type("string")]
    #[Serializer\SkipWhenEmpty]
    #[Assert\Length(max: 32)]
    private ?string $unknown = null;

    #[Serializer\Type("string")]
    #[Serializer\SkipWhenEmpty]
    #[Assert\Length(exactly: 8)]
    private ?string $ean8 = null;

    #[Serializer\Type("string")]
    #[Serializer\SkipWhenEmpty]
    #[Assert\Length(exactly: 13)]
    private ?string $ean13 = null;

    #[Serializer\Type("string")]
    #[Serializer\SkipWhenEmpty]
    #[Assert\Length(exactly: 14)]
    private ?string $itf14 = null;

    #[Serializer\Type("string")]
    #[Serializer\SkipWhenEmpty]
    #[Assert\Length(max: 38)]
    private ?string $gs10 = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("gs1m")]
    #[Serializer\SkipWhenEmpty]
    #[Assert\Length(max: 200)]
    private ?string $gs1m = null;

    #[Serializer\Type("string")]
    #[Serializer\SkipWhenEmpty]
    #[Assert\Length(max: 38)]
    private ?string $short = null;

    #[Serializer\Type("string")]
    #[Serializer\SkipWhenEmpty]
    #[Assert\Regex(pattern: '/^.{2}-.{6}-.{10}$/')]
    private ?string $fur = null;

    #[Serializer\Type("string")]
    #[Serializer\SkipWhenEmpty]
    #[Assert\Length(exactly: 23)]
    private ?string $egais20 = null;

    #[Serializer\Type("string")]
    #[Serializer\SkipWhenEmpty]
    #[Assert\Length(exactly: 14)]
    private ?string $egais30 = null;

    #[Assert\Callback]
    public function validateExactlyOneCode(ExecutionContextInterface $context): void
    {
        $filled = array_filter([
            $this->unknown,
            $this->ean8,
            $this->ean13,
            $this->itf14,
            $this->gs10,
            $this->gs1m,
            $this->short,
            $this->fur,
            $this->egais20,
            $this->egais30,
        ], static fn(?string $value): bool => $value !== null && $value !== '');

        if (count($filled) !== 1) {
            $context
                ->buildViolation('Exactly one mark code format must be set')
                ->addViolation();
        }
    }

    public function getUnknown(): ?string
    {
        return $this->unknown;
    }

    public function setUnknown(?string $unknown): self
    {
        $this->unknown = $unknown;

        return $this;
    }

    public function getEan8(): ?string
    {
        return $this->ean8;
    }

    public function setEan8(?string $ean8): self
    {
        $this->ean8 = $ean8;

        return $this;
    }

    public function getEan13(): ?string
    {
        return $this->ean13;
    }

    public function setEan13(?string $ean13): self
    {
        $this->ean13 = $ean13;

        return $this;
    }

    public function getItf14(): ?string
    {
        return $this->itf14;
    }

    public function setItf14(?string $itf14): self
    {
        $this->itf14 = $itf14;

        return $this;
    }

    public function getGs10(): ?string
    {
        return $this->gs10;
    }

    public function setGs10(?string $gs10): self
    {
        $this->gs10 = $gs10;

        return $this;
    }

    public function getGs1m(): ?string
    {
        return $this->gs1m;
    }

    public function setGs1m(?string $gs1m): self
    {
        $this->gs1m = $gs1m;

        return $this;
    }

    public function getShort(): ?string
    {
        return $this->short;
    }

    public function setShort(?string $short): self
    {
        $this->short = $short;

        return $this;
    }

    public function getFur(): ?string
    {
        return $this->fur;
    }

    public function setFur(?string $fur): self
    {
        $this->fur = $fur;

        return $this;
    }

    public function getEgais20(): ?string
    {
        return $this->egais20;
    }

    public function setEgais20(?string $egais20): self
    {
        $this->egais20 = $egais20;

        return $this;
    }

    public function getEgais30(): ?string
    {
        return $this->egais30;
    }

    public function setEgais30(?string $egais30): self
    {
        $this->egais30 = $egais30;

        return $this;
    }
}

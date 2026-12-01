<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Register;

use JMS\Serializer\Annotation as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

final class MarkQuantity
{
    #[Serializer\Type("integer")]
    #[Assert\Positive]
    private int $numerator;

    #[Serializer\Type("integer")]
    #[Assert\Positive]
    private int $denominator;

    public function __construct(int $numerator, int $denominator)
    {
        $this->numerator = $numerator;
        $this->denominator = $denominator;
    }

    public function getNumerator(): int
    {
        return $this->numerator;
    }

    public function setNumerator(int $numerator): self
    {
        $this->numerator = $numerator;

        return $this;
    }

    public function getDenominator(): int
    {
        return $this->denominator;
    }

    public function setDenominator(int $denominator): self
    {
        $this->denominator = $denominator;

        return $this;
    }
}

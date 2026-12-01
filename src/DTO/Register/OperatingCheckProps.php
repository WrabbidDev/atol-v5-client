<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Register;

use JMS\Serializer\Annotation as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

final class OperatingCheckProps
{
    #[Serializer\Type("string")]
    #[Assert\IdenticalTo('0')]
    private string $name;

    #[Serializer\Type("string")]
    #[Assert\Length(max: 64)]
    private string $value;

    #[Serializer\Type("string")]
    #[Assert\Regex(pattern: '/^(0[1-9]|[12]\d|3[01])\.(0[1-9]|1[0-2])\.(19|20)\d\d ((2[0-3])|([0-1]\d)):([0-5]\d):([0-5]\d)$/')]
    private string $timestamp;

    public function __construct(string $value, string $timestamp, string $name = '0')
    {
        $this->name = $name;
        $this->value = $value;
        $this->timestamp = $timestamp;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): self
    {
        $this->value = $value;

        return $this;
    }

    public function getTimestamp(): string
    {
        return $this->timestamp;
    }

    public function setTimestamp(string $timestamp): self
    {
        $this->timestamp = $timestamp;

        return $this;
    }
}

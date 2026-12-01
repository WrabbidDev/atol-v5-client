<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Correction;

use JMS\Serializer\Annotation as Serializer;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use WrDev\AtolV5Client\DTO\Register\AdditionalUserProps;
use WrDev\AtolV5Client\DTO\Register\Client;
use WrDev\AtolV5Client\DTO\Register\Company;
use WrDev\AtolV5Client\DTO\Register\Item;
use WrDev\AtolV5Client\DTO\Register\OperatingCheckProps;
use WrDev\AtolV5Client\DTO\Register\Payment;
use WrDev\AtolV5Client\DTO\Register\SectoralCheckProp;
use WrDev\AtolV5Client\DTO\Register\Timezone;
use WrDev\AtolV5Client\DTO\Register\Vat;

final class Correction
{
    #[Serializer\Type("WrDev\AtolV5Client\DTO\Register\Company")]
    #[Assert\Valid]
    private Company $company;

    #[Serializer\Type("WrDev\AtolV5Client\DTO\Register\Client")]
    #[Assert\Valid]
    private ?Client $client = null;

    #[Serializer\Type("WrDev\AtolV5Client\DTO\Correction\CorrectionInfo")]
    #[Serializer\SerializedName("correction_info")]
    #[Assert\Valid]
    private CorrectionInfo $correctionInfo;

    /** @var Item[] */
    #[Serializer\Type("array<WrDev\AtolV5Client\DTO\Register\Item>")]
    #[Assert\Count(min: 1)]
    #[Assert\Valid]
    private array $items;

    /** @var Payment[] */
    #[Serializer\Type("array<WrDev\AtolV5Client\DTO\Register\Payment>")]
    #[Assert\Count(min: 1, max: 10)]
    #[Assert\Valid]
    private array $payments;

    /** @var Vat[]|null */
    #[Serializer\Type("array<WrDev\AtolV5Client\DTO\Register\Vat>")]
    #[Assert\Count(max: 6)]
    #[Assert\Valid]
    private ?array $vats = null;

    #[Serializer\Type("string")]
    #[Assert\Length(max: 64)]
    private ?string $cashier = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("cashier_inn")]
    #[Assert\Regex(pattern: '/^[0-9]{12}$/')]
    private ?string $cashierInn = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("additional_check_props")]
    #[Assert\Length(max: 16)]
    private ?string $additionalCheckProps = null;

    #[Serializer\Type("float")]
    private float $total;

    #[Serializer\Type("WrDev\AtolV5Client\DTO\Register\AdditionalUserProps")]
    #[Serializer\SerializedName("additional_user_props")]
    #[Assert\Valid]
    private ?AdditionalUserProps $additionalUserProps = null;

    #[Serializer\Type("WrDev\AtolV5Client\DTO\Register\OperatingCheckProps")]
    #[Serializer\SerializedName("operating_check_props")]
    #[Assert\Valid]
    private ?OperatingCheckProps $operatingCheckProps = null;

    /** @var SectoralCheckProp[]|null */
    #[Serializer\Type("array<WrDev\AtolV5Client\DTO\Register\SectoralCheckProp>")]
    #[Serializer\SerializedName("sectoral_check_props")]
    #[Assert\Valid]
    private ?array $sectoralCheckProps = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("device_number")]
    #[Assert\Length(max: 20)]
    private ?string $deviceNumber = null;

    #[Serializer\Type("bool")]
    private ?bool $internet = null;

    #[Serializer\Type("Enum<'WrDev\AtolV5Client\DTO\Register\Timezone', 'integer'>")]
    private ?Timezone $timezone = null;

    #[Assert\Callback]
    public function validateInternetClientCompatibility(ExecutionContextInterface $context): void
    {
        if ($this->internet === true && $this->client === null) {
            $context
                ->buildViolation('Client is required when internet is true')
                ->atPath('client')
                ->addViolation();
        }
    }

    #[Assert\Callback]
    public function validateSectoralItemValues(ExecutionContextInterface $context): void
    {
        foreach ($this->items as $itemIndex => $item) {
            $props = $item->getSectoralItemProps() ?? [];
            foreach ($props as $propIndex => $prop) {
                if ($prop->getValue() === null || trim($prop->getValue()) === '') {
                    $context
                        ->buildViolation('Sectoral item value is required for a correction')
                        ->atPath(sprintf('items[%d].sectoralItemProps[%d].value', $itemIndex, $propIndex))
                        ->addViolation();
                }
            }
        }
    }

    /**
     * @param Item[] $items
     * @param Payment[] $payments
     */
    public function __construct(
        Company $company,
        CorrectionInfo $correctionInfo,
        array $items,
        array $payments,
        float $total,
    ) {
        $this->company = $company;
        $this->correctionInfo = $correctionInfo;
        $this->items = $items;
        $this->payments = $payments;
        $this->total = $total;
    }

    public function getCorrectionInfo(): CorrectionInfo
    {
        return $this->correctionInfo;
    }

    public function setCorrectionInfo(CorrectionInfo $correctionInfo): self
    {
        $this->correctionInfo = $correctionInfo;

        return $this;
    }

    public function getCompany(): Company
    {
        return $this->company;
    }

    public function setCompany(Company $company): self
    {
        $this->company = $company;

        return $this;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): self
    {
        $this->client = $client;

        return $this;
    }

    /**
     * @return Item[]
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * @param Item[] $items
     */
    public function setItems(array $items): self
    {
        $this->items = $items;

        return $this;
    }

    /**
     * @return Payment[]
     */
    public function getPayments(): array
    {
        return $this->payments;
    }

    /**
     * @param Payment[] $payments
     */
    public function setPayments(array $payments): self
    {
        $this->payments = $payments;

        return $this;
    }

    /**
     * @return Vat[]|null
     */
    public function getVats(): ?array
    {
        return $this->vats;
    }

    /**
     * @param Vat[]|null $vats
     */
    public function setVats(?array $vats): self
    {
        $this->vats = $vats;

        return $this;
    }

    public function getCashier(): ?string
    {
        return $this->cashier;
    }

    public function setCashier(?string $cashier): self
    {
        $this->cashier = $cashier;

        return $this;
    }

    public function getCashierInn(): ?string
    {
        return $this->cashierInn;
    }

    public function setCashierInn(?string $cashierInn): self
    {
        $this->cashierInn = $cashierInn;

        return $this;
    }

    public function getAdditionalCheckProps(): ?string
    {
        return $this->additionalCheckProps;
    }

    public function setAdditionalCheckProps(?string $additionalCheckProps): self
    {
        $this->additionalCheckProps = $additionalCheckProps;

        return $this;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function setTotal(float $total): self
    {
        $this->total = $total;

        return $this;
    }

    public function getAdditionalUserProps(): ?AdditionalUserProps
    {
        return $this->additionalUserProps;
    }

    public function setAdditionalUserProps(?AdditionalUserProps $additionalUserProps): self
    {
        $this->additionalUserProps = $additionalUserProps;

        return $this;
    }

    public function getOperatingCheckProps(): ?OperatingCheckProps
    {
        return $this->operatingCheckProps;
    }

    public function setOperatingCheckProps(?OperatingCheckProps $operatingCheckProps): self
    {
        $this->operatingCheckProps = $operatingCheckProps;

        return $this;
    }

    /**
     * @return SectoralCheckProp[]|null
     */
    public function getSectoralCheckProps(): ?array
    {
        return $this->sectoralCheckProps;
    }

    /**
     * @param SectoralCheckProp[]|null $sectoralCheckProps
     */
    public function setSectoralCheckProps(?array $sectoralCheckProps): self
    {
        $this->sectoralCheckProps = $sectoralCheckProps;

        return $this;
    }

    public function getDeviceNumber(): ?string
    {
        return $this->deviceNumber;
    }

    public function setDeviceNumber(?string $deviceNumber): self
    {
        $this->deviceNumber = $deviceNumber;

        return $this;
    }

    public function getInternet(): ?bool
    {
        return $this->internet;
    }

    public function setInternet(?bool $internet): self
    {
        $this->internet = $internet;

        return $this;
    }

    public function getTimezone(): ?Timezone
    {
        return $this->timezone;
    }

    public function setTimezone(?Timezone $timezone): self
    {
        $this->timezone = $timezone;

        return $this;
    }
}

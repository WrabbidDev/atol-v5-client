<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Register;

use JMS\Serializer\Annotation as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

final class Item
{
    #[Serializer\Type("string")]
    #[Assert\Length(max: 128)]
    private string $name;

    #[Serializer\Type("float")]
    private float $price;

    #[Serializer\Type("float")]
    private float $quantity;

    #[Serializer\Type("float")]
    private float $sum;

    #[Serializer\Type("Enum<'WrDev\AtolV5Client\DTO\Register\Measure', 'integer'>")]
    private Measure $measure;

    #[Serializer\Type("Enum<'WrDev\AtolV5Client\DTO\Register\PaymentMethod'>")]
    #[Serializer\SerializedName("payment_method")]
    private PaymentMethod $paymentMethod;

    #[Serializer\Type("Enum<'WrDev\AtolV5Client\DTO\Register\PaymentObject', 'integer'>")]
    #[Serializer\SerializedName("payment_object")]
    private PaymentObject $paymentObject;

    #[Serializer\Type("WrDev\AtolV5Client\DTO\Register\Vat")]
    #[Assert\Valid]
    private Vat $vat;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("user_data")]
    #[Assert\Length(max: 64)]
    private ?string $userData = null;

    #[Serializer\Type("float")]
    #[Assert\PositiveOrZero]
    private ?float $excise = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("country_code")]
    #[Assert\Length(exactly: 3)]
    private ?string $countryCode = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("declaration_number")]
    #[Assert\Length(max: 32)]
    private ?string $declarationNumber = null;

    #[Serializer\Type("WrDev\AtolV5Client\DTO\Register\MarkQuantity")]
    #[Serializer\SerializedName("mark_quantity")]
    #[Assert\Valid]
    private ?MarkQuantity $markQuantity = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("mark_processing_mode")]
    #[Assert\IdenticalTo('0')]
    private ?string $markProcessingMode = null;

    /** @var SectoralItemProp[]|null */
    #[Serializer\Type("array<WrDev\AtolV5Client\DTO\Register\SectoralItemProp>")]
    #[Serializer\SerializedName("sectoral_item_props")]
    #[Assert\Valid]
    private ?array $sectoralItemProps = null;

    #[Serializer\Type("WrDev\AtolV5Client\DTO\Register\MarkCode")]
    #[Serializer\SerializedName("mark_code")]
    #[Assert\Valid]
    private ?MarkCode $markCode = null;

    #[Serializer\Type("WrDev\AtolV5Client\DTO\Register\AgentInfo")]
    #[Serializer\SerializedName("agent_info")]
    #[Assert\Valid]
    private ?AgentInfo $agentInfo = null;

    #[Serializer\Type("WrDev\AtolV5Client\DTO\Register\SupplierInfo")]
    #[Serializer\SerializedName("supplier_info")]
    #[Assert\Valid]
    private ?SupplierInfo $supplierInfo = null;

    #[Serializer\Type("bool")]
    private ?bool $wholesale = null;

    #[Serializer\Type("Enum<'WrDev\AtolV5Client\DTO\Register\PlannedStatus', 'integer'>")]
    #[Serializer\SerializedName("planned_status")]
    private ?PlannedStatus $plannedStatus = null;

    public function __construct(
        string $name,
        float $price,
        float $quantity,
        float $sum,
        Measure $measure,
        PaymentMethod $paymentMethod,
        PaymentObject $paymentObject,
        Vat $vat,
    ) {
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
        $this->sum = $sum;
        $this->measure = $measure;
        $this->paymentMethod = $paymentMethod;
        $this->paymentObject = $paymentObject;
        $this->vat = $vat;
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

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price): self
    {
        $this->price = $price;

        return $this;
    }

    public function getQuantity(): float
    {
        return $this->quantity;
    }

    public function setQuantity(float $quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getSum(): float
    {
        return $this->sum;
    }

    public function setSum(float $sum): self
    {
        $this->sum = $sum;

        return $this;
    }

    public function getMeasure(): Measure
    {
        return $this->measure;
    }

    public function setMeasure(Measure $measure): self
    {
        $this->measure = $measure;

        return $this;
    }

    public function getPaymentMethod(): PaymentMethod
    {
        return $this->paymentMethod;
    }

    public function setPaymentMethod(PaymentMethod $paymentMethod): self
    {
        $this->paymentMethod = $paymentMethod;

        return $this;
    }

    public function getPaymentObject(): PaymentObject
    {
        return $this->paymentObject;
    }

    public function setPaymentObject(PaymentObject $paymentObject): self
    {
        $this->paymentObject = $paymentObject;

        return $this;
    }

    public function getVat(): Vat
    {
        return $this->vat;
    }

    public function setVat(Vat $vat): self
    {
        $this->vat = $vat;

        return $this;
    }

    public function getUserData(): ?string
    {
        return $this->userData;
    }

    public function setUserData(?string $userData): self
    {
        $this->userData = $userData;

        return $this;
    }

    public function getExcise(): ?float
    {
        return $this->excise;
    }

    public function setExcise(?float $excise): self
    {
        $this->excise = $excise;

        return $this;
    }

    public function getCountryCode(): ?string
    {
        return $this->countryCode;
    }

    public function setCountryCode(?string $countryCode): self
    {
        $this->countryCode = $countryCode;

        return $this;
    }

    public function getDeclarationNumber(): ?string
    {
        return $this->declarationNumber;
    }

    public function setDeclarationNumber(?string $declarationNumber): self
    {
        $this->declarationNumber = $declarationNumber;

        return $this;
    }

    public function getMarkQuantity(): ?MarkQuantity
    {
        return $this->markQuantity;
    }

    public function setMarkQuantity(?MarkQuantity $markQuantity): self
    {
        $this->markQuantity = $markQuantity;

        return $this;
    }

    public function getMarkProcessingMode(): ?string
    {
        return $this->markProcessingMode;
    }

    public function setMarkProcessingMode(?string $markProcessingMode): self
    {
        $this->markProcessingMode = $markProcessingMode;

        return $this;
    }

    /**
     * @return SectoralItemProp[]|null
     */
    public function getSectoralItemProps(): ?array
    {
        return $this->sectoralItemProps;
    }

    /**
     * @param SectoralItemProp[]|null $sectoralItemProps
     */
    public function setSectoralItemProps(?array $sectoralItemProps): self
    {
        $this->sectoralItemProps = $sectoralItemProps;

        return $this;
    }

    public function getMarkCode(): ?MarkCode
    {
        return $this->markCode;
    }

    public function setMarkCode(?MarkCode $markCode): self
    {
        $this->markCode = $markCode;

        return $this;
    }

    public function getAgentInfo(): ?AgentInfo
    {
        return $this->agentInfo;
    }

    public function setAgentInfo(?AgentInfo $agentInfo): self
    {
        $this->agentInfo = $agentInfo;

        return $this;
    }

    public function getSupplierInfo(): ?SupplierInfo
    {
        return $this->supplierInfo;
    }

    public function setSupplierInfo(?SupplierInfo $supplierInfo): self
    {
        $this->supplierInfo = $supplierInfo;

        return $this;
    }

    public function getWholesale(): ?bool
    {
        return $this->wholesale;
    }

    public function setWholesale(?bool $wholesale): self
    {
        $this->wholesale = $wholesale;

        return $this;
    }

    public function getPlannedStatus(): ?PlannedStatus
    {
        return $this->plannedStatus;
    }

    public function setPlannedStatus(?PlannedStatus $plannedStatus): self
    {
        $this->plannedStatus = $plannedStatus;

        return $this;
    }
}

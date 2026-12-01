<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Shared;

use JMS\Serializer\Annotation as Serializer;

final class PermissiveModeCode
{
    #[Serializer\Type("string")]
    private ?string $cis = null;

    #[Serializer\Type("boolean")]
    private ?bool $found = null;

    #[Serializer\Type("boolean")]
    private ?bool $valid = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("print_view")]
    private ?string $printView = null;

    #[Serializer\Type("string")]
    private ?string $gtin = null;

    /** @var int[]|null */
    #[Serializer\Type("array<integer>")]
    #[Serializer\SerializedName("group_ids")]
    private ?array $groupIds = null;

    #[Serializer\Type("boolean")]
    private ?bool $verified = null;

    #[Serializer\Type("boolean")]
    private ?bool $realizable = null;

    #[Serializer\Type("boolean")]
    private ?bool $utilised = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("expire_date")]
    private ?string $expireDate = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("variable_expirations")]
    private ?string $variableExpirations = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("production_date")]
    private ?string $productionDate = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("product_weight")]
    private ?string $productWeight = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("pr_vet_document")]
    private ?string $prVetDocument = null;

    #[Serializer\Type("boolean")]
    #[Serializer\SerializedName("is_owner")]
    private ?bool $isOwner = null;

    #[Serializer\Type("boolean")]
    #[Serializer\SerializedName("is_blocked")]
    private ?bool $isBlocked = null;

    /** @var string[]|null */
    #[Serializer\Type("array<string>")]
    private ?array $ogvs = null;

    #[Serializer\Type("string")]
    private ?string $message = null;

    #[Serializer\Type("integer")]
    #[Serializer\SerializedName("error_code")]
    private ?int $errorCode = null;

    #[Serializer\Type("boolean")]
    #[Serializer\SerializedName("is_tracking")]
    private ?bool $isTracking = null;

    #[Serializer\Type("boolean")]
    #[Serializer\SerializedName("sold")]
    private ?bool $sold = null;

    #[Serializer\Type("integer")]
    #[Serializer\SerializedName("elimination_state")]
    private ?int $eliminationState = null;

    #[Serializer\Type("integer")]
    private ?int $mrp = null;

    #[Serializer\Type("integer")]
    private ?int $smp = null;

    #[Serializer\Type("boolean")]
    #[Serializer\SerializedName("gray_zone")]
    private ?bool $grayZone = null;

    #[Serializer\Type("integer")]
    #[Serializer\SerializedName("inner_unit_count")]
    private ?int $innerUnitCount = null;

    #[Serializer\Type("integer")]
    #[Serializer\SerializedName("sold_unit_count")]
    private ?int $soldUnitCount = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("package_type")]
    private ?string $packageType = null;

    #[Serializer\Type("string")]
    private ?string $parent = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("producer_inn")]
    private ?string $producerInn = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("production_serial_number")]
    private ?string $productionSerialNumber = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("production_batch_nubmer")]
    private ?string $productionBatchNubmer = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("factory_serial_number")]
    private ?string $factorySerialNumber = null;

    #[Serializer\Type("integer")]
    #[Serializer\SerializedName("package_quantity")]
    private ?int $packageQuantity = null;

    #[Serializer\Type("boolean")]
    #[Serializer\SerializedName("can_be_sold")]
    private ?bool $canBeSold = null;

    /** @var string[]|null */
    #[Serializer\Type("array<string>")]
    private ?array $reason = null;

    public function getCis(): ?string
    {
        return $this->cis;
    }

    public function getFound(): ?bool
    {
        return $this->found;
    }

    public function getValid(): ?bool
    {
        return $this->valid;
    }

    public function getPrintView(): ?string
    {
        return $this->printView;
    }

    public function getGtin(): ?string
    {
        return $this->gtin;
    }

    /**
     * @return int[]|null
     */
    public function getGroupIds(): ?array
    {
        return $this->groupIds;
    }

    public function getVerified(): ?bool
    {
        return $this->verified;
    }

    public function getRealizable(): ?bool
    {
        return $this->realizable;
    }

    public function getUtilised(): ?bool
    {
        return $this->utilised;
    }

    public function getExpireDate(): ?string
    {
        return $this->expireDate;
    }

    public function getVariableExpirations(): ?string
    {
        return $this->variableExpirations;
    }

    public function getProductionDate(): ?string
    {
        return $this->productionDate;
    }

    public function getProductWeight(): ?string
    {
        return $this->productWeight;
    }

    public function getPrVetDocument(): ?string
    {
        return $this->prVetDocument;
    }

    public function getIsOwner(): ?bool
    {
        return $this->isOwner;
    }

    public function getIsBlocked(): ?bool
    {
        return $this->isBlocked;
    }

    /**
     * @return string[]|null
     */
    public function getOgvs(): ?array
    {
        return $this->ogvs;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function getErrorCode(): ?int
    {
        return $this->errorCode;
    }

    public function getIsTracking(): ?bool
    {
        return $this->isTracking;
    }

    public function getSold(): ?bool
    {
        return $this->sold;
    }

    public function getEliminationState(): ?int
    {
        return $this->eliminationState;
    }

    public function getMrp(): ?int
    {
        return $this->mrp;
    }

    public function getSmp(): ?int
    {
        return $this->smp;
    }

    public function getGrayZone(): ?bool
    {
        return $this->grayZone;
    }

    public function getInnerUnitCount(): ?int
    {
        return $this->innerUnitCount;
    }

    public function getSoldUnitCount(): ?int
    {
        return $this->soldUnitCount;
    }

    public function getPackageType(): ?string
    {
        return $this->packageType;
    }

    public function getParent(): ?string
    {
        return $this->parent;
    }

    public function getProducerInn(): ?string
    {
        return $this->producerInn;
    }

    public function getProductionSerialNumber(): ?string
    {
        return $this->productionSerialNumber;
    }

    public function getProductionBatchNubmer(): ?string
    {
        return $this->productionBatchNubmer;
    }

    public function getFactorySerialNumber(): ?string
    {
        return $this->factorySerialNumber;
    }

    public function getPackageQuantity(): ?int
    {
        return $this->packageQuantity;
    }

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

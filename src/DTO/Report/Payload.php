<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Report;

use JMS\Serializer\Annotation as Serializer;

class Payload
{
    #[Serializer\Type("integer")]
    #[Serializer\SerializedName("fiscal_receipt_number")]
    private ?int $fiscalReceiptNumber = null;

    #[Serializer\Type("integer")]
    #[Serializer\SerializedName("shift_number")]
    private ?int $shiftNumber = null;

    #[Serializer\Type("DateTime<'d.m.Y G:i:s', 'Europe/Moscow'>")]
    #[Serializer\SerializedName("receipt_datetime")]
    private ?\DateTimeInterface $receiptDatetime = null;

    #[Serializer\Type("float")]
    private ?float $total = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("fn_number")]
    private ?string $fnNumber = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("ecr_registration_number")]
    private ?string $ecrRegistrationNumber = null;

    #[Serializer\Type("integer")]
    #[Serializer\SerializedName("fiscal_document_number")]
    private ?int $fiscalDocumentNumber = null;

    #[Serializer\Type("integer")]
    #[Serializer\SerializedName("fiscal_document_attribute")]
    private ?int $fiscalDocumentAttribute = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("fns_site")]
    private ?string $fnsSite = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("ofd_inn")]
    private ?string $ofdInn = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("ofd_receipt_url")]
    private ?string $ofdReceiptUrl = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("kkt_number")]
    private ?string $kktNumber = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("kkt_model")]
    private ?string $kktModel = null;

    #[Serializer\Type("string")]
    #[Serializer\SerializedName("shift_opened_at")]
    private ?string $shiftOpenedAt = null;

    /** @var MarkResult[]|null */
    #[Serializer\Type("array<WrDev\AtolV5Client\DTO\Report\MarkResult>")]
    #[Serializer\SerializedName("marks_result")]
    private ?array $marksResult = null;

    public function getTotal(): ?float
    {
        return $this->total;
    }

    public function getFnNumber(): ?string
    {
        return $this->fnNumber;
    }

    public function getShiftNumber(): ?int
    {
        return $this->shiftNumber;
    }

    public function getReceiptDatetime(): ?\DateTimeInterface
    {
        return $this->receiptDatetime;
    }

    public function getFiscalReceiptNumber(): ?int
    {
        return $this->fiscalReceiptNumber;
    }

    public function getFiscalDocumentNumber(): ?int
    {
        return $this->fiscalDocumentNumber;
    }

    public function getEcrRegistrationNumber(): ?string
    {
        return $this->ecrRegistrationNumber;
    }

    public function getFiscalDocumentAttribute(): ?int
    {
        return $this->fiscalDocumentAttribute;
    }

    public function getFnsSite(): ?string
    {
        return $this->fnsSite;
    }

    public function getOfdInn(): ?string
    {
        return $this->ofdInn;
    }

    public function getOfdReceiptUrl(): ?string
    {
        return $this->ofdReceiptUrl;
    }

    public function getKktNumber(): ?string
    {
        return $this->kktNumber;
    }

    public function getKktModel(): ?string
    {
        return $this->kktModel;
    }

    public function getShiftOpenedAt(): ?string
    {
        return $this->shiftOpenedAt;
    }

    /**
     * @return MarkResult[]|null
     */
    public function getMarksResult(): ?array
    {
        return $this->marksResult;
    }
}

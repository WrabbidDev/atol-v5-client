<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Register;

enum PaymentObject: int
{
    case COMMODITY = 1;
    case EXCISE = 2;
    case JOB = 3;
    case SERVICE = 4;
    case GAMBLING_BET = 5;
    case GAMBLING_PRIZE = 6;
    case LOTTERY = 7;
    case LOTTERY_PRIZE = 8;
    case INTELLECTUAL_ACTIVITY = 9;
    case PAYMENT = 10;
    case AGENT_COMMISSION = 11;
    case AWARD = 12;
    case ANOTHER = 13;
    case PROPERTY_RIGHT = 14;
    case NON_OPERATING_GAIN = 15;
    case INSURANCE_PREMIUM = 16;
    case SALES_TAX = 17;
    case RESORT_FEE = 18;
    case DEPOSIT = 19;
    case EXPENSE = 20;
    case PENSION_INSURANCE_IP = 21;
    case PENSION_INSURANCE = 22;
    case MEDICAL_INSURANCE_IP = 23;
    case MEDICAL_INSURANCE = 24;
    case SOCIAL_INSURANCE = 25;
    case CASINO_PAYMENT = 26;
    case BANK_PAYING_AGENT = 27;
    case EXCISE_MARKED_WITHOUT_CODE = 30;
    case EXCISE_MARKED_WITH_CODE = 31;
    case MARKED_WITHOUT_CODE = 32;
    case MARKED_WITH_CODE = 33;
}

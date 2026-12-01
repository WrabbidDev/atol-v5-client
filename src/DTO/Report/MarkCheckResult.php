<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Report;

enum MarkCheckResult: int
{
    case CORRECT = 0;
    case INCORRECT = 1;
    case UNCHECKED = 3;
    case FAILED = 5;
    case INCORRECT_STATUS = 7;
    case INCORRECT_OFFLINE = 15;
    case CORRECT_OFFLINE = 16;
    case INCORRECT_CODE_OFFLINE = 17;
    case UNCHECKED_OFFLINE = 19;
}

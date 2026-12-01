<?php

declare(strict_types=1);

namespace WrDev\AtolV5Client\DTO\Register;

enum PlannedStatus: int
{
    case PIECE_SOLD = 1;
    case MEASURED_IN_PROGRESS = 2;
    case PIECE_RETURNED = 3;
    case PART_RETURNED = 4;
    case PIECE_UNCHANGED = 5;
    case MEASURED_UNCHANGED = 6;
    case OTHER = 255;
}

<?php

namespace App\Enums;

enum RiskClassEnum: string
{
    case HIGH = 'HIGH';
    case MEDIUM = 'MEDIUM';
    case LOW = 'LOW';
    case CRITICAL = 'CRITICAL';
}

<?php

namespace App\Enums;

enum ClimateConditionEnum: string
{
    case STABLE = 'STABLE';
    case MODERATE_RAIN = 'MODERATE_RAIN';
    case HEAVY_RAIN_WITH_WIND = 'HEAVY_RAIN_WITH_WIND';
    case SNOW_AND_ICE = 'SNOW_AND_ICE';
}

<?php

namespace App\Actions;

use App\Enums\CargoTypesEnum;
use App\Enums\ClimateConditionEnum;
use App\Enums\RiskClassEnum;
use Illuminate\Support\Collection;

class GetRiskClassAction
{
    public static function execute(Collection $operation): RiskClassEnum
    {
        $score = self::calculateRiskScore($operation);

        return self::getRiskFromScore($score);
    }

    private static function getRiskFromScore(int $score): RiskClassEnum
    {
        if ($score <= 0) {
            return RiskClassEnum::LOW;
        }

        if ($score == 1) {
            return RiskClassEnum::MEDIUM;
        }

        if ($score == 2) {
            return RiskClassEnum::HIGH;
        }

        return RiskClassEnum::CRITICAL;
    }

    private static function calculateRiskScore(Collection $operation): int
    {
        $score = 0;

        if ($operation->get('total_cargo_value') > 200000 and !$operation->get('has_insurance')) {
            return 3;
        }

        if (CargoTypesEnum::HAZARDOUS_CHEMICALS->value == $operation->get('cargo_type')) {
            $score = 2;
        }

        if (
            CargoTypesEnum::PERISHABLE_FOODS->value == $operation->get('cargo_type')
            && $operation->get('total_distance_km') > 300
        ) {
            $score++;
        }

        if (
            CargoTypesEnum::SENSITIVE_ELECTRONICS->value == $operation->get('cargo_type')
            && $operation->get('total_cargo_value') > 50000
        ) {
            $score++;
        }

        if (ClimateConditionEnum::HEAVY_RAIN_WITH_WIND->value == $operation->get('route_weather_forecast')
            || ClimateConditionEnum::SNOW_AND_ICE->value == $operation->get('route_weather_forecast')
        ) {
            $score++;
        }

        if ($operation->get('traffic_accident_year_history') > 10) {
            $score += 2;
        } else if ($operation->get('traffic_accident_year_history') > 5) {
            $score++;
        }

        return $score;
    }
}

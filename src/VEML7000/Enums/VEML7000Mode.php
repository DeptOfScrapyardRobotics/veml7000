<?php

namespace DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums;

enum VEML7000Mode: int
{
    case PSM_500 = 0x00;
    case PSM_1000 = 0x10;
    case PSM_2000 = 0x20;
    case PSM_4000 = 0x30;

    public function value(): float
    {
        return match ($this) {
            self::PSM_500 => 500,
            self::PSM_1000 => 1000,
            self::PSM_2000 => 2000,
            self::PSM_4000 => 4000,
        };
    }
}

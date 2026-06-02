<?php

namespace DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums;

enum VEML7000Gain: int
{
    case NORMAL = 0x00;   // 1x
    case DOUBLE = 0x10;   // 2x
    case EIGHTH = 0x20;   // 0.25x
    case QUARTER = 0x30;  // 0.125x

    public function multiplier(): float
    {
        return match ($this) {
            self::NORMAL => 1.0,
            self::DOUBLE => 2.0,
            self::EIGHTH => 0.25,
            self::QUARTER => 0.125,
        };
    }
}

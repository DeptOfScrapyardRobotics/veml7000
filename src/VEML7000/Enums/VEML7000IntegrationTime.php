<?php

namespace DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums;

enum VEML7000IntegrationTime: int
{
    case MS25 = 0xC0;      // 1x
    case MS50 = 0x80;   // 25x
    case MS100 = 0x00;     // 428x
    case MS200 = 0x10;     // 428x
    case MS400 = 0x20;     // 428x
    case MS800 = 0x30;     // 428x

    public function milliseconds(): int
    {
        return match ($this) {
            self::MS25 => 25,
            self::MS50 => 50,
            self::MS100 => 100,
            self::MS200 => 200,
            self::MS400 => 400,
            self::MS800 => 800,
        };
    }
}

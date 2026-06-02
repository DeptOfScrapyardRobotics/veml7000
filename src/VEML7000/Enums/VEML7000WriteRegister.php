<?php

namespace DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums;

enum VEML7000WriteRegister: int
{
    case ALS_CONF_0 = 0x00;
    case ALS_WH = 0x01;
    case ALS_WL = 0x02;
    case POWER_SAVING = 0x03;
}

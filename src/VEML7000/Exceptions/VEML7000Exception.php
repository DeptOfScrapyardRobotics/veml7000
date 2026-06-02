<?php

namespace DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Exceptions;

use Exception;

class VEML7000Exception extends Exception
{
    public static function invalidProperty(string $name): static
    {
        return new static("Invalid property $name");
    }
}

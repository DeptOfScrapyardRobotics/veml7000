<?php

namespace DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Concerns;

use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000ReadRegister;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000WriteRegister;

trait VEML7000InternalAPI
{
    protected function write(VEML7000WriteRegister $register_hex, array $command_data = []): ?int
    {
        $payload = [$register_hex->value & 0xFF, ...$command_data];

        return $this->carrier->write($payload);
    }

    protected function read(VEML7000ReadRegister $register_hex, int $length): array
    {
        return $this->carrier->readWrite([$register_hex->value & 0xFF], $length);
    }
}

<?php

namespace DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Factory;

use BareMetal\CircuitFactory;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000Gain;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000IntegrationTime;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000Mode;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\VEML7000;
use Exception;
use Waveforms\Carriers\I2C\Factory\I2CConnectionBuilder;

class VEML7000Factory extends CircuitFactory
{
    public ?I2CConnectionBuilder $connection = null;

    protected VEML7000Mode $mode_enum = VEML7000Mode::PSM_4000;

    protected VEML7000Gain $gain_enum = VEML7000Gain::NORMAL;

    protected VEML7000IntegrationTime $integration_time_enum = VEML7000IntegrationTime::MS100;

    public function __construct(
        public I2CConnectionBuilder $i2c_connection,

    ) {}

    public function i2c(string|int $chip_device, int $slave_address): static
    {
        $this->connection = $this->i2c_connection->firstly($chip_device)
            ->slaveAddress($slave_address);

        return $this;
    }

    public function create(): VEML7000
    {
        $carrier = $this->connection?->boot();
        if (is_null($carrier)) {
            throw new Exception('A connection was not registered.');
        }

        return new VEML7000(
            $carrier,
            $this->mode_enum,
            $this->gain_enum,
            $this->integration_time_enum
        );
    }
}

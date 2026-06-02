<?php

namespace DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000;

use BareMetal\IntegratedCircuit;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Concerns\VEML7000API;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000Gain;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000IntegrationTime;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000Mode;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Exceptions\VEML7000Exception;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Factory\VEML7000Factory;
use Exception;
use RealityInterface\Sensors\Attributes\MeasuresLuminance;
use RealityInterface\Sensors\Contracts\Applied\AmbientLighting\SingleChannelLuxSensor;
use RealityInterface\Sensors\Enums\SensorType;
use Waveforms\Carriers\I2C\I2C;
use Waveforms\Carriers\I2C\I2CDevice;

/**
 * @property int $light
 * @property int $white
 * @property bool $light_interrupt
 * @property VEML7000IntegrationTime $light_integration_time
 * @property int $light_high_threshold
 * @property int $light_low_threshold
 * @property bool $light_interrupt_high
 * @property bool $light_interrupt_low
 * @property VEML7000Mode $light_psm
 * @property bool $light_psm_en
 * @property int $psm_value
 * @property VEML7000Gain $light_gain
 * @property bool $light_shutdown
 * @property float $resolution
 * @property float $lux
 * @property float $autolux
 */
#[MeasuresLuminance(SensorType::LUX)]
class VEML7000 extends IntegratedCircuit implements SingleChannelLuxSensor
{
    use VEML7000API;

    protected bool $booted = false;

    public function __construct(
        protected readonly I2CDevice $carrier,
        protected VEML7000Mode $mode_enum,
        protected VEML7000Gain $gain_enum,
        protected VEML7000IntegrationTime $integration_time_enum
    ) {
        $this->boot();
    }

    public function getLuminance(): int|float
    {
        return $this->lux;
    }

    /**
     * @throws VEML7000Exception
     */
    public function __get(string $name): mixed
    {
        return match ($name) {
            'light' => $this->getLight(),
            'white' => $this->getWhite(),
            'light_interrupt' => $this->getLightInterrupt(),
            'light_integration_time' => $this->getLightIntegrationTime(),
            'light_high_threshold' => $this->getLightHighThreshold(),
            'light_low_threshold' => $this->getLightLowThreshold(),
            'light_interrupt_high' => $this->getLightInterruptHigh(),
            'light_interrupt_low' => $this->getLightInterruptLow(),
            'light_psm' => $this->getLightPsm(),
            'light_psm_en' => $this->getLightPsmEn(),
            'psm_value' => $this->getPsmValue(),
            'resolution' => $this->resolution(),
            'lux' => $this->lux(),
            'autolux' => $this->autolux(),
            'light_gain' => $this->getLightGain(),
            'light_shutdown' => $this->isLightShutdown(),
            default => throw VEML7000Exception::invalidProperty($name)
        };
    }

    /**
     * @throws VEML7000Exception
     */
    public function __set(string $name, mixed $value): void
    {
        match ($name) {
            'light_interrupt' => $this->setLightInterrupt($value),
            'light_integration_time' => $this->setLightIntegrationTime($value),
            'light_high_threshold' => $this->setLightHighThreshold($value),
            'light_low_threshold' => $this->setLightLowThreshold($value),
            'light_psm' => $this->setLightPsm($value),
            'light_psm_en' => $this->setLightPsmEn($value),
            'psm_value' => $this->setPsmValue($value),
            'light_gain' => $this->setLightGain($value),
            'light_shutdown' => $this->toggleLightShutdown($value),
            default => throw VEML7000Exception::invalidProperty($name)
        };
    }

    protected function boot(): void
    {
        if (! $this->booted) {
            $gain_enum = $this->gain_enum;
            foreach (range(0, 3) as $i) {
                $this->light_gain = VEML7000Gain::EIGHTH;
                $this->light_shutdown = false;
            }
            $this->booted = true;
            $this->setLightGain($gain_enum);
        }
    }

    /**
     * @throws Exception
     */
    public static function connection(string $driver): VEML7000Factory
    {
        return new VEML7000Factory(
            I2C::connection($driver)
        );
    }
}

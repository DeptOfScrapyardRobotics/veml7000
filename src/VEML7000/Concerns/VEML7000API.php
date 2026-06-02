<?php

namespace DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Concerns;

use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000Gain;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000IntegrationTime;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000Mode;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000ReadRegister;
use DeptOfScrapyardRobotics\Sensors\VEML7000\VEML7000\Enums\VEML7000WriteRegister;
use InvalidArgumentException;

trait VEML7000API
{
    use VEML7000InternalAPI;

    protected float $last_read = 0.0;

    public function getLight(): int
    {
        $bytes = $this->read(VEML7000ReadRegister::ALS, 2);

        return isset($bytes[0], $bytes[1]) ? (($bytes[1] << 8) | $bytes[0]) : -1;
    }

    public function getWhite(): int
    {
        $bytes = $this->read(VEML7000ReadRegister::WHITE, 2);

        return isset($bytes[0], $bytes[1]) ? (($bytes[1] << 8) | $bytes[0]) : -1;
    }

    public function setLightInterrupt(bool $flag): void
    {
        $light_config = $this->read(VEML7000ReadRegister::ALS_CONF_0, 2);
        $low_byte = $light_config[0] ?? 0;
        $high_byte = $light_config[1] ?? 0;
        $interrupt_bit = $flag ? 0b00000010 : 0;
        $low_byte = ($low_byte & 0b11111101) | $interrupt_bit;
        $this->write(VEML7000WriteRegister::ALS_CONF_0, [$low_byte, $high_byte]);
    }

    public function getLightInterrupt(): bool
    {
        $light_config = $this->read(VEML7000ReadRegister::ALS_CONF_0, 2);
        $interrupt_bit = ($light_config[0] ?? 0) & 0b00000010;

        return $interrupt_bit === 2;
    }

    public function setLightIntegrationTime(VEML7000IntegrationTime $integration_time): void
    {
        $light_config = $this->read(VEML7000ReadRegister::ALS_CONF_0, 2);
        $low_byte = $light_config[0] ?? 0;
        $high_byte = $light_config[1] ?? 0;
        $high_byte = ($high_byte & 0b00111111) | $integration_time->value;
        $this->write(VEML7000WriteRegister::ALS_CONF_0, [$low_byte, $high_byte]);
        $this->integration_time_enum = $integration_time;
    }

    public function getLightIntegrationTime(): VEML7000IntegrationTime
    {
        $light_config = $this->read(VEML7000ReadRegister::ALS_CONF_0, 2);

        return VEML7000IntegrationTime::from(($light_config[1] ?? 0) & 0b11000000);
    }

    public function setLightHighThreshold(int $value): void
    {
        $this->write(VEML7000WriteRegister::ALS_WH, [$value & 0xFF, ($value >> 8) & 0xFF]);
    }

    public function getLightHighThreshold(): int
    {
        $bytes = $this->read(VEML7000ReadRegister::ALS_WH, 2);

        return isset($bytes[0], $bytes[1]) ? (($bytes[1] << 8) | $bytes[0]) : -1;
    }

    public function setLightLowThreshold(int $value): void
    {
        $this->write(VEML7000WriteRegister::ALS_WL, [$value & 0xFF, ($value >> 8) & 0xFF]);
    }

    public function getLightLowThreshold(): int
    {
        $bytes = $this->read(VEML7000ReadRegister::ALS_WL, 2);

        return isset($bytes[0], $bytes[1]) ? (($bytes[1] << 8) | $bytes[0]) : -1;
    }

    public function getLightInterruptHigh(): bool
    {
        $bytes = $this->read(VEML7000ReadRegister::INTERRUPT, 2);
        $status = isset($bytes[0], $bytes[1]) ? (($bytes[1] << 8) | $bytes[0]) : 0;

        return (($status >> 14) & 0x01) === 1;
    }

    public function getLightInterruptLow(): bool
    {
        $bytes = $this->read(VEML7000ReadRegister::INTERRUPT, 2);
        $status = isset($bytes[0], $bytes[1]) ? (($bytes[1] << 8) | $bytes[0]) : 0;

        return (($status >> 15) & 0x01) === 1;
    }

    public function setLightPsm(VEML7000Mode $mode): void
    {
        $power_saving = $this->read(VEML7000ReadRegister::POWER_SAVING, 2);
        $low_byte = $power_saving[0] ?? 0;
        $high_byte = $power_saving[1] ?? 0;
        $low_byte = ($low_byte & 0b11001111) | $mode->value;
        $this->write(VEML7000WriteRegister::POWER_SAVING, [$low_byte, $high_byte]);
        $this->mode_enum = $mode;
    }

    public function getLightPsm(): VEML7000Mode
    {
        $power_saving = $this->read(VEML7000ReadRegister::POWER_SAVING, 2);

        return VEML7000Mode::from(($power_saving[0] ?? 0) & 0b00110000);
    }

    public function setLightPsmEn(bool $flag): void
    {
        $power_saving = $this->read(VEML7000ReadRegister::POWER_SAVING, 2);
        $low_byte = $power_saving[0] ?? 0;
        $high_byte = $power_saving[1] ?? 0;
        $psm_en_bit = $flag ? 0b00000001 : 0;
        $low_byte = ($low_byte & 0b11111110) | $psm_en_bit;
        $this->write(VEML7000WriteRegister::POWER_SAVING, [$low_byte, $high_byte]);
    }

    public function getLightPsmEn(): bool
    {
        $power_saving = $this->read(VEML7000ReadRegister::POWER_SAVING, 2);
        $psm_en_bit = ($power_saving[0] ?? 0) & 0b00000001;

        return $psm_en_bit === 1;
    }

    public function setLightGain(VEML7000Gain $gain): void
    {
        $light_config = $this->read(VEML7000ReadRegister::ALS_CONF_0, 2);
        $low_byte = $light_config[0] ?? 0;
        $high_byte = $light_config[1] ?? 0;
        $high_byte = ($high_byte & 0b11001111) | $gain->value;
        $this->write(VEML7000WriteRegister::ALS_CONF_0, [$low_byte, $high_byte]);
        $this->gain_enum = $gain;
    }

    public function getLightGain(): VEML7000Gain
    {
        $light_config = $this->read(VEML7000ReadRegister::ALS_CONF_0, 2);
        $gain = VEML7000Gain::from(($light_config[1] ?? 0) & 0b00110000);

        return $gain;
    }

    public function toggleLightShutdown(bool $flag): void
    {
        $light_config = $this->read(VEML7000ReadRegister::ALS_CONF_0, 2);
        $low_byte = $light_config[0] ?? 0;
        $high_byte = $light_config[1] ?? 0;
        $shutdown_bit = $flag ? 0b00000001 : 0;
        $low_byte = ($low_byte & 0b11111110) | $shutdown_bit;
        $this->write(VEML7000WriteRegister::ALS_CONF_0, [$low_byte, $high_byte]);
    }

    public function isLightShutdown(): bool
    {
        $light_config = $this->read(VEML7000ReadRegister::ALS_CONF_0, 2);
        $shutdown_bit = ($light_config[0] ?? 0) & 0b00000001;

        return $shutdown_bit === 1;
    }

    public function computeLux(int $als, bool $use_correction = false): float
    {
        $lux = $this->resolution() * $als;
        if ($use_correction) {
            $lux = (((6.0135e-13 * $lux - 9.3924e-9) * $lux + 8.1488e-5) * $lux + 1.0023) * $lux;
        }

        return $lux;
    }

    public function integrationTimeValue(): int
    {
        return $this->getLightIntegrationTime()->milliseconds();
    }

    public function gainValue(): float
    {
        return $this->getLightGain()->multiplier();
    }

    public function resolution(): float
    {
        $resolution_at_max = 0.0042;
        $gain_max = 2;
        $integration_time_max = 800;

        if ($this->gainValue() === $gain_max && $this->integrationTimeValue() === $integration_time_max) {
            return $resolution_at_max;
        }

        return
            $resolution_at_max
            * ($integration_time_max / $this->integrationTimeValue())
            * ($gain_max / $this->gainValue());
    }

    public function lux(): float
    {
        return $this->resolution() * $this->getLight();
    }

    public function autolux(): float
    {
        $gain_settings = [
            VEML7000Gain::EIGHTH,
            VEML7000Gain::QUARTER,
            VEML7000Gain::NORMAL,
            VEML7000Gain::DOUBLE,
        ];
        $integration_time_settings = [
            VEML7000IntegrationTime::MS25,
            VEML7000IntegrationTime::MS50,
            VEML7000IntegrationTime::MS100,
            VEML7000IntegrationTime::MS200,
            VEML7000IntegrationTime::MS400,
            VEML7000IntegrationTime::MS800,
        ];

        $gain_index = array_search($this->getLightGain(), $gain_settings, true);
        if ($gain_index === false) {
            $gain_index = 0;
        }

        $it_index = array_search($this->getLightIntegrationTime(), $integration_time_settings, true);
        if ($it_index === false) {
            $it_index = 2;
        }

        $use_correction = false;
        $als = $this->_readALSWait();

        if ($als <= 100) {
            while ($als <= 100 && ! ($gain_index === 3 && $it_index === 5)) {
                if ($gain_index < 3) {
                    $gain_index++;
                    $this->setLightGain($gain_settings[$gain_index]);
                } elseif ($it_index < 5) {
                    $it_index++;
                    $this->setLightIntegrationTime($integration_time_settings[$it_index]);
                }

                $als = $this->_readALSWait();
            }
        } else {
            $use_correction = true;
            while ($als > 10000 && $it_index > 0) {
                $it_index--;
                $this->setLightIntegrationTime($integration_time_settings[$it_index]);
                $als = $this->_readALSWait();
            }
        }

        return $this->computeLux((int) $als, $use_correction);
    }

    public function _readALSWait(): float
    {
        $time_to_wait = 2 * $this->integrationTimeValue();
        $time_waited = $this->milliseconds() - $this->last_read;
        if ($time_waited < $time_to_wait) {
            usleep((int) (($time_to_wait - $time_waited) * 1000));
        }

        $this->last_read = $this->milliseconds();

        return (float) $this->getLight();
    }

    public function waitAutolux(float $wait_time): void
    {
        $minimum_wait_time = $this->integrationTimeValue() / 1000;
        $actual_wait_time = max($minimum_wait_time, $wait_time);
        usleep((int) ($actual_wait_time * 1_000_000));
    }

    public function getPsmValue(): int
    {
        return $this->getLightPsm()->value();
    }

    public function setPsmValue(int $value): void
    {
        $mode = match ($value) {
            500 => VEML7000Mode::PSM_500,
            1000 => VEML7000Mode::PSM_1000,
            2000 => VEML7000Mode::PSM_2000,
            4000 => VEML7000Mode::PSM_4000,
            default => throw new InvalidArgumentException("Invalid PSM value {$value}"),
        };

        $this->setLightPsm($mode);
    }

    protected function milliseconds(): float
    {
        return microtime(true) * 1000;
    }
}

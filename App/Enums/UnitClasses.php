<?php

namespace App\Enums;

use App\Exceptions\InvalidArgumentException;
use App\Units\BTR;
use App\Units\Gun;
use App\Units\Soldier;
use App\Units\Tank;

class UnitClasses
{
    public const SOLDIER = Soldier::class;
    public const TANK = Tank::class;
    public const GUN = Gun::class;
    public const BTR = BTR::class;

    /**
     *
     * */
    public static function getClassUnitByType(string $type): string
    {
        return match (strtolower($type)) {
            UnitTypes::SOLDIER => self::SOLDIER,
            UnitTypes::TANK => self::TANK,
            UnitTypes::GUN => self::GUN,
            UnitTypes::BTR => self::BTR,
            default => throw new InvalidArgumentException("Неизвестный тип юнита: $type")
        };
    }

}
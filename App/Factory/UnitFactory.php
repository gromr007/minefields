<?php

namespace App\Factory;

use App\Enums\UnitClasses;
use App\Enums\UnitTypes;
use App\Exceptions\InvalidArgumentException;
use App\Helpers\Str;
use App\Units\BTR;
use App\Units\Gun;
use App\Units\Soldier;
use App\Units\Tank;
use App\Units\Unit;

/**
 * Фабрика для создания юнитов
*/
class UnitFactory
{

    /**
     * @param string $type
     * @param int $x
     * @param int $y
     * @param int $count
     * @return array<int,Unit>
     * @throws InvalidArgumentException
     * */
    public static function createUnit(string $type, int $x=0, int $y=0, int $count=1): array
    {
        $units = [];
        $classUnit = UnitClasses::getClassUnitByType($type);
        for ($i = 1; $i <= $count; $i++) {
            $units[] = (new $classUnit($x, $y))->setName('№' . Str::getRandomString(5));
        }
        return $units;

    }

}
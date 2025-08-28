<?php

namespace App\Units;

use App\Actions\CanShoot;
use App\Actions\CanMove;
use App\Enums\UnitTypes;

/**
 * Пушка
 */
class Gun extends Unit implements CanShoot, CanMove
{
    /**
     * Конструктор пушки
     * @param int $x Начальная координата X
     * @param int $y Начальная координата Y
     */
    public function __construct(int $x = 0, int $y = 0)
    {
        parent::__construct($x, $y);
    }

    /**
     * Записывает имя юнита
     * @return string $dopName имя юнита
     */
    public function setName(string $dopName): self
    {
        $this->name = UnitTypes::GUN_NAME . ' ' . $dopName;
        return $this;
    }

    /**
     * Производит выстрел из пушки
     * @return void
     */
    public function shoot(): void
    {
        if (!$this->isAlive) {
            echo "{$this->name} уничтожена и не может стрелять. </br> \n";
            return;
        }
        echo "{$this->name} производит выстрел! </br> \n";
    }

    /**
     * Получает тип юнита
     * @return string Тип юнита ('gun')
     */
    public function getType(): string
    {
        return UnitTypes::GUN;
    }


    /**
     * Перемещает пушку
     * @param int $x Целевая координата X
     * @param int $y Целевая координата Y
     * @return bool Успешность перемещения
     */
    public function move(int $x, int $y): bool
    {
        if (!$this->isAlive) {
            echo "{$this->name} разбита и не может двигаться. </br> \n";
            return false;
        }
        echo "{$this->name} перемещается в координату ($x, $y) </br> \n";
        $this->x = $x;
        $this->y = $y;
        return true;
    }
}
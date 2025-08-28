<?php

namespace App\Units;

use App\Actions\CanMove;
use App\Actions\CanShoot;
use App\Enums\UnitTypes;

/**
 * Солдат
 */
class Soldier extends Unit implements CanShoot, CanMove
{
    /**
     * Конструктор солдата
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
        $this->name = UnitTypes::SOLDIER_NAME . ' ' . $dopName;
        return $this;
    }

    /**
     * Производит выстрел из автомата
     * @return void
     */
    public function shoot(): void
    {
        if (!$this->isAlive) {
            echo "{$this->name} мёртв и не может стрелять. </br> \n";
            return;
        }
        echo "{$this->name} стреляет из автомата. </br> \n";
    }

    /**
     * Перемещает солдата пешком
     * @param int $x Целевая координата X
     * @param int $y Целевая координата Y
     * @return bool Успешность перемещения
     */
    public function move(int $x, int $y): bool
    {
        if (!$this->isAlive) {
            echo "{$this->name} мёртв и не может двигаться. </br> \n";
            return false;
        }
        echo "{$this->name} перемещается в ($x, $y) </br> \n";
        $this->x = $x;
        $this->y = $y;
        return true;
    }

    /**
     * Получает тип юнита
     * @return string Тип юнита ('soldier')
     */
    public function getType(): string
    {
        return UnitTypes::SOLDIER;
    }
}
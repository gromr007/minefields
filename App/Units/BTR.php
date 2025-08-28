<?php

namespace App\Units;

use App\Actions\CanMove;
use App\Actions\CanTransport;
use App\Enums\UnitTypes;

/**
 * БТР (Бронетранспортёр)
 */
class BTR extends Unit implements CanMove, CanTransport
{
    private ?Unit $passenger = null;

    /**
     * Конструктор БТР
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
        $this->name = UnitTypes::BTR_NAME . ' ' . $dopName;
        return $this;
    }

    /**
     * Перемещает БТР
     * @param int $x Целевая координата X
     * @param int $y Целевая координата Y
     * @return bool Успешность перемещения
     */
    public function move(int $x, int $y): bool
    {
        if (!$this->isAlive) {
            echo "{$this->name} уничтожен и не может двигаться. </br> \n";
            return false;
        }
        echo "{$this->name} перемещается в ($x, $y)"
             . ($this->passenger ? " с {$this->passenger->getName()} </br> \n" : " </br> \n");
        $this->x = $x;
        $this->y = $y;
        return true;
    }

    /**
     * Загружает юнит в БТР
     * @param Unit $unit Юнит для загрузки
     * @return bool Успешность загрузки
     */
    public function load(Unit $unit): bool
    {
        if (!$this->isAlive) {
            echo "{$this->name} уничтожен и не может загружать юниты. </br> \n";
            return false;
        }

        if ($this->passenger !== null) {
            echo "{$this->name} уже перевозит {$this->passenger->getName()}. </br> \n";
            return false;
        }

        // БТР может перевозить только солдат или пушки
        if (!($unit instanceof Soldier) && !($unit instanceof Gun)) {
            echo "{$this->name} не может перевозить {$unit->getName()}. </br> \n";
            return false;
        }

        $this->passenger = $unit;

        echo "{$unit->getName()} загружен в {$this->name}. </br> \n";

        return true;
    }

    /**
     * Выгружает юнит из БТР
     * @return Unit|null Выгруженный юнит или null
     */
    public function unload(): ?Unit
    {
        if (!$this->isAlive) {
            echo "{$this->name} уничтожен и не может разгружать юниты. </br> \n";
            return null;
        }

        if ($this->passenger === null) {
            echo "{$this->name} не перевозит никого. </br> \n";
            return null;
        }

        $unit = $this->passenger;

        echo "{$this->name} пытается выгрузить {$unit->getName()}. </br> \n ";

        $unit->move($this->x, $this->y);

        $this->passenger = null;


        return $unit;
    }

    /**
     * Получает текущего пассажира БТР
     * @return Unit|null Текущий пассажир или null
     */
    public function getPassenger(): ?Unit
    {
        return $this->passenger;
    }

    /**
     * Получает тип юнита
     * @return string Тип юнита ('btr')
     */
    public function getType(): string
    {
        return UnitTypes::BTR;
    }
}
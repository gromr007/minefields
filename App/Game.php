<?php

namespace App;

use App\Actions\CanMove;
use App\Enums\UnitTypes;
use App\Factory\UnitFactory;
use App\Units\Gun;
use App\Units\Soldier;
use App\Units\Tank;
use App\Units\Unit;

/**
 * Класс игры
 */
class Game
{
    private array $units = [];
    private array $mines = [];
    private int $fieldWidth;
    private int $fieldHeight;

    /**
     * Конструктор игры
     *
     * @param int $x ширина поля
     * @param int $y высота поля
     */
    public function __construct(int $x=10, int $y=10)
    {
        $this->fieldWidth = $x;
        $this->fieldHeight = $y;

        $this->initializeMines();
        $this->initializeUnits();

        echo "Start Game! </br> \n";
    }

    /**
     * Инициализирует мины на поле
     * @return void
     */
    private function initializeMines(): void
    {
        // Случайное размещение мин
        for ($x = 0; $x < $this->fieldWidth; $x++) {
            for ($y = 0; $y < $this->fieldHeight; $y++) {
                if (rand(1, 100) <= 20) {
                    $this->mines[$x][$y] = true;
                }
            }
        }
    }

    /**
     * Инициализирует юниты на поле
     * @return void
     */
    private function initializeUnits(): void
    {
        // Создание юнитов согласно условию
        $this->unitsMerge(UnitFactory::createUnit(UnitTypes::BTR, 3, 1, 3));
        $this->unitsMerge(UnitFactory::createUnit(UnitTypes::TANK, 5, 1, 2));
        $this->unitsMerge(UnitFactory::createUnit(UnitTypes::SOLDIER, 2, 1, 2));
        $this->unitsMerge(UnitFactory::createUnit(UnitTypes::SOLDIER, 7, 1, 2));
        $this->unitsMerge(UnitFactory::createUnit(UnitTypes::GUN, 2, 1, 1));
        $this->unitsMerge(UnitFactory::createUnit(UnitTypes::GUN, 9, 1, 1));
    }

    private function unitsMerge(array $units)
    {
        $this->units = array_merge($this->units, $units);
    }

    /**
     * Перемещает юнит на поле
     * @param Unit $unit Юнит для перемещения
     * @param int $x Целевая координата X
     * @param int $y Целевая координата Y
     * @return bool Успешность перемещения
     */
    public function moveUnit(Unit $unit, int $x, int $y): bool
    {
        if ($x < 0 || $x >= $this->fieldWidth || $y < 0 || $y >= $this->fieldHeight) {
            echo "Цель вне поля боя! </br> \n";
            return false;
        }

        // Проверка на мину
        if (isset($this->mines[$x][$y])) {
            $unit->destroy();
            // Мина срабатывает один раз
            unset($this->mines[$x][$y]);
            return false;
        }

        // Перемещение юнита
        if ($unit instanceof CanMove) {
            return $unit->move($x, $y);
        } else {
            echo "Цель не может двигаться";
        }

        return false;
    }

    /**
     * Перемещает пушку с помощью солдат
     * @param Gun $gun Пушка для перемещения
     * @param array $soldiers Массив солдат для перемещения
     * @param int $x Целевая координата X
     * @param int $y Целевая координата Y
     * @return bool Успешность перемещения
     */
    public function moveGunWithSoldiers(Gun $gun, array $soldiers, int $x, int $y): bool
    {
        if (count($soldiers) < 2) {
            echo "Для перемещения пушки нужно 2 солдата! </br> \n";
            return false;
        }

        // Проверка, что все солдаты живы
        foreach ($soldiers as $soldier) {
            if (!$soldier->isAlive()) {
                echo "Не все солдаты живы для перемещения пушки! </br> \n";
                return false;
            }
        }

        echo "Солдаты " . implode(', ', array_map(fn($s) => $s->getName(), $soldiers))
             . " пытаются переместить {$gun->getName()} в ($x, $y) </br> \n";

        return $this->moveUnit($gun, $x, $y);
    }

    /**
     * Проверяет условия победы
     * @return bool Достигнута ли победа
     */
    public function checkVictory(): bool
    {
        $tanksCrossed = 0;
        $soldiersCrossed = 0;

        foreach ($this->units as $unit) {
            if ($unit->isAlive() && $unit->getPosition()['x'] == $this->fieldWidth - 1) {
                if ($unit instanceof Tank) {
                    $tanksCrossed++;
                } elseif ($unit instanceof Soldier) {
                    $soldiersCrossed++;
                }
            }
        }

        if ($tanksCrossed >= 2) {
            echo "ПОБЕДА! 2 танка пересекли минное поле! </br> \n";
            return true;
        }

        if ($soldiersCrossed >= 4) {
            echo "ПОБЕДА! 4 солдата пересекли минное поле! </br> \n";
            return true;
        }

        echo "В Ожидании ПОБЕДЫ! </br> \n";
        return false;
    }

    /**
     * Получает все юниты игры
     * @return array Массив всех юнитов
     */
    public function getUnits(): array
    {
        return $this->units;
    }

    /**
     * Получает юниты по типу
     * @param string $type Тип юнита для поиска
     * @return array Массив юнитов указанного типа
     */
    public function getUnitsByType(string $type): array
    {
        return array_values(array_filter(
            $this->units,
            fn($unit) => $unit->getType() === $type && $unit->isAlive()
        ));
    }
}
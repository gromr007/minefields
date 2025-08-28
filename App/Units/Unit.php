<?php

namespace App\Units;

/**
 * Абстрактный базовый класс для всех юнитов
 */
abstract class Unit
{
    protected int $x;
    protected int $y;
    protected bool $isAlive;
    protected string $name;

    /**
     * Конструктор юнита
     * @param int $x Начальная координата X
     * @param int $y Начальная координата Y
     */
    public function __construct(int $x = 0, int $y = 0)
    {
        $this->x = $x;
        $this->y = $y;
        $this->isAlive = true;
    }

    /**
     * Получает текущую позицию юнита
     * @return array Массив с координатами ['x' => int, 'y' => int]
     */
    public function getPosition(): array
    {
        return ['x' => $this->x, 'y' => $this->y];
    }

    /**
     * Проверяет, жив ли юнит
     * @return bool Состояние юнита
     */
    public function isAlive(): bool
    {
        return $this->isAlive;
    }

    /**
     * Уничтожает юнит
     * @return void
     */
    public function destroy(): void
    {
        $this->isAlive = false;
        echo "{$this->name} уничтожен на позиции ({$this->x}, {$this->y})! </br> \n";
    }

    /**
     * Получает имя юнита
     * @return string Имя юнита
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Получает тип юнита
     * @return string Тип юнита
     */
    abstract public function getType(): string;

    /**
     * Записывает имя юнита
     * @return string $dopName имя юнита
     */
    abstract public function setName(string $dopName): self;
}
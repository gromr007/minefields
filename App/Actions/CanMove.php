<?php

namespace App\Actions;

/**
 * Интерфейс "Двигаться"
 */
interface CanMove
{
    /**
     * Перемещает объект в указанные координаты
     * @param int $x Координата X
     * @param int $y Координата Y
     * @return bool Успешность перемещения
     */
    public function move(int $x, int $y): bool;
}
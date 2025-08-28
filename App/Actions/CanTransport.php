<?php

namespace App\Actions;

use App\Units\Unit;

/**
 * Интерфейс "Перевозить"
 */
interface CanTransport
{
    /**
     * Загружает юнит в транспорт
     * @param Unit $unit Юнит для загрузки
     * @return bool Успешность загрузки
     */
    public function load(Unit $unit): bool;
    
    /**
     * Выгружает юнит из транспорта
     * @return Unit|null Выгруженный юнит или null
     */
    public function unload(): ?Unit;
    
    /**
     * Получает текущего пассажира
     * @return Unit|null Текущий пассажир или null
     */
    public function getPassenger(): ?Unit;
}
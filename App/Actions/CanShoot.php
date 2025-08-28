<?php

namespace App\Actions;

/**
 * Интерфейс "Стрелять"
 */
interface CanShoot
{
    /**
     * Производит выстрел
     * @return void
     */
    public function shoot(): void;
}
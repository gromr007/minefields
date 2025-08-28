<?php

require 'vendor/autoload.php';

use App\Enums\UnitTypes;
use App\Game;

// Пример использования
$game = new Game();

// Получаем юниты
$btrs = $game->getUnitsByType(UnitTypes::BTR);
$soldiers = $game->getUnitsByType(UnitTypes::SOLDIER);
$guns = $game->getUnitsByType(UnitTypes::GUN);
$tanks = $game->getUnitsByType(UnitTypes::TANK);

// Пример действий

//Берем конкретных юнитов
$selectedBtr = $btrs[0];
$selectedSoldier0 = $soldiers[0];
$selectedSoldier1 = $soldiers[1];
$selectedSoldier3 = $soldiers[3];
$selectedGun = $guns[0];

//загружаем Солдат в БТР
$selectedBtr->load($selectedSoldier3);
//Перемещаем БТР
$game->moveUnit($selectedBtr, 5, 5);
//Выгружаем солдат
$selectedBtr->unload();

//Перемещаем пушку
$game->moveGunWithSoldiers($selectedGun, [$selectedSoldier0, $selectedSoldier1], 3, 3);

// Проверка победы
$game->checkVictory();
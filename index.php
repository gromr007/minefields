<?php

require 'vendor/autoload.php';

use App\Enums\UnitTypes;
use App\Game;
//dd('kjkj', spl_autoload_functions());
// Автозагрузка классов
//spl_autoload_register(function ($class) {
//    $file = __DIR__ . '/src/' . str_replace('\\', '/', $class) . '.php';
//    if (file_exists($file)) {
//        require_once $file;
//    }
//});

//// Загрузка интерфейсов
//require_once 'src/Interfaces/CanShoot.php';
//require_once 'src/Interfaces/CanMove.php';
//require_once 'src/Interfaces/CanTransport.php';
//
//// Загрузка классов
//require_once 'src/TransportableType.php';
//require_once 'src/Units/Unit.php';
//require_once 'src/Units/Soldier.php';
//require_once 'src/Units/Gun.php';
//require_once 'src/Units/Tank.php';
//require_once 'src/Units/BTR.php';
//require_once 'src/Game.php';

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
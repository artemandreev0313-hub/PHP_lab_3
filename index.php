<?php
require 'vendor/autoload.php';

use App\MagicClass;
use App\Point;
use App\Vector;

echo "<h3>1. Демонстрация магических методов</h3>";

$obj = new MagicClass();
$obj->someProperty = 123;
$obj->someProperty;
isset($obj->someProperty);
unset($obj->someProperty);
$obj->someMethod();
MagicClass::someStaticMethod();
(string)$obj;
$obj(5);
$copy = clone $obj;
$serialized = serialize($obj);
unserialize($serialized);
var_dump($obj);

echo "<h3>2. Демонстрация геометрии</h3>";

$t1 = new Point(10, 20);
$v1 = new Vector(3, 4);
$v2 = new Vector(0, 0);
$v3 = new Vector(-4, 3);

echo "Создана: $t1<br>";
echo "Создан V1: $v1<br>";
echo "Создан V2: $v2<br>";
echo "Создан V3: $v3<br>";

echo "Длина V1: " . $v1->length() . "<br>";
echo "Длина V2: " . $v2->length() . "<br>";
echo "Длина V3: " . $v3->length() . "<br>";

echo "V2 нулевой? " . ($v2->isZero() ? 'Да' : 'Нет') . "<br>";
echo "V1 и V3 перпендикулярны? " . ($v1->isPerpendicularTo($v3) ? 'Да' : 'Нет') . "<br>";

$t1->moveX($v1->x);
$t1->moveY($v1->y);
echo "Координаты T1 после переноса на V1: $t1<br>";
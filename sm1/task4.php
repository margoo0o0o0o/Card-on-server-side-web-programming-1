<?php

$numbers = [5,12,8,20,3,15,7,1,30,10];

echo "Исходный массив:<br>";

foreach($numbers as $num)
{
echo $num." ";
}

rsort($numbers);

echo "<br><br>Отсортированный массив (по убыванию):<br>";

foreach($numbers as $num)
{
echo $num." ";
}

?>
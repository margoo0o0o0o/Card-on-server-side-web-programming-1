<?php

$S1 = "Маргарита";
$S2 = "Музыка рок";

echo "S1: $S1 <br>";
echo "S2: $S2 <br><br>";

echo "Длина строки S1: ".mb_strlen($S1)."<br><br>";

$S2 = str_replace(" ","&nbsp;&nbsp;&nbsp;",$S2);

echo "S2 с дополнительными пробелами: $S2 <br><br>";

$S1 = str_replace("Маргарита","Павел",$S1);

echo "Новая строка S1: $S1";

?>
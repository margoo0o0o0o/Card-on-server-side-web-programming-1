<form method="post">

Введите x:<br>
<input type="number" name="x" step="any"><br><br>
Введите a:<br>
<input type="number" name="a" step="any"><br><br>
<input type="submit" value="Вычислить">

</form>

<br>

<?php

function calc($x,$a)
{

$b = $x * sqrt(pow(($x*$x + $a*$a),3)) + log($x*$x + sqrt($x*$x + 1),5);

return $b;

}

if(isset($_POST["x"]) && isset($_POST["a"]))
{

$x = $_POST["x"];
$a = $_POST["a"];

$result = calc($x,$a);

echo "x = $x <br>";
echo "a = $a <br>";echo "b = $result";

}

?>
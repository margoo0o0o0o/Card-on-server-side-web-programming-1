<form method="post">
Введите сторону квадрата:<br>
<input type="number" name="a" step="any">
<br><br>
<input type="submit" value="Вычислить">
</form>

<br>

<?php
if(isset($_POST["a"])) {
    echo "Сторона квадрата: " . $_POST["a"] . "<br>";
    echo "Периметр квадрата: " . (4 * $_POST["a"]);
}
?>
<?php
echo "Введите число для вычисления факториала: ";
$number = intval(trim(fgets(STDIN)));

$factorial = 1;
$i = 1;
while ($i <= $number) {
    $factorial *= $i;
    $i++;
}
echo "Факториал числа {$number} равен: {$factorial}\n";

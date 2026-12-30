<?php

$x = -10;
$count = 100;
$step = 2;

$min_value = -2000;
$max_value = 1000;

// Получаем выбранный тип
$type = $_POST['type'] ?? 'A';

// Переменные для статистики
$sum = 0;
$min = null;
$max = null;
$number = 0;

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Матренин Николай Алексеевич, лабораторная работа № 9, вариант 9</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <img src="logo.svg" alt="Логотип университета">
    <h1>Матренин Николай Алексеевич, лабораторная работа № 9, вариант 9</h1>
</header>
<main>

<h2>Выбор типа отображения</h2>

<form method="post">

    <select name="type">

        <option value="A" <?php if ($type == 'A') echo 'selected'; ?>>Тип A</option>

        <option value="B" <?php if ($type == 'B') echo 'selected'; ?>>Тип B</option>

        <option value="C" <?php if ($type == 'C') echo 'selected'; ?>>Тип C</option>

        <option value="D" <?php if ($type == 'D') echo 'selected'; ?>>Тип D</option>

        <option value="E" <?php if ($type == 'E') echo 'selected'; ?>>Тип E</option>

    </select>

    <button type="submit">Показать</button>

</form>

<?php


if ($type == 'B') {
    echo "<ul>";
}

if ($type == 'C') {
    echo "<ol>";
}

if ($type == 'D') {
    echo "<table>";
    echo "<tr><th>№</th><th>X</th><th>F(X)</th></tr>";
}


for ($i = 0; $i < $count; $i++, $x += $step) {


    if ($x <= 10) {
        $f = $x * $x * ($x - 2) + 4;
    }
    else if ($x < 20) {
        $f = 11 * $x - 55;
    }
    else {

        if ($x == 100) {
            $f = "error";
        }
        else {
            $f = ($x - 100) / (100 - $x) - $x / 10 + 2;
        }

    }


    if ($f !== "error") {

        $f = round($f, 3);

        if ($f < $min_value || $f >= $max_value) {
            break;
        }

        $sum += $f;
        $number++;

        if ($min === null || $f < $min) {
            $min = $f;
        }

        if ($max === null || $f > $max) {
            $max = $f;
        }

    }

    // Вывод результата

    if ($type == 'A') {
        echo "f($x) = $f<br>";
    }

    if ($type == 'B' || $type == 'C') {
        echo "<li>f($x) = $f</li>";
    }

    if ($type == 'D') {
        $n = $i + 1;
        echo "<tr><td>$n</td><td>$x</td><td>$f</td></tr>";
    }

    if ($type == 'E') {
        echo "<div class='block'>f($x) = $f</div>";
    }

}

// Закрываем списки и таблицу

if ($type == 'B') {
    echo "</ul>";
}

if ($type == 'C') {
    echo "</ol>";
}

if ($type == 'D') {
    echo "</table>";
}

// Вывод статистики

echo "<div class='stats'>";
echo "<h2>Статистика</h2>";

echo "Сумма: " . round($sum, 3) . "<br>";

if ($number > 0) {

    echo "Количество: $number<br>";

    echo "Среднее: " . round($sum / $number, 3) . "<br>";

    echo "Минимум: $min<br>";

    echo "Максимум: $max<br>";

}

echo "</div>";

?>

</main>

<footer>
    Тип вёрстки: <?php echo $type; ?>
</footer>

</body>
</html>
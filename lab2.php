<?php

// ЗАВДАННЯ 1

$product = 1.0;

for ($k = 1; $k <= 25; $k++) {

    $sum = 0.0;

    for ($n = $k; $n <= $k * $k; $n++) {
        $sum += 1 / $n;
    }

    $product *= (1 + $sum);
}

echo "<h3>Завдання 1</h3>";
echo "Результат добутку: " . $product . "<br><br>";


// ЗАВДАННЯ 2

// Початок вимірювання часу

$start = microtime(true);

echo "<h3>Завдання 2</h3>";

// 1
echo "1) Поточна дата (день.місяць.рік): " . date("d.m.Y") . "<br>";

// 2
echo "2) Поточна дата (рік-місяць-день): " . date("Y-m-d") . "<br>";

// 3
$givenDate = "2026-03-10";
echo "3) День тижня 2026-03-10: " . date("l", strtotime($givenDate)) . "<br>";

// 4
$dateString = "15-02-2026";
$parsed = date_parse_from_format("d-m-Y", $dateString);
echo "4) date_parse_from_format: ";
print_r($parsed);
echo "<br>";

// 5
echo "5) Останній день попереднього місяця: "
    . date("Y-m-t", strtotime("last month")) . "<br>";

// 6
$dateTimeString = "2026-03-02 14:30:00";
$timestamp = strtotime($dateTimeString);
echo "6) Timestamp: $timestamp <br>";

// 7
echo "7) Поточний номер тижня: " . date("W") . "<br>";

// 8
echo "8) Наступна неділя: "
    . date("Y-m-d", strtotime("next Sunday")) . "<br>";

// 9
date_default_timezone_set("Europe/Kyiv");
echo "9) Дата і час (Europe/Kyiv): "
    . date("Y-m-d H:i:s P") . "<br>";

// 10
$info = getdate();
echo "10) getdate(): {$info['mday']}-{$info['mon']}-{$info['year']}<br>";

// 11
echo "11) Перше число наступного місяця: "
    . date("Y-m-01", strtotime("first day of next month")) . "<br>";

// 12
echo "12) microtime(): " . microtime(true) . "<br>";

// 13
$futureDate = new DateTime("2026-12-31");
$today = new DateTime();
$diff = $today->diff($futureDate);
echo "13) Кількість днів до 31.12.2026: "
    . $diff->days . "<br>";

// 14
$dateObj = date_create("2026-05-01");
echo "14) date_create(): "
    . date_format($dateObj, "Y-m-d") . "<br>";

// Кінець вимірювання часу
$end = microtime(true);
$executionTime = $end - $start;

echo "<br><strong>Час виконання скрипта:</strong> "
    . $executionTime . " секунд";

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>PHP демо — числа и картинки</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <!-- Блок 1: 100 случайных чисел -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-4">Генерация 100 случайных чисел</h5>
            <?php
            // Генерация массива из 100 случайных чисел
            $numbers = [];
            for ($i = 0; $i < 100; $i++) {
                $numbers[] = rand(1, 1000);
            }

            // Нахождение минимального и максимального
            $min = min($numbers);
            $max = max($numbers);

            // Вывод чисел
            echo '<p><strong>Список чисел:</strong></p>';
            echo '<p>'.implode(', ', $numbers).'</p>';
            echo '<hr>';
            echo "<p><strong>Минимальное число:</strong> $min</p>";
            echo "<p><strong>Максимальное число:</strong> $max</p>";
            ?>
        </div>
    </div>

    <!-- Блок 2: Картинки из папки -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Картинки из текущей папки</h5>
            <?php
            // Разрешённые расширения
            $allowedExt = ['jpg','jpeg','png','gif','webp','svg'];

            // Сканируем текущую директорию
            $dir = __DIR__;
            $allEntries = @scandir($dir) ?: [];

            // Оставляем только файлы-изображения
            $images = [];
            foreach ($allEntries as $entry) {
                if ($entry === '.' || $entry === '..') continue;
                $path = $dir . DIRECTORY_SEPARATOR . $entry;
                if (!is_file($path)) continue;

                $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
                if (in_array($ext, $allowedExt, true)) {
                    $images[] = $entry;
                }
            }

            if (empty($images)) {
                echo '<div class="alert alert-secondary text-center mb-0">Картинки не найдены. Добавь изображения и обнови страницу.</div>';
            } else {
                // Выводим грид из картинок
                echo '<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3">';
                foreach ($images as $img) {
                    $safeName = htmlspecialchars($img, ENT_QUOTES, 'UTF-8');
                    echo '<div class="col">';
                    echo '  <div class="card h-100 border-0 shadow-sm">';
                    echo '      <img src="'.$safeName.'" class="card-img-top img-fluid" alt="'.$safeName.'" loading="lazy">';
                    echo '      <div class="card-body py-2">';
                    echo '          <p class="card-text small text-truncate mb-0" title="'.$safeName.'">'.$safeName.'</p>';
                    echo '      </div>';
                    echo '  </div>';
                    echo '</div>';
                }
                echo '</div>';
            }
            ?>
        </div>
    </div>
        <!-- Блок 3: Таблица умножения от 2 до 10 -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Таблица умножения от 2 до 10</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>×</th>
                            <?php
                            for ($i = 2; $i <= 10; $i++) {
                                echo "<th>$i</th>";
                            }
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        for ($row = 2; $row <= 10; $row++) {
                            echo "<tr>";
                            echo "<th class='table-light'>$row</th>";
                            for ($col = 2; $col <= 10; $col++) {
                                $result = $row * $col;
                                echo "<td>$result</td>";
                            }
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
        <!-- Блок 4: Депозит под 20% годовых -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Депозит под 20% годовых</h5>
            <p class="text-muted text-center mb-4">
                Начальная сумма: <strong>300</strong> единиц. Ставка: <strong>20%</strong> годовых. Срок: <strong>20 лет</strong>.
            </p>
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Год</th>
                            <th>Сумма на счёте</th>
                            <th>Прибыль за год</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $deposit = 300;        // начальная сумма
                        $rate = 0.20;          // 20% годовых
                        $years = 20;

                        $amount = $deposit;
                        for ($year = 1; $year <= $years; $year++) {
                            $profit = $amount * $rate;
                            $amount += $profit;

                            echo "<tr>";
                            echo "<td>$year</td>";
                            echo "<td>".number_format($amount, 2, '.', ' ')."</td>";
                            echo "<td>".number_format($profit, 2, '.', ' ')."</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php
            // Итог через 20 лет
            $finalProfit = $amount - $deposit;
            echo "<div class='alert alert-success mt-3 mb-0 text-center'>";
            echo "Через 20 лет сумма составит <strong>".number_format($amount, 2, '.', ' ')." единиц</strong>.<br>";
            echo "Общая прибыль: <strong>".number_format($finalProfit, 2, '.', ' ')." единиц</strong>.";
            echo "</div>";
            ?>
        </div>
    </div>
        <!-- Блок 5: Число задом наперёд -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Число задом наперёд</h5>
            <?php
            $number = 347689;
            $reversed = strrev((string)$number);

            echo "<p class='text-center mb-2'><strong>Исходное число:</strong> $number</p>";
            echo "<p class='text-center mb-0'><strong>Перевёрнутое число:</strong> $reversed</p>";
            ?>
        </div>
    </div>

        <!-- Блок 6: Анализ числа по цифрам -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Анализ числа по цифрам</h5>
            <?php
            $number = 347689;

            // Разбиваем на массив цифр
            $digits = str_split((string)$number);
            $digitsInt = array_map('intval', $digits);

            // Подсчёты
            $count = count($digitsInt);
            $minDigit = min($digitsInt);
            $maxDigit = max($digitsInt);
            $sum = array_sum($digitsInt);
            $average = $sum / $count;

            echo "<p><strong>Число:</strong> $number</p>";
            echo "<p><strong>Цифры:</strong> ".implode(', ', $digitsInt)."</p>";
            echo "<p><strong>Количество цифр:</strong> $count</p>";
            echo "<p><strong>Минимальная цифра:</strong> $minDigit</p>";
            echo "<p><strong>Максимальная цифра:</strong> $maxDigit</p>";
            echo "<p><strong>Сумма цифр:</strong> $sum</p>";
            echo "<p><strong>Среднее значение:</strong> ".number_format($average, 2, '.', ' ')."</p>";
            ?>
        </div>
    </div>





</div>
</body>
</html>


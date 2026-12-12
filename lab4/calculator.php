<?php

declare(strict_types=1);

// Обязательно запускаем сессию до любого вывода HTML
session_start();

// Инициализируем массив истории, если его еще нет
if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = [];
}

$result = null;
$error = null;

$rawNum1 = $_POST['num1'] ?? '';
$rawNum2 = $_POST['num2'] ?? '';
$operator = $_POST['operator'] ?? '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Проверяем, не нажата ли кнопка очистки истории
    if (isset($_POST['clear_history'])) {
        $_SESSION['history'] = [];
    } else {
        $num1 = filter_input(INPUT_POST, 'num1', FILTER_VALIDATE_FLOAT);
        $num2 = filter_input(INPUT_POST, 'num2', FILTER_VALIDATE_FLOAT);

        if ($num1 === false || $num1 === null || $num2 === false || $num2 === null) {
            $error = 'Введите корректные числа.';
        } elseif (!in_array($operator, ['+', '-', '*', '/'], true)) {
            $error = 'Неизвестный оператор.';
        } elseif ($operator === '/' && $num2 === 0.0) {
            $error = 'На ноль делить нельзя.';
        } else {
            $result = match ($operator) {
                '+' => $num1 + $num2,
                '-' => $num1 - $num2,
                '*' => $num1 * $num2,
                '/' => $num1 / $num2,
            };

            // Формируем красивую строку для истории и добавляем в начало списка
            $record = sprintf('%s %s %s = %s', $num1, $operator, $num2, $result);
            array_unshift($_SESSION['history'], $record);

            // Ограничим историю, например, 10 последними записями
            $_SESSION['history'] = array_slice($_SESSION['history'], 0, 10);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Калькулятор с историей</title>
</head>
<body>

    <?php if ($error !== null): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php elseif ($result !== null): ?>
        <p style="color: green;"><strong>Результат: <?= htmlspecialchars((string) $result) ?></strong></p>
    <?php endif; ?>

    <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="post">
        <p>
            <label for="num1">Число 1</label><br>
            <input type="number" step="any" name="num1" id="num1" value="<?= htmlspecialchars((string) $rawNum1) ?>" required>
        </p>

        <p>
            <label for="operator">Оператор</label><br>
            <select name="operator" id="operator">
                <option value="+" <?= $operator === '+' ? 'selected' : '' ?>>+</option>
                <option value="-" <?= $operator === '-' ? 'selected' : '' ?>>-</option>
                <option value="*" <?= $operator === '*' ? 'selected' : '' ?>>*</option>
                <option value="/" <?= $operator === '/' ? 'selected' : '' ?>>/</option>
            </select>
        </p>

        <p>
            <label for="num2">Число 2</label><br>
            <input type="number" step="any" name="num2" id="num2" value="<?= htmlspecialchars((string) $rawNum2) ?>" required>
        </p>

        <button type="submit">Считать!</button>
    </form>

    <!-- Блок вывода истории -->
    <?php if (!empty($_SESSION['history'])): ?>
        <hr>
        <h3>История вычислений:</h3>
        <ul>
            <?php foreach ($_SESSION['history'] as $item): ?>
                <li><?= htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
        </ul>

        <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="post">
            <button type="submit" name="clear_history" value="1">Очистить историю</button>
        </form>
    <?php endif; ?>

</body>
</html>

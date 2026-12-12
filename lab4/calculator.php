<?php

declare(strict_types=1);

$result = null;
$error = null;

$rawNum1 = $_POST['num1'] ?? '';
$rawNum2 = $_POST['num2'] ?? '';
$operator = $_POST['operator'] ?? '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = filter_var($rawNum1, FILTER_VALIDATE_FLOAT);
    $num2 = filter_var($rawNum2, FILTER_VALIDATE_FLOAT);

    if ($num1 === false || $num2 === false) {
        $error = 'Введите корректные числа.';
    } elseif (!in_array($operator, ['+', '-', '*', '/'], true)) {
        $error = 'Неизвестный оператор.';
    } else {
        switch ($operator) {
            case '+':
                $result = $num1 + $num2;
                break;
            case '-':
                $result = $num1 - $num2;
                break;
            case '*':
                $result = $num1 * $num2;
                break;
            case '/':
                if ($num2 == 0) {
                    $error = 'На ноль делить нельзя.';
                } else {
                    $result = $num1 / $num2;
                }
                break;
        }
    }
}

if ($error !== null) {
    echo '<p>' . htmlspecialchars($error) . '</p>';
} elseif ($result !== null) {
    echo '<p>Результат: ' . htmlspecialchars((string) $result) . '</p>';
}
?>

<form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="post">
    <p>
        <label for="num1">Число 1</label><br>
        <input type="number" step="any" name="num1" id="num1" value="<?= htmlspecialchars($rawNum1) ?>" required>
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
        <input type="number" step="any" name="num2" id="num2" value="<?= htmlspecialchars($rawNum2) ?>" required>
    </p>
    <button type="submit">Считать!</button>
</form>

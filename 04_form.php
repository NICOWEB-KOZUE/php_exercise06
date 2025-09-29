<?php

$result = '';


if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $num1 = filter_input(INPUT_GET, 'num1');
    $num2 = filter_input(INPUT_GET, 'num2');
    $operator = filter_input(INPUT_GET, 'operator');

    if ($operator === 'addition') {
        $result = "$num1 + $num2 = " . ($num1 + $num2);
    } elseif ($operator === 'subtraction') {
        $result = "$num1 - $num2 = " . ($num1 - $num2);
    } elseif ($operator === 'multiplication') {
        $result = "$num1 * $num2 = " . ($num1 * $num2);
    } elseif ($operator === 'division') {
        $result = "$num1 / $num2 = " . ($num1 / $num2);
    } else {
        $result = "正しい演算子を指定して下さい";
    }
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>GETメソッドによる四則演算</title>
</head>

<body>
    <?php if ($result !== ''): ?>
        <p><?= htmlspecialchars($result, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</body>

</html>

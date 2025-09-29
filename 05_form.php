<?php
$n1 = $n2 = $n3 = '';
$sum = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    $n3 = $_POST['n3'];

    if (is_numeric($n1) && is_numeric($n2) && is_numeric($n3)) {
        $sum = $n1 + $n2 + $n3;
    }
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>複数フォームの合計</title>
</head>

<body>
    <h1>数字を入力してください</h1>

    <?php if ($sum === null): ?>
        <ul>
            <li>全てに数字を入力してください。</li>
        </ul>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label>1つめの数字</label><br>
            <input type="number" name="n1" value="<?= htmlspecialchars($n1, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div>
            <label>2つめの数字</label><br>
            <input type="number" name="n2" value="<?= htmlspecialchars($n2, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div>
            <label>3つめの数字</label><br>
            <input type="number" name="n3" value="<?= htmlspecialchars($n3, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div>
            <input type="submit" value="送信">
        </div>
    </form>

    <?php if ($sum !== null): ?>
        <p>合計値は <?= $sum ?> です</p>
    <?php endif; ?>
</body>

</html>

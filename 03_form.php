<?php

// 変数を用意
$age = '';

// methodがPOSTだったら変数に値をセットする
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $age = $_POST['age'];
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>バリデーションの作成</title>
</head>

<body>
    <h1>POSTメソッド</h1>

    <?php if ($age === ''): ?>
        <ul>
            <li>年齢を入力してください。</li>
        </ul>
    <?php endif; ?>

    <form action="" method="post">
        <div>
            <label for="age">年齢</label>
            <br>
            <input type="number" name="age">
        </div>
        <div>
            <input type="submit" value="送信">
        </div>
    </form>

    <?php if ($age !== ''): ?>
        <p>私は<?= htmlspecialchars($age, ENT_QUOTES, 'UTF-8') ?>歳です</p>
    <?php endif; ?>
</body>

</html>

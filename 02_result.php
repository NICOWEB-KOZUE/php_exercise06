<?php

$name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
}

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>フォームの結果</title>
</head>

<body>
    <?php if ($name !== ''): ?>
        <p>私の名前は<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>です。</p>
    <?php endif; ?>
    <p><a href="02_form.php">戻る</a></p>
</body>

</html>

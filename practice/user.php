cat << 'EOF' > ~/php-practice/src/7-3-4_hands-on/practice/user.php
<?php

declare(strict_types=1);

class User
{
    public string $name;
    public int $age;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function introduce(): string
    {
        return "こんにちは、私は{$this->name}です。{$this->age}歳です。";
    }

    public function checkAdult(): string
    {
        $status = $this->age >= 20 ? '成人' : '未成年';

        return "{$this->name}さんは{$status}です。";
    }
}

$users = [
    new User('田中太郎', 25),
    new User('佐藤花子', 17),
    new User('鈴木一郎', 30),
];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー管理プログラム</title>
</head>
<body>
    <h1>ユーザー管理プログラム</h1>

    <h2>自己紹介</h2>
    <?php foreach ($users as $user): ?>
        <p><?= htmlspecialchars($user->introduce(), ENT_QUOTES, 'UTF-8') ?></p>
    <?php endforeach; ?>

    <h2>成人判定</h2>
    <?php foreach ($users as $user): ?>
        <p><?= htmlspecialchars($user->checkAdult(), ENT_QUOTES, 'UTF-8') ?></p>
    <?php endforeach; ?>
</body>
</html>
EOF
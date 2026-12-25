<?php
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

reset_database();

echo "Демо-база «Пик» пересоздана.\n";
echo "Файл: " . DB_PATH . "\n\n";
echo "Демо-аккаунты:\n";

foreach (demo_accounts() as $account) {
    echo sprintf("  %-12s %-22s %s\n", $account['role_label'], $account['email'], $account['password']);
}

echo "\nПароли в базе хранятся только в виде необратимого хеша password_hash().\n";

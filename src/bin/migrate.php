<?php
declare(strict_types=1);

require __DIR__ . '../bootstrap.php';

use App\Database;

if (PHP_SAPI !== 'cli') {
    echo "This script can only be run from the command line.";
    exit(1);
}

$pdo = Database::getConnection();

$pdo->exec('
    CREATE TABLE IF NOT EXISTS migrations (
        filename VARCHAR(199) PRIMARY KEY,
        applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB
');

$applied = $pdo->query('SELECT filename From migrations')->fetchAll(PDO::FETCH_COLUMN);

$files = glob(__DIR__ . '/../database/migrations/*.sql');
sort($files);

$count = 0;
foreach ($files as $file) {
    $name = basename($file);
    if (in_array($name, $applied, true)) {
        continue;
    }

    echo "Applying migration: $name\n";
    $pdo->exec(file_get_contents($file));
    $pdo->prepare('INSERT INTO migrations (filename) VALUES (?)')->execute([$name]);
    echo "Migration applied: $name\n";
    $count++;
}

echo $count === 0 ? "Everything is relevant, no migrations to appply. \n" : "Applied $count migrations.\n";
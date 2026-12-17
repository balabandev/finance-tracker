<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use App\Database;

try {
    $pdo = Database::getConnection();
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

    echo '<h1>Connection Successful</h1>';
    echo '<p>Tables:</p><ul>';
    foreach ($tables as $table) {
        echo '<li>' . htmlspecialchars($table) . '</li>';
    }
    echo '</ul>';
} catch (PDOException $e) {
    http_response_code(500);
    echo "❌ Ошибка подключения: " . htmlspecialchars($e->getMessage());
}
<?php
declare(strict_types=1);

namespace App\Models;

use App\Database;

final class Category
{
    private const DEFAULTS = [
        ['Products',    'expense', '#f59e0b'],
        ['Transport',   'expense', '#3b82f6'],
        ['Dwelling',       'expense', '#8b5cf6'],
        ['Health',    'expense', '#ef4444'],
        ['Entertainment', 'expense', '#ec4899'],
        ['Other',      'expense', '#6b7280'],
        ['Salary',    'income',  '#16a34a'],
        ['Moonlighting',  'income',  '#14b8a6'],
        ['Other',      'income',  '#6b7280'],
    ];

    public static function seedDefaults(int $userId): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO categories (user_id, name, type, color) VALUES (?, ?, ?, ?)'
        );

        foreach (self::DEFAULTS as [$name, $type, $color]) {
            $stmt->execute([$userId, $name, $type, $color]);
        }
    }
}
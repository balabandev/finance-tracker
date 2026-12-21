<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Controller;

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home', [
            'features' => [
                ['icon' => 'fa-solid fa-money-bill-1-wave', 'title' => 'Accounting of operations', 'text' => 'Record income and expenses in a couple of clicks.'],
                ['icon' => 'fa-solid fa-folder-open', 'title' => 'Criteria', 'text' => 'Group expenses and where the money goes.'],
                ['icon' => 'fa-solid fa-chart-simple', 'title' => 'Analytics', 'text' => 'Schedules and graphs by months on one screen.']
            ]
        ], 'Home');
    }
}
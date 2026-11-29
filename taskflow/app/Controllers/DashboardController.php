<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Repositories\TaskRepository;

class DashboardController extends Controller
{
    public function index(): void
    {
        $userId = $this->requireAuth();
        $tasks  = (new TaskRepository($userId))->all();

        $done = count(array_filter($tasks, fn($t) => $t->status === 'concluida'));
        $this->view('tasks/dashboard', [
            'title' => 'Dashboard',
            'tasks' => $tasks,
            'total' => count($tasks),
            'done'  => $done,
            'pending' => count($tasks) - $done,
        ]);
    }
}

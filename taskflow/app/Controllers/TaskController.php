<?php
namespace App\Controllers;

use App\Core\{Controller, Session};
use App\Models\Task;
use App\Repositories\TaskRepository;

class TaskController extends Controller
{
    private function repo(): TaskRepository
    {
        return new TaskRepository($this->requireAuth());
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->view('tasks/form', ['title' => 'Nova tarefa', 'task' => null, 'action' => '/tasks/store']);
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $task = $this->taskFromPost(null);
        if ($task === null) $this->redirect('/tasks/create');

        $this->repo()->create($task);
        Session::flash('success', 'Tarefa criada com sucesso!');
        $this->redirect('/dashboard');
    }

    public function edit(): void
    {
        $task = $this->repo()->find((int) ($_GET['id'] ?? 0));
        if (!$task) $this->redirect('/dashboard');
        $this->view('tasks/form', ['title' => 'Editar tarefa', 'task' => $task, 'action' => '/tasks/update']);
    }

    public function update(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $task = $this->taskFromPost($id);
        if ($task === null) $this->redirect("/tasks/edit?id={$id}");

        $this->repo()->update($task);
        Session::flash('success', 'Tarefa atualizada!');
        $this->redirect('/dashboard');
    }

    public function toggle(): void
    {
        $this->verifyCsrf();
        $this->repo()->toggle((int) ($_POST['id'] ?? 0));
        $this->redirect('/dashboard');
    }

    public function destroy(): void
    {
        $this->verifyCsrf();
        $this->repo()->delete((int) ($_POST['id'] ?? 0));
        Session::flash('success', 'Tarefa removida.');
        $this->redirect('/dashboard');
    }

    private function taskFromPost(?int $id): ?Task
    {
        $title = trim($_POST['title'] ?? '');
        $priority = $_POST['priority'] ?? 'media';
        if ($title === '' || !in_array($priority, ['baixa', 'media', 'alta'], true)) {
            Session::flash('error', 'Informe um titulo e uma prioridade valida.');
            return null;
        }
        $due = $_POST['due_date'] ?? '';
        return new Task(
            $id, Session::userId(), $title,
            trim($_POST['description'] ?? '') ?: null,
            $priority,
            $due !== '' ? $due : null
        );
    }
}

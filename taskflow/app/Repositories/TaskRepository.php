<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Task;
use PDO;

/** PADRAO REPOSITORY: CRUD completo de tarefas (sempre filtrando pelo usuario logado). */
class TaskRepository implements RepositoryInterface
{
    private PDO $db;
    private int $userId;

    public function __construct(int $userId)
    {
        $this->db = Database::getConnection();
        $this->userId = $userId;
    }

    /** READ (lista) */
    public function all(): array
    {
        $st = $this->db->prepare(
            "SELECT * FROM tasks WHERE user_id = ?
             ORDER BY status = 'concluida', due_date IS NULL, due_date ASC, id DESC"
        );
        $st->execute([$this->userId]);
        return array_map([Task::class, 'fromArray'], $st->fetchAll());
    }

    /** READ (um) */
    public function find(int $id): ?Task
    {
        $st = $this->db->prepare('SELECT * FROM tasks WHERE id = ? AND user_id = ?');
        $st->execute([$id, $this->userId]);
        $row = $st->fetch();
        return $row ? Task::fromArray($row) : null;
    }

    /** CREATE */
    public function create(Task $t): int
    {
        $st = $this->db->prepare(
            'INSERT INTO tasks (user_id, title, description, priority, due_date) VALUES (?, ?, ?, ?, ?)'
        );
        $st->execute([$this->userId, $t->title, $t->description, $t->priority, $t->dueDate]);
        return (int) $this->db->lastInsertId();
    }

    /** UPDATE */
    public function update(Task $t): bool
    {
        $st = $this->db->prepare(
            'UPDATE tasks SET title = ?, description = ?, priority = ?, due_date = ? WHERE id = ? AND user_id = ?'
        );
        return $st->execute([$t->title, $t->description, $t->priority, $t->dueDate, $t->id, $this->userId]);
    }

    public function toggle(int $id): bool
    {
        $st = $this->db->prepare(
            "UPDATE tasks SET status = IF(status = 'pendente', 'concluida', 'pendente') WHERE id = ? AND user_id = ?"
        );
        return $st->execute([$id, $this->userId]);
    }

    /** DELETE */
    public function delete(int $id): bool
    {
        $st = $this->db->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?');
        return $st->execute([$id, $this->userId]);
    }
}

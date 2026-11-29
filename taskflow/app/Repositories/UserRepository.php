<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\User;
use PDO;

/** PADRAO REPOSITORY: isola o acesso ao banco (tabela users). */
class UserRepository
{
    private PDO $db;
    public function __construct() { $this->db = Database::getConnection(); }

    public function findByEmail(string $email): ?User
    {
        $st = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $st->execute([$email]);
        $row = $st->fetch();
        return $row ? User::fromArray($row) : null;
    }

    public function create(string $name, string $email, string $password): int
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $st = $this->db->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
        $st->execute([$name, $email, $hash]);
        return (int) $this->db->lastInsertId();
    }
}

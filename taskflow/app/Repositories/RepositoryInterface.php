<?php
namespace App\Repositories;

interface RepositoryInterface
{
    public function find(int $id): mixed;
    public function delete(int $id): bool;
}

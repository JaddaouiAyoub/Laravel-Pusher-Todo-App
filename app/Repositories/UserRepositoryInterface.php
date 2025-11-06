<?php

namespace App\Repositories;

interface UserRepositoryInterface
{
    public function create(array $data);
    public function findByEmail(string $email);
    public function findById(int $id);
    public function update(int $id, array $data);
}

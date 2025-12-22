<?php

namespace App\Contracts;

interface CrudInterface
{
    public function index();

    public function find(int $id);

    public function store(array $data);

    public function update(int $id, array $data);

    public function delete(int $id);
}

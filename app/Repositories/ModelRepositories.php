<?php

namespace App\Repositories;

use App\Contracts\CrudInterface;
use Illuminate\Database\Eloquent\Model;

class ModelRepositories implements CrudInterface
{
    public function __construct(public Model $model) {}

    public function index()
    {
        return $this->model->all();
    }

    public function find(int $id)
    {
        return $this->model->find($id);
    }

    public function store(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->model->find($id)?->update($data);
    }

    public function delete(int $id)
    {
        return $this->model->destroy($id);
    }
}

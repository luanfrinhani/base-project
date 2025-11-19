<?php

namespace Src\Infrastructure\Repository;

use App\Models\ExampleModel;
use Src\Domain\Repository\ExampleRepositoryInterface;

class ExampleRepository implements ExampleRepositoryInterface
{
    public function __construct(private readonly ExampleModel $model)
    {
    }

    public function create(array $data)
    {
        // TODO: Implement create() method.
    }

    public function update(array $data, $id)
    {
        // TODO: Implement update() method.
    }

    public function delete($id)
    {
        // TODO: Implement delete() method.
    }
}

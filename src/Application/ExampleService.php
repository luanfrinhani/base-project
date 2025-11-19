<?php

namespace Src\Application;

use Src\Infrastructure\Repository\ExampleRepository;

class ExampleService implements ExampleServiceInterface
{
    public function __construct(private readonly ExampleRepository $repository)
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

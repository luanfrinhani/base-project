<?php

namespace Src\Application;

interface ExampleServiceInterface
{
    public function create(array $data);

    public function update(array $data, $id);

    public function delete($id);
}

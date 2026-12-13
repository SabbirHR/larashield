<?php

namespace Larashield\Support\ResponseBuilder\Contracts;

interface ResourceServiceInterface
{
    // Fluent Setters
    public function setValue($request, $model): self;
    public function message(string $message): self;
    public function responseCode(int $code): self;

    // CRUD methods
    public function index($message = null, $object = null);
    public function store(array $data = [], $message = null, $moreData = null);
    public function show($message = null, $data = null);
    public function update(array $data = [], $model = null, $message = null, $moreData = null);
    public function destroy($model = null, $message = null);
}

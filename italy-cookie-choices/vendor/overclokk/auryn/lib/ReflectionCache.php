<?php

namespace ItalyCookieChoices\Vendor\Auryn;

interface ReflectionCache
{
    public function fetch(string $key): mixed;
    public function store(string $key, mixed $data): void;
}

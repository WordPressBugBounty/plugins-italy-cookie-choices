<?php

declare (strict_types=1);
namespace ItalyCookieChoices\Vendor\ItalyStrap\Empress;

interface Extension
{
    public function name(): string;
    public function execute(AurynConfigInterface $application): void;
}

<?php

declare (strict_types=1);
namespace ItalyCookieChoices\Vendor\ItalyStrap\Cache\Exceptions;

use InvalidArgumentException;
use ItalyCookieChoices\Vendor\Psr\SimpleCache\InvalidArgumentException as PsrInvalidArgumentException;
use function sprintf;
class SimpleCacheInvalidArgumentException extends InvalidArgumentException implements PsrInvalidArgumentException
{
}

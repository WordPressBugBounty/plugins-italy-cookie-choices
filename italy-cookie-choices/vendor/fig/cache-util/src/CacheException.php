<?php

namespace ItalyCookieChoices\Vendor\Fig\Cache;

use ItalyCookieChoices\Vendor\Psr\Cache\CacheException as PsrCacheException;
/**
 * Exception for all exceptions thrown by an Implementing Library.
 */
class CacheException extends \Exception implements PsrCacheException
{
}

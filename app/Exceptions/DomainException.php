<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;
use Throwable;

/**
 * Base class for business-rule failures.
 *
 * The message passed to the constructor is shown to the user verbatim, so it
 * must be safe by contract: human-readable, in Indonesian, and free of
 * internal detail (SQL, file paths, provider payloads, class names).
 *
 * Technical detail belongs in the log context, never in the message.
 */
class DomainException extends RuntimeException
{
    /**
     * @param  array<string, mixed>  $context  Technical detail for the log only.
     */
    public function __construct(
        string $message,
        protected array $context = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }

    /**
     * @return array<string, mixed>
     */
    public function context(): array
    {
        return $this->context;
    }
}

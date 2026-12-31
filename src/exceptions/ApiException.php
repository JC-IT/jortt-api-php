<?php

declare(strict_types=1);

namespace JCIT\jortt\exceptions;

use JCIT\jortt\resources\ErrorDetail;
use JCIT\jortt\resources\ErrorResponse;
use Psr\Http\Message\ResponseInterface;

/**
 * Jortt refused the request, the code of the exception is the HTTP status code.
 *
 * @see https://developer.jortt.nl/#errors
 */
class ApiException extends JorttException
{
    /**
     * @param string|null $errorKey Constant identifier of the error, i.e. `params.invalid`. Null when Jortt did not give one.
     * @param list<ErrorDetail> $details
     */
    final public function __construct(
        string $message,
        int $code,
        public readonly ?string $errorKey = null,
        public readonly array $details = [],
    ) {
        parent::__construct($message, $code);
    }

    public static function fromResponse(ResponseInterface $response): static
    {
        $code = $response->getStatusCode();

        try {
            $error = ErrorResponse::fromArray(json_decode((string) $response->getBody(), true))->error;
        } catch (\TypeError) {
            // For example the error page of a proxy
            return new static(trim("Jortt responded with status {$code} {$response->getReasonPhrase()}"), $code);
        }

        $message = "{$error->message} ({$error->key})";
        foreach ($error->details as $detail) {
            $message .= PHP_EOL . '- ' . (is_null($detail->param) ? '' : "{$detail->param}: ") . "{$detail->message} ({$detail->key})";
        }

        return new static($message, $code, $error->key, $error->details);
    }

    /**
     * Whether one of the details has the key, i.e. `already_sent`.
     */
    public function hasDetail(string $key): bool
    {
        return in_array($key, array_column($this->details, 'key'), true);
    }
}

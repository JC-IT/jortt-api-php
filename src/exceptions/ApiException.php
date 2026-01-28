<?php

namespace JCIT\jortt\exceptions;

use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Throwable;

/**
 * Class ApiException
 * @package JCIT\jortt\exceptions
 */
class ApiException extends \Exception
{
    /**
     * @var string
     */
    protected $field;

    /**
     * @var RequestInterface|null
     */
    protected $request;

    /**
     * @var Response|null
     */
    protected $response;

    /**
     * @param string $message
     * @param int $code
     * @param string|null $field
     * @param ResponseInterface|null $response
     * @param Throwable|null $previous
     * @throws ApiException
     */
    public function __construct(
        $message = "",
        $code = 0,
        $field = null,
        RequestInterface|null $request = null,
        ResponseInterface|null $response = null,
        $previous = null
    )
    {
        if (!empty($field)) {
            $this->field = (string)$field;
            $message .= ". Field: {$this->field}";
        }

        if (!empty($response)) {
            $this->response = $response;
        }

        $this->request = $request;
        if ($request) {
            $requestBody = $request->getBody()->__toString();

            if ($requestBody) {
                $message .= ". Request body: {$requestBody}";
            }
        }

        parent::__construct($message, $code, $previous);
    }

    /**
     * @param $guzzleException
     * @param null $request
     * @param null $previous
     * @return ApiException
     * @throws ApiException
     */
    public static function createFromGuzzleException(
        $guzzleException,
        $request = null,
        $previous = null
    ) {
        // Not all Guzzle Exceptions implement hasResponse() / getResponse()
        if(method_exists($guzzleException, 'hasResponse') && method_exists($guzzleException, 'getResponse')) {
            if($guzzleException->hasResponse()) {
                return static::createFromResponse($guzzleException->getResponse(), $request, $previous);
            }
        }

        return new self($guzzleException->getMessage(), $guzzleException->getCode(), null, $request, null, $previous);
    }

    /**
     * @param ResponseInterface $response
     * @param Throwable|null $previous
     * @return ApiException
     * @throws ApiException
     */
    public static function createFromResponse(
        ResponseInterface $response,
        RequestInterface|null $request = null,
        $previous = null
    ) {
        $object = static::parseResponseBody($response);

        $field = null;
        if (!empty($object->field)) {
            $field = $object->field;
        }

        return new self(
            "Error executing API call ({$object->code}: {$object->key}): {$object->message}" . (!empty($object->details) ? json_encode($object->details) : ''),
            $response->getStatusCode(),
            $field,
            $request,
            $response,
            $previous
        );
    }

    /**
     * @return string|null
     */
    public function getField()
    {
        return $this->field;
    }

    /**
     * @return Response|null
     */
    public function getResponse()
    {
        return $this->response;
    }

    /**
     * @return bool
     */
    public function hasResponse()
    {
        return $this->response !== null;
    }

    /**
     * @param $response
     * @return mixed
     * @throws ApiException
     */
    protected static function parseResponseBody($response)
    {
        $body = (string) $response->getBody();

        $object = @json_decode($body);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new static("Unable to decode Jortt response: '{$body}'.");
        }

        return $object->error;
    }
}

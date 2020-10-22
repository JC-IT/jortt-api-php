<?php

namespace JCIT\jortt\endpoints;

use JCIT\jortt\exceptions\ApiException;
use JCIT\jortt\JorttApiClient;
use JCIT\jortt\resources\BaseCollection;
use JCIT\jortt\resources\BaseResource;
use JCIT\jortt\resources\ResourceFactory;

/**
 * Class EndpointAbstract
 * @package JCIT\jortt\endpoints
 */
abstract class EndpointAbstract
{
    const REST_CREATE = JorttApiClient::HTTP_POST;
    const REST_READ = JorttApiClient::HTTP_GET;
    const REST_GET = JorttApiClient::HTTP_GET;
    const REST_LIST = JorttApiClient::HTTP_GET;
    const REST_PATCH = JorttApiClient::HTTP_PATCH;
    const REST_PUT = JorttApiClient::HTTP_PUT;
    const REST_DELETE = JorttApiClient::HTTP_DELETE;

    /**
     * @var JorttApiClient
     */
    protected $client;

    /**
     * @var string
     */
    protected $resourcePath;

    /**
     * @var bool
     */
    protected $resourcePathPluralize = true;

    /**
     * @var string|null
     */
    protected $parentId;

    /**
     * @param JorttApiClient $api
     */
    public function __construct(JorttApiClient $api)
    {
        $this->client = $api;
    }

    /**
     * @param array $filters
     * @return string
     */
    protected function buildQueryString(array $filters)
    {
        if (empty($filters)) {
            return "";
        }

        foreach ($filters as $key => $value) {
            if ($value === true) {
                $filters[$key] = "true";
            }

            if ($value === false) {
                $filters[$key] = "false";
            }
        }

        return "?" . http_build_query($filters, "", "&");
    }

    /**
     * @param array $body
     * @param array $filters
     * @return BaseResource
     * @throws ApiException
     */
    protected function rest_create(array $body, array $filters)
    {
        $result = $this->client->performHttpCall(
            self::REST_CREATE,
            $this->getResourcePath() . $this->buildQueryString($filters),
            $this->parseRequestBody($body)
        );

        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    /**
     * @param array $body
     * @param array $filters
     * @return BaseResource
     * @throws ApiException
     */
    protected function rest_patch($id, array $body, array $filters)
    {
        $result = $this->client->performHttpCall(
            self::REST_PATCH,
            "{$this->getResourcePath()}/{$id}" . $this->buildQueryString($filters),
            $this->parseRequestBody($body)
        );

        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    /**
     * @param array $body
     * @param array $filters
     * @return BaseResource
     * @throws ApiException
     */
    protected function rest_put($id, array $body, array $filters)
    {
        $result = $this->client->performHttpCall(
            self::REST_PUT,
            "{$this->getResourcePath()}/{$id}" . $this->buildQueryString($filters),
            $this->parseRequestBody($body)
        );

        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    /**
     * Retrieves a single object from the REST API.
     *
     * @param string $id Id of the object to retrieve.
     * @param array $filters
     * @return BaseResource
     * @throws ApiException
     */
    protected function rest_read($id, array $filters)
    {
        if (empty($id)) {
            throw new ApiException("Invalid resource id.");
        }

        $id = urlencode($id);
        $result = $this->client->performHttpCall(
            self::REST_READ,
            "{$this->getResourcePath()}/{$id}" . $this->buildQueryString($filters)
        );

        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    /**
     * Sends a DELETE request to a single Molle API object.
     *
     * @param string $id
     * @param array $body
     *
     * @return BaseResource
     * @throws ApiException
     */
    protected function rest_delete($id, array $body = [])
    {
        if (empty($id)) {
            throw new ApiException("Invalid resource id.");
        }

        $id = urlencode($id);
        $result = $this->client->performHttpCall(
            self::REST_DELETE,
            "{$this->getResourcePath()}/{$id}",
            $this->parseRequestBody($body)
        );

        if ($result === null) {
            return null;
        }

        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    /**
     * Get a collection of objects from the REST API.
     *
     * @param int $page
     * @param int $perPage
     * @param array $filters
     *
     * @return BaseCollection
     * @throws ApiException
     */
    protected function rest_list($page = 1, $perPage = null, array $filters = [])
    {
        $filters = array_merge(["page" => $page, "per_page" => $perPage], $filters);

        $apiPath = $this->getResourcePath() . $this->buildQueryString($filters);

        $result = $this->client->performHttpCall(self::REST_LIST, $apiPath);

        /** @var BaseCollection $collection */
        $collection = $this->getResourceCollectionObject($result->pagination ?? null);

        foreach ($result->{$this->getResultResourcePath()} as $dataResult) {
            $collection[] = ResourceFactory::createFromApiResult($dataResult, $this->getResourceObject());
        }

        return $collection;
    }

    /**
     * Get the object that is used by this API endpoint. Every API endpoint uses one type of object.
     *
     * @return BaseResource
     */
    abstract protected function getResourceObject();

    /**
     * @param string $resourcePath
     */
    public function setResourcePath($resourcePath)
    {
        $this->resourcePath = strtolower($resourcePath);
    }

    /**
     * @param null $pluralize
     * @return string
     */
    public function getResourcePath($pluralize = null)
    {
//        if (strpos($this->resourcePath, "_") !== false) {
//            list($parentResource, $childResource) = explode("_", $this->resourcePath, 2);
//
//            if (empty($this->parentId)) {
//                throw new ApiException("Subresource '{$this->resourcePath}' used without parent '$parentResource' ID.");
//            }
//
//            return "$parentResource/{$this->parentId}/$childResource";
//        }

        return $this->resourcePath . (($pluralize ?? $this->resourcePathPluralize) ? 's' : '');
    }

    /**
     * @param null $pluralize
     * @return string
     */
    public function getResultResourcePath($pluralize = null)
    {
        return $this->getResourcePath($pluralize);
    }

    /**
     * @param array $body
     * @return null|string
     * @throws ApiException
     */
    protected function parseRequestBody(array $body)
    {
        if (empty($body)) {
            return null;
        }

        try {
            $encoded = \GuzzleHttp\json_encode($body);
        } catch (\InvalidArgumentException $e) {
            throw new ApiException("Error encoding parameters into JSON: '".$e->getMessage()."'.");
        }

        return $encoded;
    }
}

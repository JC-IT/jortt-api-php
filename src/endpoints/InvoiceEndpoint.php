<?php

namespace JCIT\jortt\endpoints;

use JCIT\jortt\exceptions\ApiException;
use JCIT\jortt\resources\Invoice;
use JCIT\jortt\resources\InvoiceCollection;

/**
 * Class InvoiceEndpoint
 * @package JCIT\wowza\endpoints
 */
class InvoiceEndpoint extends CollectionEndpointAbstract
{
    protected $resourcePath = 'invoices';

    /**
     * @param array $data
     * @param array $filters
     * @return Invoice
     * @throws ApiException
     */
    public function create(array $data = [], array $filters = []): Invoice
    {
        return $this->rest_create($data, $filters);
    }

    /**
     * @param string $id Id of the object to retrieve.
     * @param array $filters
     * @return string
     * @throws ApiException
     */
    public function download($id, array $filters = []): string
    {
        if (empty($id)) {
            throw new ApiException("Invalid resource id.");
        }

        $id = urlencode($id);
        $result = $this->client->performHttpCall(
            self::REST_READ,
            "{$this->getResourcePath()}/{$id}/download" . $this->buildQueryString($filters)
        );

        return $result->data->download_location;
    }

    /**
     * @param int $count
     * @param \stdClass $_links
     * @return InvoiceCollection
     */
    protected function getResourceCollectionObject($count, $_links): InvoiceCollection
    {
        return new InvoiceCollection($this->client, $count, $_links);
    }

    /**
     * @return Invoice
     */
    protected function getResourceObject(): Invoice
    {
        return new Invoice($this->client);
    }

    /**
     * @param int $page
     * @param array $parameters
     * @return InvoiceCollection
     * @throws ApiException
     */
    public function list(int $page = 1, array $parameters = []): InvoiceCollection
    {
        return $this->rest_list($page, $parameters);
    }

    /**
     * @param $id
     * @param array $filters
     * @return Invoice
     * @throws ApiException
     */
    public function read($id, array $filters = []): Invoice
    {
        return $this->rest_read($id, $filters);
    }
}
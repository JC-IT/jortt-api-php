<?php

namespace JCIT\jortt\endpoints;

use JCIT\jortt\exceptions\ApiException;
use JCIT\jortt\resources\Customer;
use JCIT\jortt\resources\CustomerCollection;
use JCIT\jortt\resources\ResourceFactory;
use JCIT\jortt\resources\VatPercentagesForCustomer;
use yii\helpers\Json;

/**
 * Class LiveStreamEndpoint
 * @package JCIT\wowza\endpoints
 */
class CustomerEndpoint extends CollectionEndpointAbstract
{
    protected $resourcePath = 'customers';

    /**
     * @param array $data
     * @param array $filters
     * @return Customer
     * @throws ApiException
     */
    public function create(array $data = [], array $filters = []): Customer
    {
        return $this->rest_create($data, $filters);
    }

    /**
     * @param string $id
     * @param array $body
     * @throws ApiException
     */
    public function delete(string $id, $body = []): void
    {
        $this->rest_delete($id, $body);
    }

    /**
     * @param int $count
     * @param \stdClass $_links
     * @return CustomerCollection
     */
    protected function getResourceCollectionObject($count, $_links): CustomerCollection
    {
        return new CustomerCollection($this->client, $count, $_links);
    }

    /**
     * @return Customer
     */
    protected function getResourceObject(): Customer
    {
        return new Customer($this->client);
    }

    /**
     * @param int $page
     * @param array $parameters
     * @return CustomerCollection
     * @throws ApiException
     */
    public function list(int $page = 1, array $parameters = []): CustomerCollection
    {
        return $this->rest_list($page, $parameters);
    }

    /**
     * @param $id
     * @param array $filters
     * @return Customer
     * @throws ApiException
     */
    public function read($id, array $filters = []): Customer
    {
        return $this->rest_read($id, $filters);
    }

    /**
     * @param string $id
     * @param array $data
     * @param array $filters
     * @throws ApiException
     */
    public function update(string $id, array $data = [], array $filters = []): void
    {
        $this->rest_put($id, $data, $filters);
    }

    public function vatPercentages(string $id): VatPercentagesForCustomer
    {
        $result = $this->client->performHttpCall(
            self::REST_READ,
            "{$this->getResourcePath()}/{$id}/vat-percentages",
        );

        return ResourceFactory::createFromApiResult($result->data, new VatPercentagesForCustomer($this->client));
    }
}

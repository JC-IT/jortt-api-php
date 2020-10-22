<?php

namespace JCIT\jortt\endpoints;

use JCIT\jortt\resources\BaseCollection;

/**
 * Class CollectionEndpointAbstract
 * @package JCIT\jortt\endpoints
 */
abstract class CollectionEndpointAbstract extends EndpointAbstract
{
    /**
     * Get the collection object that is used by this API endpoint. Every API endpoint uses one type of collection object.
     *
     * @param \stdClass|null $_pagination
     * @param array $filters
     *
     * @return BaseCollection
     */
    abstract protected function getResourceCollectionObject($_pagination, $filters = []);
}

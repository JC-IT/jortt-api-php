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
     * @param int $count
     * @param \stdClass $_links
     *
     * @return \Mollie\Api\Resources\BaseCollection
     */
    abstract protected function getResourceCollectionObject($count, $_links);
}

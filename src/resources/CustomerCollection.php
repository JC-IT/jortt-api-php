<?php

namespace JCIT\jortt\resources;

/**
 * Class CustomerCollection
 * @package JCIT\jortt\resources
 */
class CustomerCollection extends CursorCollection
{
    /**
     * @return string
     */
    public function getCollectionResourceName()
    {
        return 'customers';
    }

    /**
     * @return Customer
     */
    protected function createResourceObject()
    {
        return new Customer($this->client);
    }
}
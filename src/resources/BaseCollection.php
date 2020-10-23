<?php

namespace JCIT\jortt\resources;

/**
 * Class BaseCollection
 * @package JCIT\jortt\resources
 */
abstract class BaseCollection extends \ArrayObject
{
    /**
     * @var \stdClass
     */
    public $_links;

    /**
     * @param \stdClass $_pagination
     */
    public function __construct($_links)
    {
        $this->_links = $_links;
        parent::__construct();
    }

    /**
     * @return string|null
     */
    abstract public function getCollectionResourceName();
}

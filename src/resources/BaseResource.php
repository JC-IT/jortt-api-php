<?php

namespace JCIT\jortt\resources;

use JCIT\jortt\JorttApiClient;

/**
 * Class BaseResource
 * @package JCIT\jortt\resources
 */
abstract class BaseResource
{
    /**
     * @var JorttApiClient
     */
    protected $client;

    /**
     * @param $client
     */
    public function __construct(JorttApiClient $client)
    {
        $this->client = $client;
    }
}
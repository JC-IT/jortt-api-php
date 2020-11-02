<?php

namespace JCIT\jortt\endpoints;

use JCIT\jortt\exceptions\ApiException;
use JCIT\jortt\resources\LedgerAccount;
use JCIT\jortt\resources\LedgerAccountCollection;

/**
 * Class LedgerAccountEndpoint
 * @package JCIT\jortt\endpoints
 */
class LedgerAccountEndpoint extends CollectionEndpointAbstract
{
    protected $resourcePath = 'ledger_accounts/invoices';

    /**
     * @param int $count
     * @param \stdClass $_links
     * @return LedgerAccountCollection
     */
    protected function getResourceCollectionObject($count, $_links): LedgerAccountCollection
    {
        return new LedgerAccountCollection($this->client, $count, $_links);
    }

    /**
     * @return LedgerAccount
     */
    protected function getResourceObject(): LedgerAccount
    {
        return new LedgerAccount($this->client);
    }

    /**
     * @param int $page
     * @param array $parameters
     * @return LedgerAccountCollection
     * @throws ApiException
     */
    public function list(int $page = 1, array $parameters = []): LedgerAccountCollection
    {
        return $this->rest_list($page, $parameters);
    }
}
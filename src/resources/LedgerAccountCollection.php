<?php

namespace JCIT\jortt\resources;

/**
 * Class LedgerAccountCollection
 * @package JCIT\jortt\resources
 */
class LedgerAccountCollection extends CursorCollection
{
    /**
     * @return string|null
     */
    public function getCollectionResourceName(): ?string
    {
        return 'ledger_accounts';
    }

    /**
     * @return LedgerAccount
     */
    protected function createResourceObject(): LedgerAccount
    {
        return new LedgerAccount($this->client);
    }
}
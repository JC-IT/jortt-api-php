<?php

namespace JCIT\jortt\resources;

/**
 * Class LedgerAccount
 * @package JCIT\jortt\resources
 *
 * @see https://developer.jortt.nl/#tocSjortt_entities_ledgeraccount
 */
class LedgerAccount extends BaseResource
{
    /**
     * @var string
     */
    public $ledger_account_id;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $parent_ledger_account_id;

    /**
     * @var boolean
     */
    public $selectable;
}

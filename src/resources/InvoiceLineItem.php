<?php

namespace JCIT\jortt\resources;

/**
 * Class InvoiceLineItem
 * @package JCIT\jortt\resources
 */
class InvoiceLineItem extends BaseResource
{
    /**
     * @var \stdClass
     */
    public $amount_per_unit;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $ledger_account_id;

    /**
     * @var double
     */
    public $units;

    /**
     * @var integer
     */
    public $vat;
}
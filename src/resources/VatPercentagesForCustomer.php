<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * Class VatPercentages
 * @package JCIT\jortt\resources
 *
 * @see https://developer.jortt.nl/#tocSjortt_entities_vatpercentagesforcustomer
 */
class VatPercentagesForCustomer extends BaseResource
{
    /**
     * @var string
     */
    public $id;

    /**
     * @var array|object
     */
    public $vat_percentages;
}

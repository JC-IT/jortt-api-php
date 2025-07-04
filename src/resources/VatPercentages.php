<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * Class VatPercentages
 * @package JCIT\jortt\resources
 *
 * @see https://developer.jortt.nl/#tocSjortt_entities_vatpercentages
 */
class VatPercentages extends BaseResource
{
    /**
     * @var string
     */
    public $standard_rate;

    /**
     * @var list<string>
     */
    public $reduced_rate;
}

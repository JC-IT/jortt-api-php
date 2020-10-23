<?php

namespace JCIT\jortt\resources;

/**
 * Class Customer
 * @package JCIT\jortt\resources
 *
 * @see https://developer.jortt.nl/#tocSjortt_entities_customer
 */
class Customer extends BaseResource
{
    /**
     * @var string
     */
    public $additional_information;

    /**
     * @var string
     */
    public $address_city;

    /**
     * @var string
     */
    public $address_country_code;

    /**
     * @var string
     */
    public $address_country_name;

    /**
     * @var string
     */
    public $address_extra_information;

    /**
     * @var string
     */
    public $address_postal_code;

    /**
     * @var string
     */
    public $address_street;

    /**
     * @var string
     */
    public $attn;

    /**
     * @var array
     */
    public $cc_emails;

    /**
     * @var string
     */
    public $citizen_service_number;

    /**
     * @var string
     */
    public $coc_number;

    /**
     * @var string
     */
    public $customer_name;

    /**
     * @var string
     */
    public $date_of_birth;

    /**
     * @var string
     */
    public $email;

    /**
     * @var string
     */
    public $email_salutation;

    /**
     * @var string
     */
    public $first_name;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $initials;

    /**
     * @var string
     */
    public $invoice_language;

    /**
     * @var bool
     */
    public $is_private;

    /**
     * @var string
     */
    public $last_name;

    /**
     * @var string
     */
    public $mollie_customer_id;

    /**
     * @var string
     */
    public $mollie_direct_debit_status;

    /**
     * @var string
     */
    public $mollie_mandate_id;

    /**
     * @var string
     */
    public $payment_method_invoice;

    /**
     * @var int
     */
    public $payment_term;

    /**
     * @var string
     */
    public $phonenumber;

    /**
     * @var string
     */
    public $reference;

    /**
     * @var bool
     */
    public $shift_vat;

    /**
     * @var string
     */
    public $vat_number;

    /**
     * @var string
     */
    public $website;
}

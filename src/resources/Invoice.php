<?php

namespace JCIT\jortt\resources;

use JCIT\jortt\types\invoice\PaymentMethod;
use JCIT\jortt\types\invoice\SendMethod;
use JCIT\jortt\types\invoice\Status;

/**
 * Class Invoice
 * @package JCIT\jortt\resources
 *
 * @see https://developer.jortt.nl/#jortt-api-invoices
 */
class Invoice extends BaseResource
{
    /**
     * @var string(datetime)
     */
    public $created_at;

    /**
     * @var string[]
     */
    public $credit_invoice_ids;

    /**
     * @var string
     */
    public $customer_address_city;

    /**
     * @var string
     */
    public $customer_address_country_code;

    /**
     * @var string
     */
    public $customer_address_country_name;

    /**
     * @var string
     */
    public $customer_address_extra_information;

    /**
     * @var string
     */
    public $customer_address_postal_code;

    /**
     * @var string
     */
    public $customer_address_street;

    /**
     * @var string
     */
    public $customer_attn;

    /**
     * @var string
     */
    public $customer_company_name;

    /**
     * @var string
     */
    public $customer_id;

    /**
     * @var boolean
     */
    public $customer_in_eu;

    /**
     * @var boolean
     */
    public $customer_is_private;

    /**
     * @var string
     */
    public $customer_mail_to;

    /**
     * @var string[]
     */
    public $customer_mail_cc_addresses;

    /**
     * @var string
     */
    public $customer_reference;

    /**
     * @var string
     */
    public $customer_vat_number;

    /**
     * @var boolean
     */
    public $customer_vat_shifted;

    /**
     * @var string
     */
    public $credited_invoice_id;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $introduction;

    /**
     * @var string(date)
     */
    public $invoice_date;

    /**
     * @var string(date)
     */
    public $invoice_date_sent;

    /**
     * @var string(date)
     */
    public $invoice_delivery_period;

    /**
     * @var string(date)
     */
    public $invoice_delivery_period_end;

    /**
     * @var \stdClass
     */
    public $invoice_due_amount;

    /**
     * @var string(date)
     */
    public $invoice_due_date;

    /**
     * @var boolean
     */
    public $invoice_marked_free_of_vat;

    /**
     * @var string
     */
    public $invoice_number;

    /**
     * @see Status
     * @var string
     */
    public $invoice_status;

    /**
     * @var \stdClass
     */
    public $invoice_total;

    /**
     * @var \stdClass
     */
    public $invoice_total_incl_vat;

    /**
     * @var string
     */
    public $language;

    /**
     * @var string(date)
     */
    public $last_reminded_at;

    /**
     * @var array|object[]
     */
    public $line_items;

    /**
     * @var boolean
     */
    public $net_amounts;

    /**
     * @var integer
     */
    public $number_of_reminders_sent;

    /**
     * @see PaymentMethod
     * @var string
     */
    public $payment_method;

    /**
     * @var integer
     */
    public $payment_term;

    /**
     * @var string
     */
    public $reference;

    /**
     * @var string
     */
    public $remarks;

    /**
     * @see SendMethod
     * @var string
     */
    public $send_method;

    /**
     * @var string
     */
    public $tradename_id;

    /**
     * @return array
     */
    public function invoiceLineItems(): InvoiceLineItemCollection
    {
        return ResourceFactory::createBaseResourceCollection(
            $this->client,
            InvoiceLineItem::class,
            $this->line_items
        );
    }
}

<?php

namespace JCIT\jortt\resources;

/**
 * Class InvoiceCollection
 * @package JCIT\jortt\resources
 */
class InvoiceCollection extends CursorCollection
{
    /**
     * @return string|null
     */
    public function getCollectionResourceName(): ?string
    {
        return 'invoices';
    }

    /**
     * @return Invoice
     */
    protected function createResourceObject(): Invoice
    {
        return new Invoice($this->client);
    }
}
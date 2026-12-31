<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the start balance, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class StartBalancesLinks extends BaseResource
{
    public function __construct(
        /**
         * The start balance.
         */
        public Link $self,
        /**
         * `PUT` a `start_date` here to set or move the start date of the bookkeeping.
         */
        public Link $start_date,
        /**
         * `POST` here to open a finished start balance for changes. Null while it is being edited.
         */
        public ?Link $start_editing,
        /**
         * `POST` an asset that depreciates (bedrijfsmiddel) here to add it to the start balance.
         */
        public Link $assets,
        /**
         * `POST` here once every amount is entered. Null while the start balance is not being edited.
         */
        public ?Link $finish,
        /**
         * The balance sheet on `start_balance_date`, to check the result against the source. Null until the start date
         * is set.
         */
        public ?Link $balance,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            self: Link::fromArray($data['self'] ?? null),
            start_date: Link::fromArray($data['start_date'] ?? null),
            start_editing: isset($data['start_editing']) ? Link::fromArray($data['start_editing']) : null,
            assets: Link::fromArray($data['assets'] ?? null),
            finish: isset($data['finish']) ? Link::fromArray($data['finish']) : null,
            balance: isset($data['balance']) ? Link::fromArray($data['balance']) : null,
        );
    }
}

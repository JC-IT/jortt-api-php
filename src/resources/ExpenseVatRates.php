<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The VAT percentages for an expense delivered on one date, following the VAT settings of the
 * organization. Each is a fraction, `0.21` for 21%.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ExpenseVatRates extends BaseResource
{
    public function __construct(
        /**
         * The delivery date the percentages are valid on.
         */
        public string $delivery_date,
        /**
         * The high rate, 21% in the Netherlands. Null when the organization never charges VAT.
         */
        public ?Vat $high,
        /**
         * The low rates, the highest first: `[0.09]` in the Netherlands since 2019, `[0.06]` before. Empty when the
         * organization never charges VAT.
         *
         * @var list<Vat>
         */
        public array $low,
        /**
         * 0% VAT, offered to an organization that never charges VAT or that switched on 0% VAT. Null otherwise.
         */
        public ?Vat $zero,
        /**
         * Exempt from VAT, `{"value": "0.0", "category": "exempt"}`, offered unless the organization always charges
         * VAT. Null otherwise.
         */
        public ?Vat $exempt,
        /**
         * The high rate under the margin scheme for second-hand goods, category `margin_goods_high`, when the
         * organization switched that scheme on. Null otherwise.
         */
        public ?Vat $margin_goods_high,
        /**
         * The high rate under the margin scheme for travel services, category `travel_services_high`, when the
         * organization switched that scheme on. Null otherwise.
         */
        public ?Vat $travel_services_high,
        /**
         * Every percentage above in one list. `vat` on a `vat_line_items` entry of income has to be one of these for
         * its `delivery_period`, else the expense is refused with 422. A cost or an asset carries a VAT amount only:
         * use the percentages to work it out from the total.
         *
         * @var list<Vat>
         */
        public array $percentages,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            delivery_date: $data['delivery_date'] ?? null,
            high: isset($data['high']) ? Vat::fromArray($data['high']) : null,
            low: Vat::fromList($data['low'] ?? null),
            zero: isset($data['zero']) ? Vat::fromArray($data['zero']) : null,
            exempt: isset($data['exempt']) ? Vat::fromArray($data['exempt']) : null,
            margin_goods_high: isset($data['margin_goods_high']) ? Vat::fromArray($data['margin_goods_high']) : null,
            travel_services_high: isset($data['travel_services_high']) ? Vat::fromArray($data['travel_services_high']) : null,
            percentages: Vat::fromList($data['percentages'] ?? null),
        );
    }
}

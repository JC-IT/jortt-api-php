<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * Suggested lines for the document.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class LineItemSuggestionList extends BaseResource
{
    public function __construct(
        /**
         * The suggestions matching the query.
         *
         * @var list<LineItemSuggestion>
         */
        public array $suggestions,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            suggestions: LineItemSuggestion::fromList($data['suggestions'] ?? null),
        );
    }
}

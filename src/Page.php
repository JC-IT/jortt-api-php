<?php

declare(strict_types=1);

namespace JCIT\jortt;

use JCIT\jortt\resources\PageLinks;

/**
 * One page of a collection, Jortt returns at most 100 items per page.
 *
 * @template T of object
 * @implements \IteratorAggregate<int, T>
 */
final readonly class Page implements \Countable, \IteratorAggregate
{
    /**
     * @param list<T> $items
     * @param \Closure(int): self<T> $getPage
     */
    public function __construct(
        public array $items,
        public PageLinks $links,
        private \Closure $getPage,
    ) {
    }

    /**
     * All items of this page and the pages after it, a page is only requested when its items are needed.
     *
     * @return \Generator<int, T>
     */
    public function all(): \Generator
    {
        $page = $this;
        do {
            foreach ($page->items as $item) {
                yield $item;
            }
        } while ($page = $page->next());
    }

    /**
     * The number of items on this page, Jortt does not return the total.
     */
    public function count(): int
    {
        return count($this->items);
    }

    /**
     * @return \ArrayIterator<int, T>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->items);
    }

    /**
     * @return self<T>|null
     */
    public function next(): ?self
    {
        return $this->links->next > 0 ? ($this->getPage)($this->links->next) : null;
    }

    /**
     * @return self<T>|null
     */
    public function previous(): ?self
    {
        return $this->links->previous > 0 ? ($this->getPage)($this->links->previous) : null;
    }
}

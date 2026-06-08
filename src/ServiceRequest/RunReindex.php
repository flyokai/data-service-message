<?php

namespace Flyokai\DataServiceMessage\ServiceRequest;

use Flyokai\AmpChannelDispatcher\Helper\RequestTrait;
use Flyokai\AmpChannelDispatcher\Request;

class RunReindex implements Request
{
    use RequestTrait;

    /**
     * @param array<int, int> $updateIds
     */
    public function __construct(
        public readonly array  $updateIds,
        public readonly ?array $indexerIds = null,
        private ?int           $id = null,
    )
    {
        $this->id();
    }
}

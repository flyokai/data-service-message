<?php

namespace Flyokai\DataServiceMessage\ServiceRequest;

use Wtsergo\AmpChannelDispatcher\Helper\RequestTrait;
use Wtsergo\AmpChannelDispatcher\Request;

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

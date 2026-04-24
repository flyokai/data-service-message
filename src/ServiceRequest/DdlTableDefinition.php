<?php

namespace Flyokai\DataServiceMessage\ServiceRequest;

class DdlTableDefinition implements \Flyokai\AmpChannelDispatcher\Request
{
    use \Flyokai\AmpChannelDispatcher\Helper\RequestTrait;

    public function __construct(
        public readonly array $tableNames,
        private ?int $id=null,
    )
    {
        $this->id();
    }
}

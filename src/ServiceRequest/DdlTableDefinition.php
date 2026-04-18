<?php

namespace Flyokai\DataServiceMessage\ServiceRequest;

class DdlTableDefinition implements \Wtsergo\AmpChannelDispatcher\Request
{
    use \Wtsergo\AmpChannelDispatcher\Helper\RequestTrait;

    public function __construct(
        public readonly array $tableNames,
        private ?int $id=null,
    )
    {
        $this->id();
    }
}

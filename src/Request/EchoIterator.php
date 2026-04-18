<?php

namespace Flyokai\DataServiceMessage\Request;

class EchoIterator implements \Wtsergo\AmpChannelDispatcher\Request
{
    use \Wtsergo\AmpChannelDispatcher\Helper\RequestTrait;

    public function __construct(
        public readonly int $iteratorId,
        private ?int $id=null,
    )
    {
        $this->id();
    }
}

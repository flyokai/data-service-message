<?php

namespace Flyokai\DataServiceMessage\Request;

class EchoIterator implements \Flyokai\AmpChannelDispatcher\Request
{
    use \Flyokai\AmpChannelDispatcher\Helper\RequestTrait;

    public function __construct(
        public readonly int $iteratorId,
        private ?int $id=null,
    )
    {
        $this->id();
    }
}

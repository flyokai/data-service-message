<?php

namespace Flyokai\DataServiceMessage\Response;

class EchoIterator implements \Flyokai\AmpChannelDispatcher\Response
{
    use \Flyokai\AmpChannelDispatcher\Helper\ResponseTrait;

    public function __construct(
        public readonly int $iteratorId,
        public readonly int $requestId,
        private ?int $id=null,
    )
    {
        $this->id();
    }
}

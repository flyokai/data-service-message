<?php

namespace Flyokai\DataServiceMessage\Response;

class Pong implements \Flyokai\AmpChannelDispatcher\Response
{
    use \Flyokai\AmpChannelDispatcher\Helper\ResponseTrait;

    public function __construct(
        public readonly int $requestId,
        private ?int $id=null,
    )
    {
        $this->id();
    }
}

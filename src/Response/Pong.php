<?php

namespace Flyokai\DataServiceMessage\Response;

class Pong implements \Wtsergo\AmpChannelDispatcher\Response
{
    use \Wtsergo\AmpChannelDispatcher\Helper\ResponseTrait;

    public function __construct(
        public readonly int $requestId,
        private ?int $id=null,
    )
    {
        $this->id();
    }
}

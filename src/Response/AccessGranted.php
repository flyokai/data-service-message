<?php

namespace Flyokai\ServiceData\Response;

class AccessGranted implements \Wtsergo\AmpChannelDispatcher\Response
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

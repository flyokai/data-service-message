<?php

namespace Flyokai\DataServiceMessage\Request;

class AccessToken implements \Wtsergo\AmpChannelDispatcher\Request
{
    use \Wtsergo\AmpChannelDispatcher\Helper\RequestTrait;

    public function __construct(
        public readonly string $token,
        private ?int $id=null,
    )
    {
        $this->id();
    }
}

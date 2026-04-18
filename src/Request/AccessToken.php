<?php

namespace Flyokai\DataServiceMessage\Request;

class AccessToken implements \Flyokai\AmpChannelDispatcher\Request
{
    use \Flyokai\AmpChannelDispatcher\Helper\RequestTrait;

    public function __construct(
        public readonly string $token,
        private ?int $id=null,
    )
    {
        $this->id();
    }
}

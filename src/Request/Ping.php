<?php

namespace Flyokai\DataServiceMessage\Request;

class Ping implements \Flyokai\AmpChannelDispatcher\Request
{
    use \Flyokai\AmpChannelDispatcher\Helper\RequestTrait;

    public function __construct(
        private ?int $id=null,
    )
    {
        $this->id();
    }
}

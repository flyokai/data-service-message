<?php

namespace Flyokai\DataServiceMessage\Request;

class Ping implements \Wtsergo\AmpChannelDispatcher\Request
{
    use \Wtsergo\AmpChannelDispatcher\Helper\RequestTrait;

    public function __construct(
        private ?int $id=null,
    )
    {
        $this->id();
    }
}

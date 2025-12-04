<?php

namespace Flyokai\ServiceData\ClientResponse;

use Flyokai\DataMate\Dto\DdlTableJar;

class DdlTableDefinition implements \Wtsergo\AmpChannelDispatcher\Response
{
    use \Wtsergo\AmpChannelDispatcher\Helper\ResponseTrait;

    public function __construct(
        public readonly DdlTableJar $tableJar,
        public readonly int         $requestId,
        private ?int                $id = null,
    )
    {
        $this->id();
    }
}

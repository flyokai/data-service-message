<?php

namespace Flyokai\DataServiceMessage\ClientResponse;

use Flyokai\DataMate\Dto\DdlTableJar;

class DdlTableDefinition implements \Flyokai\AmpChannelDispatcher\Response
{
    use \Flyokai\AmpChannelDispatcher\Helper\ResponseTrait;

    public function __construct(
        public readonly DdlTableJar $tableJar,
        public readonly int         $requestId,
        private ?int                $id = null,
    )
    {
        $this->id();
    }
}

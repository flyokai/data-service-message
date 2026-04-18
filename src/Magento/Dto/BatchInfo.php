<?php

namespace Flyokai\DataServiceMessage\Magento\Dto;

use Flyokai\LaminasDbBulkUpdate\SelectCondition;

class BatchInfo
{
    use \Flyokai\DataMate\Helper\DtoTrait;

    public function __construct(
        public readonly array            $rowIdsToEntityIds,
        public readonly ?SelectCondition $entityIdsCondition = null,
        public readonly ?int             $id = null,
    )
    {
    }
}

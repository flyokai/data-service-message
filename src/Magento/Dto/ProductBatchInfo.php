<?php

namespace Flyokai\DataServiceMessage\Magento\Dto;

use Flyokai\MagentoDto\ResolvedSkus;
use Flyokai\LaminasDbBulkUpdate\SelectCondition;

class ProductBatchInfo
{
    use \Flyokai\DataMate\Helper\DtoTrait;

    public function __construct(
        public readonly ResolvedSkus $resolvedSkus,
        public readonly ?SelectCondition $rowIdsCondition = null,
        public readonly ?SelectCondition $entityIdsCondition = null,
        public readonly ?int $id = null,
    )
    {
    }
}

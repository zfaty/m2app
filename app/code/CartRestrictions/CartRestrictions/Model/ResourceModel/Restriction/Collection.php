<?php
/**
 * Copyright © CartRestrictions. All rights reserved.
 */
declare(strict_types=1);

namespace CartRestrictions\CartRestrictions\Model\ResourceModel\Restriction;

use CartRestrictions\CartRestrictions\Model\Restriction;
use CartRestrictions\CartRestrictions\Model\ResourceModel\Restriction as RestrictionResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'id';

    /**
     * @inheritdoc
     */
    protected function _construct()
    {
        $this->_init(Restriction::class, RestrictionResource::class);
    }
}

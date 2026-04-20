<?php
/**
 * Copyright © CartRestrictions. All rights reserved.
 */
declare(strict_types=1);

namespace CartRestrictions\CartRestrictions\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Restriction extends AbstractDb
{
    /**
     * @inheritdoc
     */
    protected function _construct()
    {
        $this->_init('cart_restrictions_config', 'id');
    }
}

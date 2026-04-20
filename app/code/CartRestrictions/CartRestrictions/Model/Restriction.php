<?php
/**
 * Copyright © CartRestrictions. All rights reserved.
 */
declare(strict_types=1);

namespace CartRestrictions\CartRestrictions\Model;

use CartRestrictions\CartRestrictions\Api\Data\RestrictionInterface;
use Magento\Framework\Model\AbstractModel;

class Restriction extends AbstractModel implements RestrictionInterface
{
    /**
     * @inheritdoc
     */
    protected function _construct()
    {
        $this->_init(\CartRestrictions\CartRestrictions\Model\ResourceModel\Restriction::class);
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getData(self::ID);
    }

    /**
     * @inheritdoc
     */
    public function setId($id)
    {
        return $this->setData(self::ID, $id);
    }

    /**
     * @inheritdoc
     */
    public function getConfigName(): ?string
    {
        return $this->getData(self::CONFIG_NAME);
    }

    /**
     * @inheritdoc
     */
    public function setConfigName(string $configName): RestrictionInterface
    {
        return $this->setData(self::CONFIG_NAME, $configName);
    }

    /**
     * @inheritdoc
     */
    public function getCountryCode(): ?string
    {
        return $this->getData(self::COUNTRY_CODE);
    }

    /**
     * @inheritdoc
     */
    public function setCountryCode(string $countryCode): RestrictionInterface
    {
        return $this->setData(self::COUNTRY_CODE, $countryCode);
    }

    /**
     * @inheritdoc
     */
    public function getQtyLimitPerSku(): ?int
    {
        return $this->getData(self::QTY_LIMIT_PER_SKU) !== null 
            ? (int)$this->getData(self::QTY_LIMIT_PER_SKU) 
            : null;
    }

    /**
     * @inheritdoc
     */
    public function setQtyLimitPerSku(?int $qtyLimit): RestrictionInterface
    {
        return $this->setData(self::QTY_LIMIT_PER_SKU, $qtyLimit);
    }

    /**
     * @inheritdoc
     */
    public function getQtyLimitPerCart(): ?int
    {
        return $this->getData(self::QTY_LIMIT_PER_CART) !== null 
            ? (int)$this->getData(self::QTY_LIMIT_PER_CART) 
            : null;
    }

    /**
     * @inheritdoc
     */
    public function setQtyLimitPerCart(?int $qtyLimit): RestrictionInterface
    {
        return $this->setData(self::QTY_LIMIT_PER_CART, $qtyLimit);
    }

    /**
     * @inheritdoc
     */
    public function getCreatedAt(): ?string
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * @inheritdoc
     */
    public function getUpdatedAt(): ?string
    {
        return $this->getData(self::UPDATED_AT);
    }
}

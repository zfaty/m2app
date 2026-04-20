<?php
/**
 * Copyright © CartRestrictions. All rights reserved.
 */
declare(strict_types=1);

namespace CartRestrictions\CartRestrictions\Api\Data;

interface RestrictionInterface
{
    const ID = 'id';
    const CONFIG_NAME = 'config_name';
    const COUNTRY_CODE = 'country_code';
    const QTY_LIMIT_PER_SKU = 'qty_limit_per_sku';
    const QTY_LIMIT_PER_CART = 'qty_limit_per_cart';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    /**
     * Get ID
     *
     * @return int|null
     */
    public function getId();

    /**
     * Set ID
     *
     * @param int $id
     * @return $this
     */
    public function setId($id);

    /**
     * Get configuration name
     *
     * @return string|null
     */
    public function getConfigName(): ?string;

    /**
     * Set configuration name
     *
     * @param string $configName
     * @return $this
     */
    public function setConfigName(string $configName): RestrictionInterface;

    /**
     * Get country code
     *
     * @return string|null
     */
    public function getCountryCode(): ?string;

    /**
     * Set country code
     *
     * @param string $countryCode
     * @return $this
     */
    public function setCountryCode(string $countryCode): RestrictionInterface;

    /**
     * Get quantity limit per SKU
     *
     * @return int|null
     */
    public function getQtyLimitPerSku(): ?int;

    /**
     * Set quantity limit per SKU
     *
     * @param int|null $qtyLimit
     * @return $this
     */
    public function setQtyLimitPerSku(?int $qtyLimit): RestrictionInterface;

    /**
     * Get quantity limit per cart
     *
     * @return int|null
     */
    public function getQtyLimitPerCart(): ?int;

    /**
     * Set quantity limit per cart
     *
     * @param int|null $qtyLimit
     * @return $this
     */
    public function setQtyLimitPerCart(?int $qtyLimit): RestrictionInterface;

    /**
     * Get created at
     *
     * @return string|null
     */
    public function getCreatedAt(): ?string;

    /**
     * Get updated at
     *
     * @return string|null
     */
    public function getUpdatedAt(): ?string;
}

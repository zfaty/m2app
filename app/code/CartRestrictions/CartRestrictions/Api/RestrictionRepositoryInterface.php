<?php
/**
 * Copyright © CartRestrictions. All rights reserved.
 */
declare(strict_types=1);

namespace CartRestrictions\CartRestrictions\Api;

use CartRestrictions\CartRestrictions\Api\Data\RestrictionInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

interface RestrictionRepositoryInterface
{
    /**
     * Save restriction
     *
     * @param RestrictionInterface $restriction
     * @return RestrictionInterface
     * @throws CouldNotSaveException
     */
    public function save(RestrictionInterface $restriction): RestrictionInterface;

    /**
     * Get restriction by ID
     *
     * @param int $id
     * @return RestrictionInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $id): RestrictionInterface;

    /**
     * Delete restriction
     *
     * @param RestrictionInterface $restriction
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(RestrictionInterface $restriction): bool;

    /**
     * Delete restriction by ID
     *
     * @param int $id
     * @return bool
     * @throws CouldNotDeleteException
     * @throws NoSuchEntityException
     */
    public function deleteById(int $id): bool;

    /**
     * Get restriction by country code
     *
     * @param string $countryCode
     * @return RestrictionInterface|null
     */
    public function getByCountryCode(string $countryCode): ?RestrictionInterface;
}

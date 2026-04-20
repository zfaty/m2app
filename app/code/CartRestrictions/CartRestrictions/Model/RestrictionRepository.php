<?php
/**
 * Copyright © CartRestrictions. All rights reserved.
 */
declare(strict_types=1);

namespace CartRestrictions\CartRestrictions\Model;

use CartRestrictions\CartRestrictions\Api\Data\RestrictionInterface;
use CartRestrictions\CartRestrictions\Api\Data\RestrictionInterfaceFactory;
use CartRestrictions\CartRestrictions\Api\RestrictionRepositoryInterface;
use CartRestrictions\CartRestrictions\Model\ResourceModel\Restriction as RestrictionResource;
use CartRestrictions\CartRestrictions\Model\ResourceModel\Restriction\CollectionFactory;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class RestrictionRepository implements RestrictionRepositoryInterface
{
    /**
     * @var RestrictionResource
     */
    private $resource;

    /**
     * @var RestrictionInterfaceFactory
     */
    private $restrictionFactory;

    /**
     * @var CollectionFactory
     */
    private $collectionFactory;

    /**
     * @param RestrictionResource $resource
     * @param RestrictionInterfaceFactory $restrictionFactory
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        RestrictionResource $resource,
        RestrictionInterfaceFactory $restrictionFactory,
        CollectionFactory $collectionFactory
    ) {
        $this->resource = $resource;
        $this->restrictionFactory = $restrictionFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * @inheritdoc
     */
    public function save(RestrictionInterface $restriction): RestrictionInterface
    {
        try {
            $this->resource->save($restriction);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__('Could not save the restriction: %1', $exception->getMessage()));
        }
        return $restriction;
    }

    /**
     * @inheritdoc
     */
    public function getById(int $id): RestrictionInterface
    {
        $restriction = $this->restrictionFactory->create();
        $this->resource->load($restriction, $id);
        if (!$restriction->getId()) {
            throw new NoSuchEntityException(__('Restriction with id "%1" does not exist.', $id));
        }
        return $restriction;
    }

    /**
     * @inheritdoc
     */
    public function delete(RestrictionInterface $restriction): bool
    {
        try {
            $this->resource->delete($restriction);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__('Could not delete the restriction: %1', $exception->getMessage()));
        }
        return true;
    }

    /**
     * @inheritdoc
     */
    public function deleteById(int $id): bool
    {
        return $this->delete($this->getById($id));
    }

    /**
     * @inheritdoc
     */
    public function getByCountryCode(string $countryCode): ?RestrictionInterface
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('country_code', $countryCode);
        $restriction = $collection->getFirstItem();
        
        return $restriction->getId() ? $restriction : null;
    }
}

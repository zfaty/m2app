<?php
/**
 * Copyright © CartRestrictions. All rights reserved.
 */
declare(strict_types=1);

namespace CartRestrictions\CartRestrictions\Controller\Adminhtml\Restriction;

use CartRestrictions\CartRestrictions\Api\Data\RestrictionInterfaceFactory;
use CartRestrictions\CartRestrictions\Api\RestrictionRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Exception\LocalizedException;

class Save extends Action implements HttpPostActionInterface
{
    const ADMIN_RESOURCE = 'CartRestrictions_CartRestrictions::config';

    /**
     * @var RestrictionRepositoryInterface
     */
    protected $restrictionRepository;

    /**
     * @var RestrictionInterfaceFactory
     */
    protected $restrictionFactory;

    /**
     * @param Context $context
     * @param RestrictionRepositoryInterface $restrictionRepository
     * @param RestrictionInterfaceFactory $restrictionFactory
     */
    public function __construct(
        Context $context,
        RestrictionRepositoryInterface $restrictionRepository,
        RestrictionInterfaceFactory $restrictionFactory
    ) {
        parent::__construct($context);
        $this->restrictionRepository = $restrictionRepository;
        $this->restrictionFactory = $restrictionFactory;
    }

    /**
     * Save action
     *
     * @return \Magento\Framework\Controller\Result\Redirect
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();

        if ($data) {
            $id = !empty($data['id']) ? (int)$data['id'] : null;

            try {
                if ($id) {
                    $model = $this->restrictionRepository->getById($id);
                } else {
                    $model = $this->restrictionFactory->create();
                }

                $model->setConfigName($data['config_name'] ?? '');
                $model->setCountryCode($data['country_code'] ?? '');
                $model->setQtyLimitPerSku(!empty($data['qty_limit_per_sku']) ? (int)$data['qty_limit_per_sku'] : null);
                $model->setQtyLimitPerCart(!empty($data['qty_limit_per_cart']) ? (int)$data['qty_limit_per_cart'] : null);

                $this->restrictionRepository->save($model);
                $this->messageManager->addSuccessMessage(__('The restriction has been saved.'));

                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['id' => $model->getId()]);
                }
                return $resultRedirect->setPath('*/*/');
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the restriction.'));
            }

            if ($id) {
                return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
            }
            return $resultRedirect->setPath('*/*/new');
        }
        
        return $resultRedirect->setPath('*/*/');
    }
}

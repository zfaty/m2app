<?php
/**
 * Copyright © CartRestrictions. All rights reserved.
 */
declare(strict_types=1);

namespace CartRestrictions\CartRestrictions\Controller\Adminhtml\Restriction;

use CartRestrictions\CartRestrictions\Api\RestrictionRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;

class Delete extends Action implements HttpPostActionInterface
{
    const ADMIN_RESOURCE = 'CartRestrictions_CartRestrictions::config';

    /**
     * @var RestrictionRepositoryInterface
     */
    protected $restrictionRepository;

    /**
     * @param Context $context
     * @param RestrictionRepositoryInterface $restrictionRepository
     */
    public function __construct(
        Context $context,
        RestrictionRepositoryInterface $restrictionRepository
    ) {
        parent::__construct($context);
        $this->restrictionRepository = $restrictionRepository;
    }

    /**
     * Delete action
     *
     * @return \Magento\Framework\Controller\Result\Redirect
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $id = (int)$this->getRequest()->getParam('id');

        if ($id) {
            try {
                $this->restrictionRepository->deleteById($id);
                $this->messageManager->addSuccessMessage(__('The restriction has been deleted.'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
            }
        }
        
        $this->messageManager->addErrorMessage(__('We can\'t find a restriction to delete.'));
        return $resultRedirect->setPath('*/*/');
    }
}

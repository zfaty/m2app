<?php
/**
 * Copyright © CartRestrictions. All rights reserved.
 */
declare(strict_types=1);

namespace CartRestrictions\CartRestrictions\Controller\Adminhtml\Restriction;

use CartRestrictions\CartRestrictions\Api\RestrictionRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;

class Edit extends Action implements HttpGetActionInterface
{
    const ADMIN_RESOURCE = 'CartRestrictions_CartRestrictions::config';

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var RestrictionRepositoryInterface
     */
    protected $restrictionRepository;

    /**
     * @var Registry
     */
    protected $coreRegistry;

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param RestrictionRepositoryInterface $restrictionRepository
     * @param Registry $coreRegistry
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        RestrictionRepositoryInterface $restrictionRepository,
        Registry $coreRegistry
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->restrictionRepository = $restrictionRepository;
        $this->coreRegistry = $coreRegistry;
    }

    /**
     * Edit action
     *
     * @return \Magento\Framework\View\Result\Page|\Magento\Framework\Controller\Result\Redirect
     */
    public function execute()
    {
        $id = (int)$this->getRequest()->getParam('id');
        
        if ($id) {
            try {
                $model = $this->restrictionRepository->getById($id);
                $this->coreRegistry->register('cart_restriction', $model);
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('This restriction no longer exists.'));
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
        }

        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('CartRestrictions_CartRestrictions::cart_restrictions');
        $resultPage->getConfig()->getTitle()->prepend(
            $id ? __('Edit Restriction') : __('New Restriction')
        );
        
        return $resultPage;
    }
}

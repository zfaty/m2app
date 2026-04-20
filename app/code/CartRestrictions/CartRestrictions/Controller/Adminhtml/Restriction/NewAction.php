<?php
/**
 * Copyright © CartRestrictions. All rights reserved.
 */
declare(strict_types=1);

namespace CartRestrictions\CartRestrictions\Controller\Adminhtml\Restriction;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\PageFactory;

class NewAction extends Action implements HttpGetActionInterface
{
    const ADMIN_RESOURCE = 'CartRestrictions_CartRestrictions::config';

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * New action
     *
     * @return \Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('CartRestrictions_CartRestrictions::cart_restrictions');
        $resultPage->getConfig()->getTitle()->prepend(__('New Cart Restriction'));
        return $resultPage;
    }
}

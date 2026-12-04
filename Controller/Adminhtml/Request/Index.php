<?php

declare(strict_types=1);

namespace Cloudgento\Rma\Controller\Adminhtml\Request;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Block\Menu;
use Magento\Backend\Model\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'Cloudgento_Rma::withdrawal_view';

    public function __construct(
        Context $context,
        private readonly PageFactory $pageFactory
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $page = $this->pageFactory->create();
        $this->setActiveMenu($page, 'Cloudgento_Rma::withdrawal');
        $page->getConfig()->getTitle()->prepend(__('Return Requests'));
        return $page;
    }

    /**
     * Same as Page::setActiveMenu(), but with the parent menu titles translated: the core method puts the
     * raw menu.xml titles in the browser title ("... / Returns / Cloudgento" in a Dutch admin).
     */
    private function setActiveMenu(Page $page, string $itemId): void
    {
        $menuBlock = $page->getLayout()->getBlock('menu');
        if (!$menuBlock instanceof Menu) {
            $page->setActiveMenu($itemId);
            return;
        }

        $menuBlock->setActive($itemId);
        foreach ($menuBlock->getMenuModel()->getParentItems($itemId) as $item) {
            $page->getConfig()->getTitle()->prepend(__($item->getTitle()));
        }
    }
}

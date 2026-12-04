<?php

declare(strict_types=1);

namespace Cloudgento\Rma\Block;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Store\Model\ScopeInterface;
use Cloudgento\Rma\Model\UrlResolver;
use Cloudgento\Rma\ViewModel\FooterLink;

class CheckoutDisclosure extends Template
{
    /** Placeholder in the disclosure text for the label of the footer link */
    public const FOOTER_LABEL_PLACEHOLDER = '{{footer_label}}';

    public function __construct(
        Context $context,
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly UrlResolver $urlResolver,
        private readonly FooterLink $footerLink,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Disclosure text with {{footer_label}} replaced by the footer link label as the footer renders it.
     */
    public function getDisclosureText(): string
    {
        $text = (string) $this->scopeConfig->getValue(
            'cloudgento_rma/general/checkout_disclosure_text',
            ScopeInterface::SCOPE_STORE
        );

        return str_replace(self::FOOTER_LABEL_PLACEHOLDER, $this->footerLink->getLabel(), $text);
    }

    public function getWithdrawalUrl(): string
    {
        return $this->urlResolver->getBaseUrl();
    }

    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            'cloudgento_rma/general/enabled',
            ScopeInterface::SCOPE_STORE
        );
    }
}

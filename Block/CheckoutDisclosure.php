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
    /**
     * Placeholder in the disclosure text for the label of the footer link. Not {{...}}: Magento compiles
     * system.xml through the Xhtml compiler, whose variable directive replaces {{name}} with an empty value.
     */
    public const FOOTER_LABEL_PLACEHOLDER = '%footer_label%';

    /** Placeholder of 1.0.2, still accepted in saved values */
    private const LEGACY_FOOTER_LABEL_PLACEHOLDER = '{{footer_label}}';

    /** Default text shipped up to 1.0.1, with the link name hard-coded; saved copies render as the new default */
    private const LEGACY_DEFAULT_TEXTS = [
        'U heeft het recht om binnen 14 dagen de overeenkomst te herroepen zonder opgave van redenen. '
            . 'U kunt uw herroepingsrecht uitoefenen via de link "Herroepen" in de footer van onze website.',
    ];

    /** Default text from 1.0.3 on, used for saved copies of the old default */
    private const DEFAULT_TEXT = 'U heeft het recht om binnen 14 dagen de overeenkomst te herroepen zonder opgave van redenen. '
        . 'U kunt uw herroepingsrecht uitoefenen via de link "' . self::FOOTER_LABEL_PLACEHOLDER
        . '" in de footer van onze website.';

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
     * Disclosure text with %footer_label% (or the older {{footer_label}}) replaced by the footer link label
     * as the footer renders it. A saved copy of the pre-1.0.2 default renders as the current default.
     */
    public function getDisclosureText(): string
    {
        $text = (string) $this->scopeConfig->getValue(
            'cloudgento_rma/general/checkout_disclosure_text',
            ScopeInterface::SCOPE_STORE
        );

        if (in_array(trim($text), self::LEGACY_DEFAULT_TEXTS, true)) {
            $text = self::DEFAULT_TEXT;
        }

        return str_replace(
            [self::FOOTER_LABEL_PLACEHOLDER, self::LEGACY_FOOTER_LABEL_PLACEHOLDER],
            $this->footerLink->getLabel(),
            $text
        );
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

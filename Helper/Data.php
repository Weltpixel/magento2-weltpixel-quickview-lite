<?php

namespace WeltPixel\Quickview\Helper;

/**
 * @SuppressWarnings(PHPMD.TooManyFields)
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class Data extends \Magento\Framework\App\Helper\AbstractHelper
{

    /**
     * @var array
     */
    protected $_quickviewOptions;

    /**
     * Data constructor.
     * @param \Magento\Framework\App\Helper\Context $context
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context
    ) {
        parent::__construct($context);
        $this->_quickviewOptions = $this->scopeConfig->getValue('weltpixel_quickview', \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    /**
     * @return bool
     */
    public function isEnabled()
    {
        return trim($this->_quickviewOptions['general']['enable_product_listing'] ?? '');
    }

    /**
     * @return string
     */
    public function getSkuTemplate()
    {
        $removeSku = $this->_quickviewOptions['general']['remove_sku'];
        if (!$removeSku) {
            return 'Magento_Catalog::product/view/attribute.phtml';
        }

        return '';
    }

    /**
     * Strip every '<' from a value emitted inside a style element.
     *
     * A raw '<' would let the value close the style element or open another tag; custom css has
     * no legitimate use of one.
     *
     * @param string $value
     * @return string
     */
    public function sanitizeCssBlock($value)
    {
        return str_replace('<', '', (string)$value);
    }

    /**
     * @return string
     */
    public function getCustomCSS()
    {
        return $this->sanitizeCssBlock(trim($this->_quickviewOptions['general']['custom_css'] ?? ''));
    }

    /**
     * @return int
     */
    public function getCloseSeconds()
    {
        return (int)trim($this->_quickviewOptions['general']['close_quickview'] ?? '');
    }

    /**
     * @return boolean
     */
    public function getScrollAndOpenMiniCart()
    {
        return $this->_quickviewOptions['general']['scroll_to_top'] ?? '';
    }

    /**
     * @return boolean
     */
    public function getShoppingCheckoutButtons()
    {
        return $this->_quickviewOptions['general']['enable_shopping_checkout_product_buttons'] ?? '';
    }

    /**
     * @return string
     */
    public function getZoomType()
    {
        return  (bool)isset($this->_quickviewOptions['general']['zoom_eventtype']) ?
            $this->_quickviewOptions['general']['zoom_eventtype'] : false;
    }

    /**
     * @return false|\Magento\Csp\Helper\CspNonceProvider
     */
    public function getCspNonceProvider()
    {
        if (class_exists(\Magento\Csp\Helper\CspNonceProvider::class)) {
            return  \Magento\Framework\App\ObjectManager::getInstance()->get(\Magento\Csp\Helper\CspNonceProvider::class);
        }

        return false;
    }
}

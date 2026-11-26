<?php
/**
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is provided with Magento in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * See DISCLAIMER.md for disclaimer details.
 */

declare(strict_types=1);

namespace MultiSafepay\ConnectAdminhtml\Test\Controller\Adminhtml\Download;

use MultiSafepay\ConnectAdminhtml\Controller\Adminhtml\Download\MultiSafepayLog;
use MultiSafepay\ConnectCore\Test\Integration\AbstractTestCase;

class MultiSafepayLogTest extends AbstractTestCase
{
    /**
     * Assert that the controller requires the MultiSafepay admin ACL resource,
     * so that admin users without this permission cannot download the log/system
     * report archive, regardless of the generic Magento_Backend::admin resource.
     *
     * @return void
     */
    public function testControllerRequiresMultiSafepayAclResource(): void
    {
        $this->assertSame(
            'MultiSafepay_ConnectAdminhtml::configuration',
            MultiSafepayLog::ADMIN_RESOURCE
        );
    }
}

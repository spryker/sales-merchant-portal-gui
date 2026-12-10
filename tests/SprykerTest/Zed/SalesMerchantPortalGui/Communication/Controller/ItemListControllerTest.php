<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SalesMerchantPortalGui\Communication\Controller;

use Codeception\Stub;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\MerchantOrderTransfer;
use Generated\Shared\Transfer\MerchantTransfer;
use Generated\Shared\Transfer\MerchantUserTransfer;
use Spryker\Shared\GuiTable\Http\GuiTableDataRequestExecutorInterface;
use Spryker\Zed\GuiTable\Communication\GuiTableCommunicationFactory;
use Spryker\Zed\Locale\LocaleDependencyProvider;
use Spryker\Zed\SalesMerchantPortalGui\Communication\Controller\ItemListController;
use Spryker\Zed\SalesMerchantPortalGui\Dependency\Facade\SalesMerchantPortalGuiToMerchantSalesOrderFacadeBridge;
use Spryker\Zed\SalesMerchantPortalGui\Dependency\Facade\SalesMerchantPortalGuiToMerchantUserFacadeBridge;
use Spryker\Zed\SalesMerchantPortalGui\SalesMerchantPortalGuiDependencyProvider;
use SprykerTest\Zed\SalesMerchantPortalGui\SalesMerchantPortalGuiCommunicationTester;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SalesMerchantPortalGui
 * @group Communication
 * @group Controller
 * @group ItemListControllerTest
 * Add your own group annotations below this line
 */
class ItemListControllerTest extends Unit
{
    protected const string PARAM_MERCHANT_ORDER_ID = 'merchant-order-id';

    protected const int ID_MERCHANT_ORDER = 2147483201;

    protected const string MERCHANT_REFERENCE_CURRENT = 'MER-CURRENT';

    protected const string MERCHANT_REFERENCE_OTHER = 'MER-OTHER';

    protected const string LOCALE_NAME = 'en_US';

    protected SalesMerchantPortalGuiCommunicationTester $tester;

    public function testTableDataActionThrowsNotFoundExceptionWhenMerchantOrderBelongsToAnotherMerchant(): void
    {
        // Arrange
        $this->setMerchantOrderOfMerchant(static::MERCHANT_REFERENCE_OTHER);

        // Expect
        $this->expectException(NotFoundHttpException::class);

        // Act
        (new ItemListController())->tableDataAction($this->createTableDataRequest());
    }

    public function testTableDataActionReturnsGuiTableDataResponseWhenMerchantOrderBelongsToCurrentMerchant(): void
    {
        // Arrange
        $this->setMerchantOrderOfMerchant(static::MERCHANT_REFERENCE_CURRENT);
        $expectedResponse = new JsonResponse();
        $this->setGuiTableDataRequestExecutorResponse($expectedResponse);

        // Act
        $response = (new ItemListController())->tableDataAction($this->createTableDataRequest());

        // Assert
        $this->assertSame($expectedResponse, $response);
    }

    protected function setMerchantOrderOfMerchant(string $merchantReference): void
    {
        $this->tester->setDependency(
            SalesMerchantPortalGuiDependencyProvider::FACADE_MERCHANT_SALES_ORDER,
            Stub::make(SalesMerchantPortalGuiToMerchantSalesOrderFacadeBridge::class, [
                'findMerchantOrder' => (new MerchantOrderTransfer())
                    ->setIdMerchantOrder(static::ID_MERCHANT_ORDER)
                    ->setMerchantReference($merchantReference),
            ]),
        );
        $this->tester->setDependency(
            SalesMerchantPortalGuiDependencyProvider::FACADE_MERCHANT_USER,
            Stub::make(SalesMerchantPortalGuiToMerchantUserFacadeBridge::class, [
                'getCurrentMerchantUser' => (new MerchantUserTransfer())
                    ->setMerchant((new MerchantTransfer())->setMerchantReference(static::MERCHANT_REFERENCE_CURRENT)),
            ]),
        );
    }

    protected function setGuiTableDataRequestExecutorResponse(JsonResponse $response): void
    {
        $this->tester->setDependency(
            SalesMerchantPortalGuiDependencyProvider::SERVICE_GUI_TABLE_HTTP_DATA_REQUEST_EXECUTOR,
            Stub::makeEmpty(GuiTableDataRequestExecutorInterface::class, ['execute' => $response]),
        );
        $this->tester->setDependency(
            SalesMerchantPortalGuiDependencyProvider::SERVICE_GUI_TABLE_FACTORY,
            (new GuiTableCommunicationFactory())->createGuiTableFactory(),
        );
        $this->tester->setDependency(LocaleDependencyProvider::LOCALE_CURRENT, static::LOCALE_NAME);
    }

    protected function createTableDataRequest(): Request
    {
        return new Request([static::PARAM_MERCHANT_ORDER_ID => static::ID_MERCHANT_ORDER]);
    }
}

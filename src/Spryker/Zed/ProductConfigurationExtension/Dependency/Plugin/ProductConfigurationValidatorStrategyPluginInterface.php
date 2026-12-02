<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;

/**
 * Use this plugin to validate the default configuration of the configurator the plugin is applicable for.
 */
interface ProductConfigurationValidatorStrategyPluginInterface
{
    /**
     * Specification:
     * - Checks if this plugin is applicable for the product configuration.
     * - Hint: mostly the check should be done by `ProductConfigurationTransfer.configuratorKey`.
     *
     * @api
     */
    public function isApplicable(ProductConfigurationTransfer $productConfigurationTransfer): bool;

    /**
     * Specification:
     * - Validates `ProductConfigurationTransfer.defaultConfiguration` in the format of the configurator.
     * - May use `ProductConfigurationTransfer.fkProduct` and `ProductConfigurationTransfer.sku` for checks that depend on the product.
     * - Returns every violation found, not only the first one.
     * - `ErrorTransfer.message` is a translation key, `ErrorTransfer.parameters` holds its placeholders.
     * - The reserved parameter `%path%` names the location of the violation in the notation of the configurator.
     * - Returns an empty collection when the default configuration is valid.
     * - Does not persist anything.
     *
     * @api
     */
    public function validate(ProductConfigurationTransfer $productConfigurationTransfer): ErrorCollectionTransfer;
}

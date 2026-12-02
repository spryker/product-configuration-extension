<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin;

use Generated\Shared\Transfer\ProductConfigurationTransfer;

/**
 * Use this plugin to generate the default display data of the configurator the plugin is applicable for.
 */
interface ProductConfigurationDefaultDisplayDataStrategyPluginInterface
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
     * - Expects a `ProductConfigurationTransfer.defaultConfiguration` that passed the validation of the configurator.
     * - Returns the default display data generated from the default configuration, in the format of the configurator.
     *
     * @api
     */
    public function getDefaultDisplayData(ProductConfigurationTransfer $productConfigurationTransfer): string;
}

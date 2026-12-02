<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin;

use Generated\Shared\Transfer\ProductConfigurationTransfer;

/**
 * Use this plugin to recognize the default configurations of a configurator, so the configurator key of an uploaded or imported configuration can be determined from its content.
 */
interface ProductConfigurationConfiguratorKeyResolverPluginInterface
{
    /**
     * Specification:
     * - Checks if `ProductConfigurationTransfer.defaultConfiguration` is in the format of the configurator of the plugin.
     * - Returns the configurator key of the configurator when it is, `null` otherwise.
     * - Does not validate the default configuration: a recognized configuration may still be invalid.
     *
     * @api
     */
    public function findConfiguratorKey(ProductConfigurationTransfer $productConfigurationTransfer): ?string;
}

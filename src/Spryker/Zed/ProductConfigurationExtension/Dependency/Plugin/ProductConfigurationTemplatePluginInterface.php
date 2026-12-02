<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin;

/**
 * Use this plugin to provide the file of a starter default configuration of a configurator.
 */
interface ProductConfigurationTemplatePluginInterface
{
    /**
     * Specification:
     * - Returns the configurator key of the configurator the template belongs to.
     *
     * @api
     */
    public function getConfiguratorKey(): string;

    /**
     * Specification:
     * - Returns the absolute path of a readable file with a starter default configuration in the format of the configurator.
     * - The content of the file passes the validation of the same configurator.
     * - Returns the path only. The file is read when the template is downloaded.
     *
     * @api
     */
    public function getTemplateFilePath(): string;
}

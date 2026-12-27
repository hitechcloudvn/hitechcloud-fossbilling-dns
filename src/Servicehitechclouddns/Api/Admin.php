<?php

declare(strict_types=1);

namespace Box\Mod\Servicehitechclouddns\Api;

require_once dirname(__DIR__) . '/vendor/autoload.php';

/** Admin API: admin/servicehitechclouddns/<method>. */
class Admin extends \FOSSBilling\Api\AbstractApi
{
    use \HiTechCloud\FOSSBilling\AdminApiTrait;

    protected const MODULE_ID = 'servicehitechclouddns';
}

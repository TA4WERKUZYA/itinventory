<?php

declare(strict_types=1);

namespace App\Models;

use App\Tenancy\TenantManager;
use Illuminate\Database\Eloquent\Model;

abstract class BaseTenantModel extends Model
{
    public function getConnectionName()
    {
        $manager = app(TenantManager::class);

        if ($manager->isInitialized()) {
            return 'tenant';
        }

        return parent::getConnectionName();
    }
}

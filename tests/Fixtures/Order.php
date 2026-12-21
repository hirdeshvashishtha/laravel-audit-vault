<?php

namespace Tests\Fixtures;

use HirdeshVashishtha\AuditVault\Traits\HasAuditVault;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasAuditVault;

    protected $guarded = [];
}

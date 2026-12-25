<?php

namespace App\Models;

use App\Concerns\SearchesByName;

class Role extends \Spatie\Permission\Models\Role
{
    use SearchesByName;
}

<?php

namespace App\Models;

use App\Concerns\Search\SearchesByName;

class Role extends \Spatie\Permission\Models\Role
{
    use SearchesByName;
}

<?php

namespace App\Models;

use App\Concerns\GlobalSearches;

class Role extends \Spatie\Permission\Models\Role
{
    use GlobalSearches;
}

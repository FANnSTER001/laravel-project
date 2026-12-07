<?php

namespace App\Services;

use App\Models\College\Group;

class GroupService
{
    public function createGroup(array $data): Group
    {
        return Group::create($data);
    }
}
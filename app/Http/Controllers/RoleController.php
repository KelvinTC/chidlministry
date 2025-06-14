<?php

namespace App\Http\Controllers;

use App\Filters\RoleFilter;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(RoleFilter $filter)
    {
        return api()->data('list' , Role::filter($filter)->paginate(\request('size')))->build();
    }
}

<?php


namespace App\Http\Controllers\Admin\v2\Organisation;

use App\Http\Controllers\Controller;
use App\Models\Organisation;

class UserController extends Controller
{

    public function index(Organisation $organisation)
    {
        return $organisation->load(['users' => function ($query) {
            $query->whereHas('roles', function ($query) {
                $query->whereIn('name', ['admin', 'owner']);
            })->with('roles');
        }]);
    }
}

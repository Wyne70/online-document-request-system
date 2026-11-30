<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * List all user accounts.
     */
    public function index(): View
    {
        $users = User::withCount('auditLogs')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }
}

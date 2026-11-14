<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * List users. Admin only.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::withCount('shipments')
            ->orderBy('name')
            ->paginate(15);

        return view('users.index', compact('users'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UsersController extends Controller
{
    private $user;

    public function __construct(User $user){
        $this->user = $user;
    }

    public function index(){
        // include activated users--using withTrashed()

        $all_users = $this->user->withTrashed()->latest()->paginate(5);
        return view('admin.users.index')
            ->with('all_users', $all_users);
    }

    public function deactivate($id){
        $this->user->destroy($id);
        return redirect()->back();
    }

    /**
     * This method is responsible for activate
     * The soft deleted users
     */
    public function activate($user_id){
        $this->user->onlyTrashed()->findOrFail($user_id)->restore();
        return redirect()->back();
    }
}

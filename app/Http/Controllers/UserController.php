<?php
namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function showUserData()
    {
        $users = User::all();

        return view('accueil', compact('users'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;

class PagesController extends Controller
{
    public function aboutUs()
    {
        return view('about-us');
    }

    public function hello()
    {
        return view('hello');
    }

    public function bonjourNom($nom)
    {
        return view('hello', compact('nom'));
    }

    public function bonjourGender($gender, $nom)
    {
        if ($gender == 'h') {
            $nom = 'Mr '.$nom;
        } elseif ($gender == 'f') {
            $nom = 'Miss '.$nom;
        } else {
            $nom = $nom;
        }

        return view('hello', compact('nom'));
    }

    public function usersList()
    {
        $users = User::all();

        return view('users'
        ,compact('users'));
    }
}

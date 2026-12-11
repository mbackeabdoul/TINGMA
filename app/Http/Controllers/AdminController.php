<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function accueil()
    {
        return Inertia::render('admin/Accueil', [
            'solde' => Auth::user()->compte->solde,
        ]);
    }
}
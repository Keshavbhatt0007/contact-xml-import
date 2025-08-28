<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{


    public function index()
    {
        $totalContacts = Contact::count();
        $totalUsers = User::count();
        $recentContacts = Contact::with('uploader')->orderBy('created_at', 'desc')->take(5)->get();        
        return view('dashboard', compact('totalContacts', 'totalUsers', 'recentContacts'));
    }
}
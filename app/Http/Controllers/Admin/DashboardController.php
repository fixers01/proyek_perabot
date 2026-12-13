<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Perabot;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\CompanyProfile;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'jumlahPerabot' => Perabot::count(),
            'jumlahArtikel' => Article::count(),
            'jumlahGaleri' => Gallery::count(),
            'jumlahProfil' => CompanyProfile::count(),
        ]);
    }
}

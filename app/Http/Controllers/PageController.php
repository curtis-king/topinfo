<?php

namespace App\Http\Controllers;

use App\Models\services as ServicesModel;
use App\Models\actuality as ActualityModel;
use App\Models\partenaires as PartenairesModel;
use App\Models\Galerie;

class PageController extends Controller
{
    public function index()
    {
        $services = ServicesModel::all();
        $actualities = ActualityModel::latest()->take(3)->get();
        $partenaires = PartenairesModel::all();
        $galeries = Galerie::latest()->take(10)->get();

        return view('welcome', compact(
            'services',
            'actualities',
            'partenaires',
            'galeries'
        ));
    }
}

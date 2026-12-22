<?php

namespace App\Http\Controllers;

use App\Models\services as ServicesModel;
use App\Models\actuality as ActualityModel;
use App\Models\Partenaires as PartenairesModel;
use App\Models\Galerie;
use App\Models\Video;
use App\Models\ClientSfec;

class PageController extends Controller
{
    public function index()
    {
        // Projets et produits ne sont plus affichés sur l'accueil (refonte) :
        // leur gestion reste disponible dans le back-office.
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

    public function sfec()
    {
        $videos = Video::published()->get();
        $clients = ClientSfec::published()->get();

        return view('sfec', compact('videos', 'clients'));
    }
}

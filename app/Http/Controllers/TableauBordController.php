<?php

namespace App\Http\Controllers;
use App\Models\Client;
use App\Models\Facture;
use App\Models\Projet;
use App\Models\Tache;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TableauBordController extends Controller
{
     public function index()
    {
        return view('tableau-bord', [
            'nombreClients' => Client::count(),
            'nombreProjets' => Projet::count(),
            'projetsEnCours' => Projet::where('statut', 'en_cours')->count(),
            'tachesTerminees' => Tache::where('terminee', true)->count(),
            'projetsRecents' => Projet::with('client')->latest()->take(5)->get(),
        ]);
        $debutMois = Carbon::now()->startOfMonth();
        $finMois = Carbon::now()->endOfMonth();

        $totalFacture = Facture::whereBetween('date_facture', [$debutMois, $finMois])
            ->sum('montant');

        $totalEncaisse = Facture::where('statut', 'payee')
            ->whereBetween('date_facture', [$debutMois, $finMois])
            ->sum('montant');

        $facturesEnRetard = Facture::where('statut', 'en_retard')->count();

        $revenusSixMois = Facture::select(
                DB::raw('MONTH(date_facture) as mois'),
                DB::raw('SUM(montant) as total')
            )
            ->where('statut', 'payee')
            ->where('date_facture', '>=', Carbon::now()->subMonths(6))
            ->groupBy(DB::raw('MONTH(date_facture)'))
            ->orderBy(DB::raw('MONTH(date_facture)'))
            ->get();

        $tachesEnCours = Tache::with('projet')
            ->whereIn('statut', ['a_faire', 'en_cours', 'bloque'])
            ->latest()
            ->take(5)
            ->get();

        $deadlines = Tache::with('projet')
            ->whereBetween('date_limite', [Carbon::today(), Carbon::today()->addDays(7)])
            ->orderBy('date_limite')
            ->get();

        return view('tableau-bord', [
            'nombreClients' => Client::count(),
            'nombreProjets' => Projet::count(),
            'totalFacture' => $totalFacture,
            'totalEncaisse' => $totalEncaisse,
            'facturesEnRetard' => $facturesEnRetard,
            'revenusSixMois' => $revenusSixMois,
            'tachesEnCours' => $tachesEnCours,
            'deadlines' => $deadlines,
        ]);
    }
    }


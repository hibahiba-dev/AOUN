<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Campaign;
use App\Models\Association;

class CampaignController extends Controller
{
    // Vérifier que l'utilisateur est une association approuvée
    private function checkApprovedAssociation()
    {
        $association = Association::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->first();

        if (Auth::user()->role !== 'association' || !$association) {
            abort(403, 'Votre association doit être approuvée pour gérer les campagnes.');
        }

        return $association;
    }

    // Afficher les campagnes de l'association
    public function index()
    {
        $association = $this->checkApprovedAssociation();

        $campaigns = Campaign::where('association_id', $association->id)
            ->with('result')
            ->latest()
            ->get();

        return view('association.campaigns.index', compact('campaigns'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        $this->checkApprovedAssociation();

        return view('association.campaigns.create');
    }

    // Enregistrer une nouvelle campagne
    public function store(Request $request)
    {
        $association = $this->checkApprovedAssociation();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'target_amount' => 'required|numeric|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('campaigns', 'public');
        }

        $validated['association_id'] = $association->id;
        $validated['status'] = 'active';

        Campaign::create($validated);

        return redirect()->route('association.campaigns.index')
            ->with('success', 'Campagne créée avec succès.');
    }

    // Afficher les campagnes actives et terminées pour les visiteurs
    public function publicIndex()
    {
        $campaigns = Campaign::with([
            'association',
            'result.images'
        ])
        ->withSum([
            'donations as collected_amount' => function ($query) {
                $query->where('status', 'approved');
            }
        ], 'amount')
        ->whereIn('status', ['active', 'completed'])
        ->latest()
        ->get();

        return view('campaigns.index', compact('campaigns'));
    }
}


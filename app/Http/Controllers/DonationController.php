<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Campaign;
use App\Models\Donation;

class DonationController extends Controller
{
    // Afficher le formulaire de don
    public function create(Campaign $campaign)
    {
        if ($campaign->status !== 'active') {
            abort(404);
        }

        if (Auth::user()->role !== 'donor') {
            abort(403);
        }

        return view('donations.create', compact('campaign'));
    }

    // Enregistrer un don
    public function store(Request $request, Campaign $campaign)
    {
        if ($campaign->status !== 'active') {
            abort(404);
        }

        if (Auth::user()->role !== 'donor') {
            abort(403);
        }

        $validated = $request->validate([
            'donor_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'amount' => 'required|numeric|min:1',
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'contact_consent' => 'required|accepted',
        ]);

        $validated['payment_proof'] = $request->file('payment_proof')
            ->store('donations', 'public');

        $validated['user_id'] = Auth::id();
        $validated['campaign_id'] = $campaign->id;
        $validated['status'] = 'pending';

        Donation::create($validated);

        return redirect('/')
            ->with('success',
                'Votre demande de don a été envoyée avec succès. Elle sera vérifiée par l’association.');
    }

    // Vérifier que l'association est approuvée
    private function checkApprovedAssociation()
    {
        $association = Auth::user()->association;

        if (
            Auth::user()->role !== 'association' ||
            !$association ||
            $association->status !== 'approved'
        ) {
            abort(403, 'Accès réservé aux associations approuvées.');
        }

        return $association;
    }

    // Afficher les dons reçus par l'association
    public function associationIndex()
    {
        $association = $this->checkApprovedAssociation();

        $donations = Donation::whereHas('campaign', function ($query) use ($association) {
            $query->where('association_id', $association->id);
        })
        ->with('campaign')
        ->latest()
        ->get();

        return view('association.donations.index', compact('donations'));
    }

    // Accepter un don
    public function approve($id)
    {
        $association = $this->checkApprovedAssociation();

        $donation = Donation::whereHas('campaign', function ($query) use ($association) {
            $query->where('association_id', $association->id);
        })->findOrFail($id);

        if ($donation->status === 'pending') {
            $donation->update(['status' => 'approved']);
        }

        return redirect()->route('association.donations.index')
            ->with('success', 'Le don a été accepté avec succès.');
    }

    // Refuser un don
    public function reject($id)
    {
        $association = $this->checkApprovedAssociation();

        $donation = Donation::whereHas('campaign', function ($query) use ($association) {
            $query->where('association_id', $association->id);
        })->findOrFail($id);

        if ($donation->status === 'pending') {
            $donation->update(['status' => 'rejected']);
        }

        return redirect()->route('association.donations.index')
            ->with('success', 'Le don a été refusé.');
    }
}

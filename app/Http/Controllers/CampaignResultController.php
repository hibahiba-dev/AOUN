<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Campaign;
use App\Models\CampaignResult;

class CampaignResultController extends Controller
{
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

    public function create(Campaign $campaign)
    {
        $association = $this->checkApprovedAssociation();

        if ($campaign->association_id != $association->id) {
            abort(403);
        }

        $result = $campaign->result()
            ->with('images')
            ->first();

        return view(
            'association.campaigns.results.create',
            compact('campaign', 'result')
        );
    }

    public function store(Request $request, Campaign $campaign)
    {
        $association = $this->checkApprovedAssociation();

        if ($campaign->association_id != $association->id) {
            abort(403);
        }

        $validated = $request->validate([
            'result_description' => 'required|string|min:10',
            'evidence_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $collectedAmount = $campaign->donations()
            ->where('status', 'approved')
            ->sum('amount');

        $result = CampaignResult::updateOrCreate(
            ['campaign_id' => $campaign->id],
            [
                'result_description' => $validated['result_description'],
                'collected_amount' => $collectedAmount,
                'published_at' => now(),
            ]
        );

        if ($request->hasFile('evidence_file')) {
            $path = $request->file('evidence_file')
                ->store('campaign-results', 'public');

            $result->update([
                'evidence_file' => $path
            ]);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {

                $path = $image->store(
                    'campaign-results/images',
                    'public'
                );

                $result->images()->create([
                    'image_path' => $path,
                ]);
            }
        }

        $campaign->update([
            'status' => 'completed'
        ]);

        return redirect()
            ->route('association.campaigns.index')
            ->with('success', 'Les résultats et les photos ont été enregistrés avec succès.');
    }
}

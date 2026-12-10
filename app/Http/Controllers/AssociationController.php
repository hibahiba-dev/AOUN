<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Association;
use App\Models\Category;

class AssociationController extends Controller
{
    // Afficher le formulaire de création du profil
    public function create()
    {
        if (Auth::user()->role !== 'association') {
            abort(403);
        }

        if (Auth::user()->association) {
            return redirect()->route('association.pending');
        }

        $categories = Category::where('is_active', true)->get();

        return view('association.create', compact('categories'));
    }

    // Enregistrer les informations de l'association
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'association') {
            abort(403);
        }

        if (Auth::user()->association) {
            return redirect()->route('association.pending');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'required|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('associations', 'public');
        }

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        Association::create($validated);

        return redirect()->route('association.pending');
    }
        // Afficher le message d'attente
    public function pending()
    {
        if (Auth::user()->role !== 'association') {
            abort(403);
        }

        return view('association.pending');
    }
}


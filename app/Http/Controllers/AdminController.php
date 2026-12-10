<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Association;

class AdminController extends Controller
{
    // Vérifier que l'utilisateur est administrateur
    private function checkAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }
    }

    // Afficher le tableau de bord
    public function dashboard()
    {
        $this->checkAdmin();

        $totalAssociations = Association::count();

        $pendingAssociations = Association::where('status', 'pending')->count();

        $approvedAssociations = Association::where('status', 'approved')->count();

        $rejectedAssociations = Association::where('status', 'rejected')->count();

        $associations = Association::with('category')
            ->latest()
            ->get();

        return view('admin.dashboard', compact(
            'totalAssociations',
            'pendingAssociations',
            'approvedAssociations',
            'rejectedAssociations',
            'associations'
        ));
    }
    // Accepter une association
public function approve($id)
{
    $this->checkAdmin();

    $association = Association::findOrFail($id);

    $association->update([
        'status' => 'approved',
    ]);

    return redirect()->route('admin.dashboard')
        ->with('success', 'Association approuvée avec succès.');
}

// Refuser une association
public function reject($id)
{
    $this->checkAdmin();

    $association = Association::findOrFail($id);

    $association->update([
        'status' => 'rejected',
    ]);

    return redirect()->route('admin.dashboard')
        ->with('success', 'Association rejetée avec succès.');
}
}

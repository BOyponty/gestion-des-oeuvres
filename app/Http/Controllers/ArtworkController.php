<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artwork;
use Illuminate\Support\Facades\Storage;

class ArtworkController extends Controller
{
    /**
     * Afficher la liste des œuvres (Page Galerie)
     */
    public function index(Request $request)
    {
        $query = Artwork::query();

        // Filtre par recherche (Titre ou Artiste)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('artist_name', 'like', "%{$search}%");
            });
        }

        // Filtre par statut (Onglets Tous/Disponible/Vendue)
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $artworks = $query->latest()->get();
        $totalArtworks = Artwork::count();

        return view('galerie', compact('artworks', 'totalArtworks'));
    }

    /**
     * Enregistrer une nouvelle œuvre
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist_name' => 'required|string|max:255',
            'year' => 'nullable|string|max:255',
            'technique' => 'nullable|string|max:255',
            'dimensions' => 'nullable|string|max:255',
            'series' => 'nullable|string|max:255',
            'status' => 'required|in:disponible,vendue',
            'price' => 'nullable|numeric',
            'acquisition_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('artworks', 'public');
        }

        Artwork::create([
            'title' => $validated['title'],
            'artist_name' => $validated['artist_name'],
            'year' => $validated['year'] ?? null,
            'technique' => $validated['technique'] ?? null,
            'dimensions' => $validated['dimensions'] ?? null,
            'series' => $validated['series'] ?? null,
            'status' => $validated['status'],
            'price' => $validated['price'] ?? null,
            'acquisition_date' => $validated['acquisition_date'] ?? null,
            'image_path' => $imagePath,
        ]);

        return redirect()->route('galerie')->with('success', 'Œuvre ajoutée avec succès !');
    }

    /**
     * Mettre à jour une œuvre existante
     */
    public function update(Request $request, Artwork $artwork)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist_name' => 'required|string|max:255',
            'year' => 'nullable|string|max:255',
            'technique' => 'nullable|string|max:255',
            'dimensions' => 'nullable|string|max:255',
            'series' => 'nullable|string|max:255',
            'status' => 'required|in:disponible,vendue',
            'price' => 'nullable|numeric',
            'acquisition_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($artwork->image_path && Storage::disk('public')->exists($artwork->image_path)) {
                Storage::disk('public')->delete($artwork->image_path);
            }
            // Enregistrer la nouvelle
            $validated['image_path'] = $request->file('image')->store('artworks', 'public');
        }

        $artwork->update($validated);

        return redirect()->route('galerie')->with('success', 'Œuvre modifiée avec succès !');
    }

    /**
     * Supprimer une œuvre
     */
    public function destroy(Artwork $artwork)
    {
        if ($artwork->image_path && Storage::disk('public')->exists($artwork->image_path)) {
            Storage::disk('public')->delete($artwork->image_path);
        }

        $artwork->delete();

        return redirect()->route('galerie')->with('success', 'Œuvre supprimée avec succès !');
    }
}

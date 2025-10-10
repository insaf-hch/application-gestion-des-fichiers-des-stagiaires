<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Afficher la liste des documents avec recherche et pagination.
     */
    public function index(Request $request)
    {
        // S'assurer que l'utilisateur est connecté
        $userId = Auth::id();

        // Afficher uniquement les documents appartenant à l'utilisateur connecté
        $documents = Document::where('user_id', $userId);

        // Ajout du filtre de recherche
        if ($request->filled('search')) {
            $documents->where(function($query) use ($request) {
                $query->where('title', 'like', '%'.$request->input('search').'%')
                      ->orWhere('poste', 'like', '%'.$request->input('search').'%');
            });
        }

        // Pagination
        $documents = $documents->orderBy('created_at', 'desc')->paginate(10);

        return view('documents.index', [
            'documents' => $documents
        ]);
    }

    /**
     * Afficher le formulaire d'ajout de document.
     */
    public function create()
    {
        return view('documents.create');
    }
    

    /**
     * Enregistrer un nouveau document.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'poste' => 'required|string|max:255',
        'file' => 'required|file|mimes:pdf|max:10240', // max 10MB
    ], [
        'title.required' => 'Le titre est obligatoire.',
        'poste.required' => 'Le poste est obligatoire.',
        'file.required'  => 'Le fichier PDF est obligatoire.',
        'file.mimes'     => 'Le fichier doit être au format PDF.',
        'file.max'       => 'Le fichier ne doit pas dépasser 10 Mo.',
    ]);

    // Si l'utilisateur a choisi "Autre", on remplace la valeur du poste
    if ($request->poste === 'Autre' && $request->nouveauPoste) {
        $validated['poste'] = $request->nouveauPoste;
    }

    try {
        // Stockage du fichier
        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $fileName = time().'_'.preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $originalName);
        $fileSize = $file->getSize();
        $path = $file->storeAs('documents', $fileName, 'public');

        // Création du document
        Document::create([
            'title'     => $validated['title'],
            'poste'     => $validated['poste'],
            'file_name' => $fileName,
            'file_path' => $path,
            'file_size' => round($fileSize / 1024, 2), // en Ko
            'user_id'   => Auth::id(),
        ]);

        return redirect()->route('documents.index')->with('success', 'Document ajouté avec succès.');

    } catch (\Exception $e) {
        return redirect()->back()->withInput()->withErrors(['error' => 'Erreur lors de l\'ajout du document : '.$e->getMessage()]);
    }
}


    /**
     * Modifier uniquement le titre et le poste d'un document.
     */
    public function update(Request $request, $id)
    {
        $doc = Document::where('id', $id)
                       ->where('user_id', Auth::id())
                       ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'poste' => 'required|string|max:255',
        ]);

        $doc->update([
            'title' => $request->title,
            'poste' => $request->poste
        ]);

        return redirect()->route('documents.index')
                         ->with('success', 'Document mis à jour.');
    }

    /**
     * Supprimer un document et son fichier PDF.
     */
    public function destroy($id)
    {
        $doc = Document::where('id', $id)
                       ->where('user_id', Auth::id())
                       ->firstOrFail();

        // Supprimer le fichier physique
        Storage::disk('public')->delete($doc->file_path);

        // Supprimer en base de données
        $doc->delete();

        return redirect()->route('documents.index')
                         ->with('success', 'Document supprimé avec succès.');
    }

    
    
}

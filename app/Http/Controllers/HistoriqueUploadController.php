
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HistoriqueUpload;
use Illuminate\Support\Facades\Storage;

class HistoriqueUploadController extends Controller
{
    // Affiche la liste des fichiers téléchargés
    public function index()
    {
        $historiques_uploads = HistoriqueUpload::all(); // Récupère tous les historiques de téléchargement
        return view('historiques_uploads/historique_uploadindex', compact('historiques_uploads'));
        
    }

    // Affiche le formulaire pour télécharger un fichier
    public function create()
    {
        return view('historiques_uploads/historique_uploadcreate');
    }

    // Enregistre l'historique d'un téléchargement et le fichier
    public function store(Request $request)
    {
        // Validation du fichier
        $request->validate([
            'fichier' => 'required|mimes:csv,xlsx,pdf|max:2048', // Exemple : accepte CSV, XLSX, PDF jusqu'à 2MB
        ]);

        // Récupère le fichier téléchargé
        $file = $request->file('fichier');
        $filePath = $file->store('uploads'); // Enregistre le fichier dans le répertoire 'uploads'

        // Crée une nouvelle entrée dans l'historique
        $historique_upload = new HistoriqueUpload();
        $historique_upload->nom_fichier = $file->getClientOriginalName(); // Le nom original du fichier
        $historique_upload->chemin_fichier = $filePath; // Chemin où le fichier est stocké
        $historique_upload->date_upload = now(); // Date actuelle du téléchargement
        $historique_upload->save(); // Sauvegarde l'historique

        // Retour avec un message de succès
        return back()->with('message', 'Fichier téléchargé avec succès!');
    }

    // Affiche un fichier spécifique (si nécessaire)
    public function show($id)
    {
        $historique_upload = HistoriqueUpload::find($id);
        
        if ($historique_upload) {
            // Retourne le fichier stocké à l'utilisateur
            return Storage::download($historique_upload->chemin_fichier);
        }

        return back()->withErrors(['message' => 'Fichier introuvable']);
    }

    // Supprime un fichier de l'historique et du stockage
    public function destroy($id)
    {
        $historique_upload = HistoriqueUpload::find($id);

        if ($historique_upload) {
            // Supprime le fichier du stockage
            Storage::delete($historique_upload->chemin_fichier);

            // Supprime l'entrée de l'historique
            $historique_upload->delete();

            return back()->with('message', 'Fichier et historique supprimés avec succès');
        }

        return back()->withErrors(['message' => 'Fichier introuvable']);
    }
}
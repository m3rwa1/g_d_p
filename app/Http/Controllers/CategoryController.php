<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
       $category = new Category();
       $category->name = $request->name;
       $category->save();

        return redirect()->route('categories.index')->with('success', 'Catégorie créée !');
    }
    // Pour afficher la page de création
public function create()
{
    return view('categories.create');
}

// Pour afficher la page de modification
public function update(Request $request, $id)
{
    // 1. Validation du nouveau nom
    $request->validate([
        'name' => 'required|string|max:255',
         // Adaptez 'nom' au nom de votre colonne en BDD
    ]);

    // 2. Récupération de la catégorie
    $category = Category::findOrFail($id);

    // 3. Mise à jour et sauvegarde
    $category->update([
        'name' => $request->name,
    ]);

    // 4. Redirection vers la liste avec un message de succès
    return redirect()->route('categories.index')->with('success', 'Catégorie mise à jour avec succès !');
}
public function edit($id)
{
    // On récupère la catégorie par son ID
    $category = Category::find($id);

    // Si la catégorie n'existe pas, on redirige avec une erreur
    if (!$category) {
        return redirect()->route('categories.index')->with('error', 'Catégorie introuvable');
    }

    // IMPORTANT : On passe la variable 'category' à la vue
    return view('categories.edit', compact('category'));
}
}

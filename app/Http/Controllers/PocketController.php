<?php

namespace App\Http\Controllers;

use App\Models\Pocket;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Budget;
class PocketController extends Controller
{
    public function index() {
    $pockets = Pocket::where('user_id', auth()->id())->get(); // Récupère les poches de l'utilisateur
    $categories = Category::all();
    $transactions = Transaction::with(['pocket', 'category'])
            ->whereHas('pocket', function($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->take(10)
            ->get();
    $budgets = Budget::with('category')->where('user_id', auth()->id())->get();
    foreach ($budgets as $budget) {
        $budget->current_spent = Transaction::where('category_id', $budget->category_id)
            ->where('type', 'expense')
            ->whereMonth('created_at', now()->month)
            ->sum('amount');
    }

    return view('dashboard', compact('pockets', 'categories', 'transactions', 'budgets'));
}
public function store(Request $request)
{
    // 1. Valider les données
    $request->validate([
        'name' => 'required|string|max:255',
        'amount' => 'required|numeric',
    ]);

    // 2. Créer la poche dans la base de données
    Pocket::create([
        'name' => $request->name,
        'amount' => $request->amount,
        'user_id' => auth()->id(), // On lie la poche à l'utilisateur connecté
    ]);

    // 3. Rediriger vers le dashboard avec un message de succès
    return redirect()->route('dashboard')->with('success', 'Portefeuille ajouté !');
}
public function destroy(Pocket $pocket)
{
    // Vérifier que le portefeuille appartient bien à l'utilisateur
    if ($pocket->user_id === auth()->id()) {
        $pocket->delete();
    }
    return redirect()->back()->with('success', 'Portefeuille supprimé !');
}
}

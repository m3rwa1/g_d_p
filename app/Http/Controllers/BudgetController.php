<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        // On récupère les budgets avec leur catégorie
        $budgets = Budget::with('category')->latest()->get();

        foreach ($budgets as $budget) {
            // Calculer la somme des transactions de type 'depense' 
            // pour cette catégorie précise entre les dates du budget
            $budget->spent = Transaction::where('category_id', $budget->category_id)
                ->where('type', 'depense')
                ->whereBetween('created_at', [$budget->start_date, $budget->end_date])
                ->sum('amount');
        }

        return view('budgets.index', compact('budgets', 'categories'));
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'amount' => 'required|numeric',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);

    // SOLUTION : On crée le budget en passant l'ID de l'utilisateur connecté
    Budget::create([
        'name' => $validated['name'],
        'category_id' => $validated['category_id'],
        'amount' => $validated['amount'],
        'start_date' => $validated['start_date'],
        'end_date' => $validated['end_date'],
        'user_id' => auth()->id(), // <-- C'est cette ligne qui manque !
    ]);

    return redirect()->back()->with('success', 'Budget ajouté avec succès !');
}
}
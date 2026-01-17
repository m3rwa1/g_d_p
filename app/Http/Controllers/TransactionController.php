<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Pocket;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        // On récupère les transactions les plus récentes
        $transactions = Transaction::latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function store(Request $request): RedirectResponse
    {
        // 1. Validation des données du formulaire
        $request->validate([
            'description' => 'required|string|max:255',
            'amount'      => 'required|numeric',
            'pocket_id' => 'required|exists:pockets,id',
            'type'        => 'required',
        ]);

        // 2. Création de la transaction en base de données
$transaction = Transaction::create([
    'description' => $request->input('description'),
    'amount'      => $request->input('amount'),
    'type'        => 'depense',
    'category_id' => $request->input('category_id', 1), // Utilise l'ID du formulaire ou 1 par défaut
    'pocket_id'   => $request->input('pocket_id', 1),   // Utilise l'ID du formulaire ou 1 par défaut
]);

        // 3. Mise à jour du solde du portefeuille (Pocket)
        $pocket = Pocket::find($request->pocket_id); // On récupère le pocket ID 1 utilisé plus haut
        
        if ($transaction->type === 'depense') {
            $pocket->decrement('amount', $transaction->amount);
        } else {
            $pocket->increment('amount', $transaction->amount);
        }

        return redirect()->route('transactions.index')->with('success', 'Transaction et solde mis à jour !');
    }
}
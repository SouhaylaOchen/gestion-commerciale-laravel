<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Helpers\Audit;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $clients = $query->withCount('orders')->latest()->paginate(10)->withQueryString();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|unique:clients,email',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city'    => 'nullable|string|max:100',
            'status'  => 'required|in:active,inactive',
        ]);

        $client = Client::create($request->only([
            'name', 'email', 'phone', 'address', 'city', 'status'
        ]));

        Audit::log('CREATE', 'Client', $client->id, 'Client ajouté: ' . $client->name);

        return redirect()->route('clients.index')
            ->with('success', 'Client ajouté avec succès.');
    }

    public function show(Client $client)
    {
        $client->load('orders');
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|unique:clients,email,' . $client->id,
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city'    => 'nullable|string|max:100',
            'status'  => 'required|in:active,inactive',
        ]);

        $client->update($request->only([
            'name', 'email', 'phone', 'address', 'city', 'status'
        ]));

        Audit::log('UPDATE', 'Client', $client->id, 'Client modifié: ' . $client->name);

        return redirect()->route('clients.index')
            ->with('success', 'Client modifié avec succès.');
    }

    public function destroy(Client $client)
    {
        if ($client->orders()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer un client avec des commandes.');
        }

        Audit::log('DELETE', 'Client', $client->id, 'Client supprimé: ' . $client->name);

        $client->delete();
        return back()->with('success', 'Client supprimé.');
    }
}
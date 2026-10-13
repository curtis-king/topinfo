<?php

namespace App\Http\Controllers;

use App\Models\ClientSfec;
use App\Support\ImageStorage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientSfecController extends Controller
{
    public function index()
    {
        $clients = ClientSfec::orderBy('position')->orderBy('name')->get();

        return view('clients-sfec.index', compact('clients'));
    }

    public function create()
    {
        return view('clients-sfec.create', ['client' => new ClientSfec(['is_published' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('logo')) {
            $data['logo'] = ImageStorage::store($request->file('logo'), 'clients-sfec');
        }

        ClientSfec::create($data);

        return redirect()->route('clients-sfec.index')->with('success', 'Client ajouté avec succès');
    }

    public function edit(string $id)
    {
        $client = ClientSfec::findOrFail($id);

        return view('clients-sfec.edit', compact('client'));
    }

    public function update(Request $request, string $id)
    {
        $client = ClientSfec::findOrFail($id);
        $data = $this->validated($request);

        if ($request->hasFile('logo')) {
            ImageStorage::delete($client->logo);
            $data['logo'] = ImageStorage::store($request->file('logo'), 'clients-sfec');
        } elseif ($request->boolean('remove_logo')) {
            ImageStorage::delete($client->logo);
            $data['logo'] = null;
        }

        $client->update($data);

        return redirect()->route('clients-sfec.index')->with('success', 'Client mis à jour avec succès');
    }

    public function destroy(string $id)
    {
        $client = ClientSfec::findOrFail($id);
        ImageStorage::delete($client->logo);
        $client->delete();

        return redirect()->route('clients-sfec.index')->with('success', 'Client supprimé avec succès');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'secteur'  => 'required|string|max:120',
            'solution' => ['required', Rule::in(ClientSfec::SOLUTIONS)],
            // Pas de SVG : un SVG peut contenir du code exécutable
            'logo'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'position' => 'nullable|integer|min:0|max:9999',
        ], [
            'secteur.required'  => 'Indiquez le secteur d\'activité.',
            'solution.required' => 'Choisissez la solution utilisée.',
            'logo.mimes'        => 'Formats acceptés : PNG, JPG ou WEBP.',
            'logo.max'          => 'Le logo ne doit pas dépasser 2 Mo.',
        ]);

        $data['position'] = (int) ($data['position'] ?? 0);
        $data['is_published'] = $request->boolean('is_published');
        unset($data['logo']);

        return $data;
    }
}

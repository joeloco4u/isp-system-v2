<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Http\Requests\StoreClientRequest;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->paginate(10);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    /**
     * store(): Crea un nuevo cliente.
     *
     * NOTA: Ya NO validamos aquí con $request->validate().
     * En lugar de eso, inyectamos StoreClientRequest como dependencia.
     *
     * ¿Por qué? Porque:
     * 1. LIMPIA el controlador (menos líneas = más fácil de leer)
     * 2. CENTRALIZA la validación (si otro método necesita las mismas reglas, las reutiliza)
     * 3. SEPARA responsabilidades (cada clase hace una sola cosa)
     *
     * Laravel automáticamente ejecuta las reglas de StoreClientRequest
     * antes de que entre al método. Si falla, redirige de vuelta con los errores.
     */
    public function store(StoreClientRequest $request)
    {
        // StoreClientRequest ya validó los datos.
        // $request->validated() devuelve SOLO los campos que pasaron la validación.
        Client::create($request->validated());

        return redirect()->route('clients.index')->with('success', 'Client created successfully.');
    }

    public function show(Client $client)
    {
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'dni' => 'required|unique:clients,dni,' . $client->id,
            'names' => 'required',
            'lastnames' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'status' => 'required|in:active,inactive',
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    }
}

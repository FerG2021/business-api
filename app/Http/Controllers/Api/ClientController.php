<?php

namespace App\Http\Controllers\Api;

use App\Events\ClientUpdated;
use App\Events\ModuleEvent;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        return response()->json(
            Client::orderByDesc('id')->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $client = Client::create($validated);

        broadcast(new ModuleEvent($client->tenant_id, 'clients', 'created', $client->toArray()))->toOthers();

        return response()->json($client, 201);
    }

    public function show(Client $client)
    {
        return response()->json($client);
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $client->update($validated);

        broadcast(new ModuleEvent($client->tenant_id, 'clients', 'updated', $client->toArray()))->toOthers();

        return response()->json($client);
    }

    public function destroy(Client $client)
    {
        $payload = $client->toArray();
        $tenantId = $client->tenant_id;

        $client->delete();

        broadcast(new ModuleEvent($tenantId, 'clients', 'deleted', $payload))->toOthers();

        return response()->json(null, 204);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ApiKeyController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $request->user()->apiKeys()->get(['uuid', 'name', 'key', 'created_at']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->apiKeys()->create([
            'uuid' => (string) Str::uuid(),
            'name' => $validated['name'],
            'key' => Str::random(64),
        ]);

        return to_route('api-keys.index');
    }

    public function update(Request $request, ApiKey $apiKey): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->apiKeys()->findOrFail($apiKey->id)->update([
            'name' => $validated['name'],
        ]);

        return to_route('api-keys.index');
    }

    public function destroy(Request $request, ApiKey $apiKey): RedirectResponse
    {
        $request->user()->apiKeys()->findOrFail($apiKey->id)->delete();

        return to_route('api-keys.index');
    }
}

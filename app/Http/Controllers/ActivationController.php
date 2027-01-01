<?php

namespace App\Http\Controllers;

use App\Services\ActivationKeyService;
use Illuminate\Http\Request;

class ActivationController extends Controller
{
    public function show(Request $request)
    {
        if ($request->user()->is_active) {
            return redirect()->route('journal.home');
        }

        return view('auth.activate');
    }

    public function activate(Request $request, ActivationKeyService $service)
    {
        $data = $request->validate([
            'activation_key' => ['required', 'string', 'max:100'],
        ]);
        $service->activate($request->user(), $data['activation_key']);

        return redirect()->intended(route('journal.home'))
            ->with('success', 'Activation complete. Welcome to the journal.');
    }
}

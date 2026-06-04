<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlertRequest;
use App\Models\Alert;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AlertController extends Controller
{
    public function index(): View
    {
        return view('alerts.index', ['alerts' => Alert::latest()->paginate(20)]);
    }

    public function create(): View
    {
        return view('alerts.create', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(AlertRequest $request): RedirectResponse
    {
        Alert::create($request->validated());

        return redirect()->route('alerts.index')->with('status', 'Alerte créée.');
    }

    public function destroy(Alert $alert): RedirectResponse
    {
        $alert->delete();

        return back()->with('status', 'Alerte supprimée.');
    }
}

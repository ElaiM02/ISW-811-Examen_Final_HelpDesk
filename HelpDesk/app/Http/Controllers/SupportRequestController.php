<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SupportRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupportRequestController extends Controller
{
    public function index(Request $request)
    {
        $solicitudes = SupportRequest::with('category')
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->get();

        return view('solicitudes.index', [
            'solicitudes' => $solicitudes,
            'categories'  => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('solicitudes.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        SupportRequest::create($this->validarDatos($request));

        return redirect()->route('solicitudes.index')
                         ->with('success', 'Solicitud creada correctamente.');
    }

    public function edit(SupportRequest $solicitud)
    {
        return view('solicitudes.edit', [
            'solicitud'  => $solicitud,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, SupportRequest $solicitud)
    {
        $solicitud->update($this->validarDatos($request));

        return redirect()->route('solicitudes.index')
                         ->with('success', 'Solicitud actualizada correctamente.');
    }

    public function destroy(SupportRequest $solicitud)
    {
        $solicitud->delete();

        return redirect()->route('solicitudes.index')
                         ->with('success', 'Solicitud eliminada correctamente.');
    }

    private function validarDatos(Request $request): array
    {
        return $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'status'      => ['required', Rule::in(['pending', 'in_progress', 'resolved'])],
        ]);
    }
}
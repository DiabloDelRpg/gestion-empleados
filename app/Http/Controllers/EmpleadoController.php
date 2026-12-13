<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmpleadoRequest;
use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\Nivel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class EmpleadoController extends Controller
{
public function index(Request $request)
{
$buscar = trim((string) $request->query('buscar'));
$eliminados = $request->boolean('eliminados');

    $empleados = Empleado::with(['cargo', 'nivel'])
    ->when($eliminados, fn ($query) => $query->onlyTrashed())
        ->when($buscar !== '', fn ($query) => $query->where(fn ($q) => $q
            ->where('nombre', 'ilike', "%{$buscar}%")
            ->orWhere('primer_apellido', 'ilike', "%{$buscar}%")
            ->orWhere('segundo_apellido', 'ilike', "%{$buscar}%")
            ->orWhereHas('cargo', fn ($c) => $c->where('nombre_cargo', 'ilike', "%{$buscar}%"))))
        ->orderByDesc('idempleado')
        ->paginate(10)
        ->withQueryString();

    return Inertia::render('Empleados/Index', [
        'empleados' => $empleados,
        'filtros' => ['buscar' => $buscar, 'eliminados' => $eliminados],
    ]);
}

    public function create()
    {
        return Inertia::render('Empleados/Form', $this->catalogos());
    }

    public function store(EmpleadoRequest $request)
    {
        $datos = $request->validated();

        if ($request->hasFile('foto')) {
            $datos['foto'] = $request->file('foto')->store('fotos', 'public');
        }

        Empleado::create($datos);

        return to_route('empleados.index')->with('success', 'Empleado creado.');
    }

    public function edit(Empleado $empleado)
    {
        return Inertia::render('Empleados/Form', [
            'empleado' => $empleado,
            ...$this->catalogos(),
        ]);
    }

    public function update(EmpleadoRequest $request, Empleado $empleado)
    {
        $datos = $request->validated();
        unset($datos['foto']);

        if ($request->hasFile('foto')) {
            if ($empleado->foto) {
                Storage::disk('public')->delete($empleado->foto);
            }
            $datos['foto'] = $request->file('foto')->store('fotos', 'public');
        }

        $empleado->update($datos);

        return to_route('empleados.index')->with('success', 'Empleado actualizado.');
    }

    public function destroy(Empleado $empleado)
    {
        $empleado->delete();

        return to_route('empleados.index')->with('success', 'Empleado eliminado.');
    }

    private function catalogos(): array
    {
        return [
            'cargos' => Cargo::orderBy('nombre_cargo')->get(),
            'niveles' => Nivel::orderBy('salario')->get(),
        ];
    }
}
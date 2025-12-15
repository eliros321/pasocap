<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;
use App\Models\GestionProyecto;
class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('personal.contrato.create'); // este es tu form actual (el blade que me pasaste)
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        // 1) Validar
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'firstname' => 'nullable|string|max:255',
            'lastname' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'tipo' => 'required|in:tecnico,coordinador,gestion,contabilidad,admin,superadmin',
            'tipo_doc' => 'required|in:ci,ci_extranjero,pasaporte',
            'ci' => 'required|string|max:50',
            'exp' => 'required|in:PT,LP,OR,CH,CBBA,PD,TJA,BE,SCZ',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'required|string|max:50',
            'genero' => 'required|in:F,M',
            'nacionalidad' => 'required|in:Bolivia,Ex',
            'descrip_nac' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'required|date',
            'edad' => 'required|integer|min:0',
            'jubilado' => 'required|in:1,0',
            'aporta_afp' => 'required|in:1,0',
            'afp_aporte' => 'required|in:1,2',
            'discapacidad' => 'required|in:1,0',
            'desc_discapacidad' => 'nullable',
            'tutor_discapacidad'=> 'required|in:1,0',
            'nua_cua'=> 'nullable|string|max:255'
        ]);

         $user = User::create([
            'name' => $data['name'],
            'firstname' => $data['firstname'],
            'lastname' => $data['lastname'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'tipo' => $data['tipo'],
            'tipo_doc' => $data['tipo_doc'],
            'ci' => $data['ci'],
            'exp' => $data['exp'] ?? null,
            'direccion' => $data['direccion'] ?? null,
            'telefono' => $data['telefono'],
            'genero' => $data['genero'],
            'nacionalidad' => $data['nacionalidad'],
            'descrip_nac' => $data['descrip_nac'] ?? null,
            'fecha_nacimiento' => $data['fecha_nacimiento'],
            'edad' => $data['edad'],
            'jubilado'=> $data['jubilado'],
            'aporta_afp'=> $data['aporta_afp'],
            'afp_aporte'=> $data['afp_aporte']?? null,
            'nua_cua'=> $data['nua_cua'] ?? null,
            'discapacidad'=> $data['discapacidad'],
            'desc_discapacidad'=> $data['desc_discapacidad']?? null,
            'tutor_discapacidad'=> $data['tutor_discapacidad']
        ]);

        return redirect()
        ->route('contratos.create', ['user' => Crypt::encryptString($user->id)])
        ->with('ok', 'Empleado creado. Ahora registre el contrato.');
        }
    /**
     * Display the specified resource.
     */
    public function show(Empleado $empleado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit($id)
    {
        $empleado = User::with([
            'contratos.gproyecto.proyecto', // para listar contratos del empleado
        ])->findOrFail($id);

        // Lista de proyectos gestionados para el select del contrato
        $proyectos = GestionProyecto::with('proyecto')
        ->get()
        ->mapWithKeys(function ($gp) {

            // Convertir fechas al formato 10 Ene 2025
            $inicio = $gp->fecha_inicio
                ? \Carbon\Carbon::parse($gp->fecha_inicio)->translatedFormat('d M Y')
                : 'Sin fecha';

            $fin = $gp->fecha_fin
                ? \Carbon\Carbon::parse($gp->fecha_fin)->translatedFormat('d M Y')
                : 'Sin fecha';

            return [
                $gp->id => $gp->proyecto->nombre .
                        " — Inicio: $inicio — Fin: $fin"
            ];
        });

        $proyectosFechas = [];

        foreach ($proyectos as $id => $nombre) {
            $p = GestionProyecto::find($id);
            $proyectosFechas[$id] = [
                'inicio' => $p->fecha_inicio,
                'fin' => $p->fecha_fin
            ];
        }


        return view('personal.contrato.editempleado', compact('empleado', 'proyectos','proyectosFechas'));
    }

    public function update(Request $request, User $empleado)
    {
        // 1) VALIDACIÓN
        $data = $request->validate([
            // DATOS BÁSICOS
            'name'        => ['required','string','max:255'],
            'firstname'   => ['required','string','max:255'],
            'lastname'    => ['required','string','max:255'],

            'email'       => [
                'required','email','max:255',
                Rule::unique('users','email')->ignore($empleado->id),
            ],

            // password opcional en el edit
            'password'    => ['nullable','confirmed','min:8'],

            'tipo'        => ['required', Rule::in(['tecnico','coordinador','gestion','contabilidad','admin','superadmin'])],

            // DOCUMENTO
            'tipo_doc'    => ['required', Rule::in(['ci','ci_extranjero','pasaporte'])],
            'ci'          => ['required','string','max:50'],
            'exp'         => [
                Rule::requiredIf(fn() => $request->tipo_doc === 'ci'),
                Rule::in(['PT','LP','OR','CH','CBBA','PD','TJA','BE','SCZ']),
            ],

            // CONTACTO
            'direccion'   => ['nullable','string','max:255'],
            'telefono'    => ['required','string','max:50'],

            // GENERO
            'genero'      => ['required', Rule::in(['F','M'])],

            // NACIONALIDAD
            'nacionalidad'=> ['required'],
            'descrip_nac' => [
                'nullable',
                Rule::requiredIf(fn() => $request->nacionalidad === 'Ex'),
                'max:255'
            ],

            // FECHA NAC / EDAD
            'fecha_nacimiento' => ['nullable','date','before:today'],
            'edad'             => ['nullable','integer','min:0','max:120'],

            // DISCAPACIDAD
            'discapacidad'     => ['required', Rule::in(['0','1'])],
            'desc_discapacidad'=> [
                'nullable',
                Rule::requiredIf(fn()=> $request->discapacidad === '1'),
                'max:255'
            ],
            'tutor_discapacidad'=> ['required', Rule::in(['0','1'])],

            // JUBILADO
            'jubilado'         => ['required', Rule::in(['0','1'])],

            // AFP
            'aporta_afp'       => ['required', Rule::in(['0','1'])],
            'afp_aporte'       => [
                'nullable',
                Rule::requiredIf(fn()=> $request->aporta_afp === '1'),
                Rule::in(['1','2']),
            ],
            'nua_cua'          => [
                'nullable',
                Rule::requiredIf(fn()=> $request->aporta_afp === '1'),
                'max:50'
            ],

            // CAJA SALUD
            'caja_salud'       => ['nullable', Rule::in(['1','2','3','4','5','6','7','8','9'])],
        ]);

        // 2) ARMAR ARRAY PARA UPDATE
        $update = [
            'name'              => $data['name'],
            'firstname'         => $data['firstname'],
            'lastname'          => $data['lastname'],
            'email'             => $data['email'],
            'tipo'              => $data['tipo'],

            'tipo_doc'          => $data['tipo_doc'],
            'ci'                => $data['ci'],
            'exp'               => $request->tipo_doc === 'ci' ? $data['exp'] : null,

            'direccion'         => $data['direccion'] ?? null,
            'telefono'          => $data['telefono'],

            'genero'            => $data['genero'],
            'nacionalidad'      => $data['nacionalidad'],
            'descrip_nac'       => $data['descrip_nac'] ?? null,

            'fecha_nacimiento'  => $data['fecha_nacimiento'] ?? null,
            'edad'              => $data['edad'] ?? null,

            'discapacidad'      => $data['discapacidad'],
            'desc_discapacidad' => $data['desc_discapacidad'] ?? null,
            'tutor_discapacidad'=> $data['tutor_discapacidad'],

            'jubilado'          => $data['jubilado'],

            'aporta_afp'        => $data['aporta_afp'],
            'afp_aporte'        => $data['aporta_afp'] === '1' ? ($data['afp_aporte'] ?? '1') : null,
            'nua_cua'           => $data['aporta_afp'] === '1' ? ($data['nua_cua'] ?? null) : null,

            'caja_salud'        => $data['caja_salud'] ?? null,
        ];

        // password solo si lo llenó
        if (!empty($data['password'])) {
            $update['password'] = bcrypt($data['password']);
        }

        // 3) GUARDAR
        $empleado->update($update);

        return redirect()
            ->route('empleados.edit', $empleado)
            ->with('ok', 'Datos del empleado actualizados correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empleado $empleado)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;

class sqcdController extends Controller
{
    public function index_sqcd(juntasController $juntasController)
    {
        $value = session('user');
        $cat = session('categoria');
        if ($value == null) {
            return redirect()->route('login');
        }
        // Se extrae la información de la tabla juntas para el dashboard de RH
        $informacion_rhDasboard_juntasController = $juntasController->rhDashBoard()->getData();
        $disaaccidentes = $informacion_rhDasboard_juntasController['withoutAccidents'];

        return view('sqcd.index', [
            'disaaccidentes' => $disaaccidentes,
            'value' => $value,
            'cat' => $cat,
        ]);

    }
}

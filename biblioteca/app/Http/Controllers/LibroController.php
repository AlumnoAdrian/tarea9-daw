<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LibroController extends Controller
{
    /**
     * Muestra la página principal con el formulario de búsqueda.
     * @return \Illuminate\View\View Vista principal
     */
    public function index()
    {
        return view('libros');
    }

    /**
     * Busca libros en la base de datos según los caracteres introducidos.
     * @param Request $request Petición HTTP con el parámetro de búsqueda
     * @return \Illuminate\Http\JsonResponse Lista de libros en formato JSON
     */
    public function buscar(Request $request)
    {
        $texto = $request->input('texto', '');
        $libros = DB::table('Libro')
            ->where('titulo', 'LIKE', '%' . $texto . '%')
            ->select('id', 'titulo', 'f_publicacion')
            ->get();
        return response()->json($libros);
    }
}
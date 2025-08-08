<?php

namespace App\Http\Controllers;
use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudiantesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
   return $estudiantes = Estudiante::all();

}

    /**
     * Store a newly created resource in storage.
     *     public function store(Request $request){
       * $inputs = $request->input();
       * $existe= Estudiante::create($inputs);
       *  return response()->json([
       *      'data'=>$existe,
       *      'mensaje'=>'Estudiante actualizado con éxito.',
       *     ]);
        *           }
        * 
        */

public function store(Request $request){
    $validated = $request->validate([
        'nombre' => 'required|string|max:255',
        'apellido' => 'required|string|max:255',
        'foto' => 'nullable|string',
    ]);

    $estudiante = Estudiante::create($validated);

    return response()->json([
        'data' => $estudiante,
        'mensaje' => 'Estudiante creado con éxito.',
    ], 201);
}

    /**
     * Display the specified resource.
     *  public function show($id)
*{
 *       $existe=Estudiante::find($id);
  *      if($existe->save()){
   *             return response()->json([
    *                'data'=>$existe,
     *               'mensaje'=>'Estudiante encontrado con éxito.',
      *      ]);
       * }else{
        *    return response()->json([
         *       'error'=>true,
          *      'mensaje'=>'No existe el estudiante.',
           * ]);}}
     */
public function show($id){
    $estudiante = Estudiante::find($id);

    if ($estudiante) {
        return response()->json([
            'data' => $estudiante,
            'mensaje' => 'Estudiante encontrado con éxito.',
        ]);
    } else {
        return response()->json([
            'error' => true,
            'mensaje' => 'No existe el estudiante.',
        ], 404);
    }
}

    /**
     * Update the specified resource in storage.
     *     public function update(Request $request, $id){
 *       $existe=Estudiante::find($id);
 *       if(isset($existe)){
 *           $existe->nombre= $request->nombre;
 *           $existe->apellido= $request->apellido;
 *           $existe->foto= $request->foto;
 *           if($existe->save()){
 *               return response()->json([
 *                   'data'=>true,
 *                   'mensaje'=>'Estudiante actualizado con éxito.',
 *           ]);
 *           }else{
 *               return response()->json([
 *                   'error'=>true,
 *                   'mensaje'=>'No se actualizo el estudiante.',
 *           ]);
 *           }
 *       }else{
 *           return response()->json([
 *               'error'=>true,
 *               'mensaje'=>'No existe el estudiante.',
 *           ]);
 *       }
 *       return isset($existe);
 *   }
     */

public function update(Request $request, $id){
    $estudiante = Estudiante::find($id);

    if (!$estudiante) {
        return response()->json([
            'error' => true,
            'mensaje' => 'No existe el estudiante.',
        ], 404);
    }

    $validated = $request->validate([
        'nombre' => 'sometimes|string|max:255',
        'apellido' => 'sometimes|string|max:255',
        'foto' => 'nullable|string',
    ]);

    $estudiante->update($validated);

    return response()->json([
        'data' => $estudiante,
        'mensaje' => 'Estudiante actualizado con éxito.',
    ]);
}

    /**
     * Remove the specified resource from storage.
     *     public function destroy($id)
*    {
*        $existe=Estudiante::find($id);
*        if($existe->save()){
*            $res=Estudiante::destroy($id);
*            if($res){
*                return response()->json([
*                    'data'=>$existe,
*                    'mensaje'=>'Estudiante eliminado con éxito.',
*            ]);
*            }else{
*                return response()->json([
*                'data'=>$existe,
*                'mensaje'=>'No existe el estudiante.',
 *               ]);
  *     }else{
  *          return response()->json([
   *             'error'=>true,
   *             'mensaje'=>'No existe el estudiante.',
   *         ]); } }
     */
    public function destroy($id)
{
    $existe = Estudiante::find($id);

    if (!$existe) {
        return response()->json([
            'error' => true,
            'mensaje' => 'No existe el estudiante con ese ID.',
        ], 404);
    }

    $res = $existe->delete();

    if ($res) {
        return response()->json([
            'data' => $existe,
            'mensaje' => 'Estudiante eliminado con éxito.',
        ], 200);
    } else {
        return response()->json([
            'error' => true,
            'mensaje' => 'No se pudo eliminar el estudiante.',
        ], 500);
    }
}

}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return User::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $inputs = $request->input();
        $inputs['password'] = Hash::make(trim($request->password));
        $existe= User::create($inputs);   
           return response()->json([
             'data'=>$existe,
             'mensaje'=>'Refgistrado con éxito.',
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
{
        $existe=User::find($id);
        if($existe->save()){
                return response()->json([
                    'data'=>$existe,
                    'mensaje'=>'Encontrado con éxito.',
            ]);
        }else{
            return response()->json([
                'error'=>true,
                'mensaje'=>'No existe.',
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
        $existe=User::find($id);
        if(isset($existe)){
            $existe->first_name= $request->first_name;
            $existe->last_name= $request->last_name;
            $existe->email= $request->email;
            $existe->password= Hash::make($request->password);
            if($existe->save()){
                return response()->json([
                    'data'=>true,
                    'mensaje'=>'Actualizado con éxito.',
            ]);
            }else{
                return response()->json([
                    'error'=>true,
                    'mensaje'=>'No se actualizo.',
            ]);
            }
        }else{
            return response()->json([
                'error'=>true,
                'mensaje'=>'No existe.',
            ]);
        }
        return isset($existe);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
            $existe=User::find($id);
        if($existe->save()){
            $res=User::destroy($id);
            if($res){
                return response()->json([
                    'data'=>$existe,
                    'mensaje'=>'Eliminado con éxito.',
            ]);
            }else{
                return response()->json([
                'data'=>$existe,
                'mensaje'=>'No existe.',
                ]);
            }
        }else{
            return response()->json([
                'error'=>true,
                'mensaje'=>'No existe.',
            ]);
        }
    }
}

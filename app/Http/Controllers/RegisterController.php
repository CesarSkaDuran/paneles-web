<?php

namespace App\Http\Controllers;

use App\User;
use App\Solicitud;
use App\SolicitudTramites;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'cedula' => 'required',
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'numeroPredial' => 'required |min:15 |max:15',
            'direccion' => 'required',
            'telefono' => 'required',
            'barrio' => 'required'

        ]);
        $RegistreValidator = Validator::make(
            $request->all(),
            [
                'name' => 'required',
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            ]
        );
        if ($RegistreValidator->fails()) {
            return response()->json(['error' => $RegistreValidator->errors()], 409);
        }
     
            Mail::send('mail.mail-send', $request->all(), function ($msj) use ($request) {
                $msj->subject('Tu registro fue exitoso!');
                $msj->to($request['email']);
                $msj->to('info@kyvosllc.com.co');
            });

        $suma = $i = 1; $i <= 8; $i++;
        $user = new User();
        $userID = $user->id = $request->get('id'); 
        $user->name = $request->get('name');
        $user->email = $request->get('email');
        $user->role_id = 2;
        $user->user_type = 1;
        $user->password = bcrypt($request->get('cedula'));
        $user->save();

        $dataNueva = new Solicitud;
        $dataNueva->user_id = $user->id; 
        $dataNueva->numeroPredial = $request->numeroPredial;
        $dataNueva->email = $request->email;
        $dataNueva->area = $request->area;
        $dataNueva->name = $request->name;
        $dataNueva->cedula = $request->cedula;
        $dataNueva->direccion = $request->direccion;
        $dataNueva->barrio = $request->barrio;
        $dataNueva->telefono = $request->telefono;
        $dataNueva->save();


        $data = new SolicitudTramites;
        $data->user_id = $user->id;
        $data->id_solicitud = $dataNueva->id;
        $data->id_tramite = 1;
        $data->save();

        $data = new SolicitudTramites;
        $data->user_id = $user->id;
        $data->id_solicitud = $dataNueva->id;
        $data->id_tramite = 2;
        $data->save();

        $data = new SolicitudTramites;
        $data->user_id = $user->id;
        $data->id_solicitud = $dataNueva->id;
        $data->id_tramite = 3;
        $data->save();
        
        $data = new SolicitudTramites;
        $data->user_id = $user->id;
        $data->id_solicitud = $dataNueva->id;
        $data->id_tramite = 4;
        $data->save();

        $data = new SolicitudTramites;
        $data->user_id = $user->id;
        $data->id_solicitud = $dataNueva->id;
        $data->id_tramite = 5;
        $data->save();

        $data = new SolicitudTramites;
        $data->user_id = $user->id;
        $data->id_solicitud = $dataNueva->id;
        $data->id_tramite = 6;
        $data->save();

        $data = new SolicitudTramites;
        $data->user_id = $user->id;
        $data->id_solicitud = $dataNueva->id;
        $data->id_tramite = 7;
        $data->save();

        $data = new SolicitudTramites;
        $data->user_id = $user->id;
        $data->id_solicitud = $dataNueva->id;
        $data->id_tramite = 8;
        $data->save();
        
        return redirect()->back()->with(['status' => '¡Felicitaciones por su registro, en breve un asesor se comunicara con usted!']);
    }
    public function calculaEdad($array)
    {
        $datasitman = $array;
        foreach ($datasitman as $dato) {
            $edad = 1+8;
            return $edad;
        }
    }
}

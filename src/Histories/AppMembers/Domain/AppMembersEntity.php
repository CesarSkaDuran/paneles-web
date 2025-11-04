<?php

namespace HC\Histories\AppMembers\Domain;

final class AppMembersEntity
{
    private ?Int $id;
    private Int $user_id;
    private ?Int $user_code;
    private ?String $name;
    private ?String $tipoEmpresa;
    private ?String $tipoDocumento;
    private ?String $numDocumento;
    private ?String $dv;
    private ?String $representanteLegal;
    private ?String $telEmpresa;
    private ?String $departamento;
    private ?String $ciudad;
    private ?String $direccion;
    private ?String $contacto;
    private ?String $telContacto;
    private ?Int $app_user_id;
    private int $DEFAULT_APP_USER_ID = 3;
    
    public function __construct(
        ?Int $id, 
        Int $user_id, 
        ?Int $user_code, 
        ?String $name,
        ?String $tipoEmpresa, 
        ?String $tipoDocumento,
        ?String $numDocumento,
        ?String $dv,
        ?String $representanteLegal, 
        ?String $telEmpresa,
        ?String $departamento,
        ?String $ciudad,
        ?String $direccion,
        ?String $contacto,
        ?String $telContacto,
        ?Int $app_user_id
         )
    {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->user_code = $user_code;
        $this->name = $name;
        $this->tipoEmpresa = $tipoEmpresa;
        $this->tipoDocumento = $tipoDocumento;
        $this->numDocumento = $numDocumento;
        $this->dv=$dv;
        $this->representanteLegal=$representanteLegal;
        $this->telEmpresa=$telEmpresa;
        $this->departamento= $departamento;
        $this->ciudad= $ciudad;
        $this->direccion= $direccion;
        $this->contacto= $contacto;
        $this->telContacto= $telContacto;
        $this->app_user_id= $app_user_id != null ? $app_user_id : $this->DEFAULT_APP_USER_ID;

    }

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? $data['id'] : null,
            $data['user_id'],
            isset($data['user_code']) ? $data['user_code'] : null,
            $data['name'],
            $data['tipoEmpresa'],
            $data['tipoDocumento'],
            $data['numDocumento'],
            $data['dv'],
            $data['representanteLegal'],
            $data['telEmpresa'],
            $data['departamento'],
            $data['ciudad'],
            $data['direccion'],
            $data['contacto'],
            $data['telContacto'],
            isset($data['app_user_id']) ? $data['app_user_id'] : null,
           
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user_code' => $this->user_code,
            'name' => $this->name,
            'tipoEmpresa'=>$this->tipoEmpresa,
            'tipoDocumento' => $this->tipoDocumento,
            'numDocumento' => $this->numDocumento,
             'dv'=> $this->dv,
            'representanteLegal' => $this->representanteLegal,
            'telEmpresa' => $this->telEmpresa,
            'departamento'=> $this->departamento,
            'ciudad'=> $this->ciudad,
            'direccion' => $this->direccion,
            'contacto'=> $this->contacto,
            'telContacto'=> $this->telContacto,
            'app_user_id' => $this->app_user_id,
        ];
    }

    public function id(): Int
    {
        return $this->id;
    }

    public function user_id(): Int
    {
        return $this->user_id;
    }

    public function user_code(): Int
    {
        return $this->user_code;
    }
     
    public function name(): String
    {
        return $this->name;
    }
    public function tipoEmpresa(): String
    {
        return $this->tipoEmpresa;
    }
    public function tipoDocumento(): String
    {
        return $this->tipoDocumento;
    }
    
    public function numDocumento(): String
    {
        return $this->numDocumento;
    }
    public function dv(): String
    {
        return $this->dv;
    }
   
    public function representanteLegal(): String
    {
        return $this->representanteLegal;
    }
    public function telEmpresa(): String
    {
        return $this->telEmpresa;
    }
    public function departamento(): String
    {
        return $this->departamento;
    }

    public function ciudad(): String
    {
        return $this->ciudad;
    }

    public function direccion(): String
    {
        return $this->direccion;
    }
    public function contacto(): String
    {
        return $this->contacto;
    }
    public function telContacto(): String
    {
        return $this->telContacto;
    }
    public function app_user_id(): int
    {
        return $this->app_user_id;
    }


}

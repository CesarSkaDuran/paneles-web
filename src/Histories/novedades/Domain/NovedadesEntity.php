<?php

namespace HC\Histories\novedades\Domain;

final class NovedadesEntity
{
    private ?Int $id;
    private ?Int $propect_id;  
    private String $novedad;

    public function __construct(?Int $id, ?Int $propect_id, ? String $novedad )
    {
        $this->id = $id;
        $this->propect_id = $propect_id;
        $this->novedad = $novedad;
        
    }

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? $data['id'] : null,
            isset($data['propect_id']) ? $data['propect_id'] : null, 
            $data['novedad'],
          
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'propect_id' => $this->propect_id,
            'novedad' => $this->novedad,
            
        ];
    }

    public function id(): ?Int
    {
        return $this->id;
    }

    public function propect_id(): ?Int
    {
        return $this->propect_id;
    }

    public function novedad(): String
    {
        return $this->novedad;
    }
  

}

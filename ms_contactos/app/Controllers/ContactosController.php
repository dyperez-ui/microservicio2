<?php

namespace App\Controllers;

use App\Models\Contacto;
use Exception;
use Illuminate\Database\Eloquent\Model;

class ContactosController extends Controller
{
    public function index(){
        $rows = Contacto::all();
        return $rows->toJson();
    }


    public function detail($id)
    {
        $row = Contacto::find($id);

        if(empty($row))
            {
                throw new Exception("id null",code:1);    
            } //genera la excepcion por si esta 0

        if(empty($row))
            {
                throw new Exception("row null",code:2);//con el code se puede crear nustros  propis codigos de error    
            } //genera la excepcion por si esta vacio
            return $row->toJson();
    }
    public function create($data)
    {   
        $required = ['nombre','telefono','email'];
        foreach($required as $item)
            {
                if(empty($data[$item]))
                    {
                        throw new Exception("$item null",code:4);
                    }
            }
        $newrow = new Contacto();
        $newrow -> nombre = $data['nombre'];
        $newrow -> telefono = $data['telefono'];
        $newrow -> email = $data['email'];
        if(!$newrow ->save())
        {
            throw new Exception("error saved", code:3);
        }

        return $newrow -> toJson();
    }
    public function update($id, $data)
    {
        
        $required = ['nombre','telefono','email'];
        foreach($required as $item)
            {
                if(empty($data[$item]))
                    {
                        throw new Exception(message: "$item null",code:4);
                    }
            }
        $row =  Contacto::find( $id);
        if(empty($row))
            {
                throw new Exception("row null", code:5);
            }
        $row -> nombre = $data['nombre'];
        $row -> telefono = $data['telefono'];
        $row -> email = $data['email'];
        if(!$row ->save())
        {
            throw new Exception("error saved", code:3);
        }

        return $row -> toJson();
    }
    public function delete($id)
    {
        if(empty($id))
            {
                throw new Exception("id null", code:1);
            }
            $row = Contacto::find($id);
             if(empty($row))
            {
                throw new Exception("row null", code:5);
            }
            return $row -> delete();
    }

    


}
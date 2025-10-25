<?php
namespace App\Controllers;

abstract class Controller
{
    /**
     * Consultar todos los elementos de la entidad o entidades
     * @return string
     */
    
    abstract function index();
    /**
     * Consultar un elemento de la entidad por su id
     * @param mixed $data
     * @return string
     */
    abstract function create($data);
    /**
     * Modificar un registro de la entidad por su id
     * @param mixed $id
     * @param mixed $data
     * @return string
     */
    abstract function update($id, $data);
    
    /**
     * Eliminar un registro de la entidad por su id
     * @param mixed $id
     * @return string
     */
    abstract function delete($id);

     /**
     * detalle del reguistro o recuerso
     * @param mixed $id
     * @return string
     */
    abstract function detail($id);

}


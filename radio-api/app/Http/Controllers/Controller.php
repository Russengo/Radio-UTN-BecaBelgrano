<?php

// Define el espacio de nombres (namespace).
namespace App\Http\Controllers;

// Importa funciones para la verificación de permisos (autorización).
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

// Importa funciones para la validación de datos de peticiones.
use Illuminate\Foundation\Validation\ValidatesRequests;

// Importa la clase base de Laravel para controladores.
use Illuminate\Routing\Controller as BaseController;

// Clase base principal para todos los controladores de tu aplicación.
class Controller extends BaseController
{
    // Habilita los métodos de verificación de permisos y validación de datos
    // en todos los controladores que hereden de esta clase.
    use AuthorizesRequests, ValidatesRequests;
}

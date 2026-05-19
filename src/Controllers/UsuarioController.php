<?php

namespace Idianeth\AutoloadLab\Controllers;

use Idianeth\AutoloadLab\Models\Usuario;

class UsuarioController
{
    public function mostrar()
    {
        $usuario = new Usuario();

        echo $usuario->saludar();
    }
}

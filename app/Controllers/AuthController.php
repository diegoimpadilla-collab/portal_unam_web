<?php

namespace App\Controllers;

use App\Models\EgresadoModel;

class AuthController extends BaseController
{
    public function index()
    {
        // Si ya está logueado, redirigir al dashboard
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('dashboard'));
        }
        
        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $model = new EgresadoModel();
        
        $dni = $this->request->getPost('dni');
        $password = $this->request->getPost('password');
        
        $egresado = $model->where('dni', $dni)->first();
        
        if ($egresado) {
            // Verificar password (comparación directa porque están en texto plano)
            if ($password === $egresado['password']) {
                // Login exitoso
                $ses_data = [
                    'egresado_id' => $egresado['id'],
                    'dni' => $egresado['dni'],
                    'user_name' => $egresado['nombre_completo'],
                    'logged_in' => true
                ];
                $session->set($ses_data);
                
                return redirect()->to(base_url('dashboard'));
            } else {
                return redirect()->to(base_url('login'))
                               ->with('error', 'DNI o contraseña incorrectos');
            }
        } else {
            return redirect()->to(base_url('login'))
                           ->with('error', 'DNI o contraseña incorrectos');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to(base_url('login'))
                       ->with('success', 'Sesión cerrada correctamente');
    }
}
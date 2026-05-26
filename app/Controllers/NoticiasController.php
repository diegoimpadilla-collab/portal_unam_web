<?php

namespace App\Controllers;

use App\Models\NoticiaModel;

class NoticiasController extends BaseController
{
    public function index()
    {
        // Verificar si está logueado
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $model = new NoticiaModel();
        $data['noticias'] = $model->getNoticiasPublicadas();
        
        return view('noticias/index', $data);
    }

    public function crear()
    {
        // Verificar si está logueado
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }

        return view('noticias/crear');
    }

    public function guardar()
    {
        // Verificar si está logueado
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $model = new NoticiaModel();
        
        $data = [
            'titulo' => $this->request->getPost('titulo'),
            'contenido' => $this->request->getPost('contenido'),
            'autor' => $this->request->getPost('autor'),
            'fecha_publicacion' => $this->request->getPost('fecha_publicacion'),
            'estado' => $this->request->getPost('estado')
        ];

        // Subir imagen si existe
        $imagen = $this->request->getFile('imagen');
        if ($imagen && $imagen->isValid() && !$imagen->hasMoved()) {
            $nombreImagen = $imagen->getRandomName();
            $imagen->move(FCPATH . 'uploads/noticias', $nombreImagen);
            $data['imagen'] = $nombreImagen;
        }

        if ($model->insert($data)) {
            return redirect()->to(base_url('dashboard'))
                           ->with('success', 'Noticia creada exitosamente');
        } else {
            return redirect()->back()
                           ->with('error', 'Error al crear la noticia');
        }
    }

    public function detalle($id)
    {
        // Verificar si está logueado
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $model = new NoticiaModel();
        $data['noticia'] = $model->getNoticia($id);
        
        if (!$data['noticia']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        return view('noticias/detalle', $data);
    }
}

<?php

namespace App\Controllers;

use App\Models\OfertaModel;
use App\Models\EscuelaModel;

class OfertasController extends BaseController
{
    private OfertaModel  $model;
    private EscuelaModel $escuelaModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request,
                                   \CodeIgniter\HTTP\ResponseInterface $response,
                                   \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model        = new OfertaModel();
        $this->escuelaModel = new EscuelaModel();
    }

    public function index(): string
    {
        // Verificar si está logueado
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'))->send();
        }

        $filtros = [
            'busqueda'   => $this->request->getGet('q') ?? '',
            'escuela_id' => $this->request->getGet('escuela') ?? '',
            'modalidad'  => $this->request->getGet('modalidad') ?? '',
            'page'       => $this->request->getGet('page') ?? 1,
        ];

        $resultado = $this->model->listar($filtros, 10);
        $data = [
            'title'    => 'Bolsa de Trabajo – Portal UNAM',
            'filtros'  => $filtros,
            'ofertas'  => $resultado['data'],
            'total'    => $resultado['total'],
            'per_page' => $resultado['per_page'],
            'page'     => $resultado['page'],
            'escuelas' => $this->escuelaModel->todas(),
        ];
        return view('layouts/main', $data + ['content' => view('ofertas/index', $data)]);
    }

    public function crear()
    {
        // Verificar si está logueado
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $data = [
            'title' => 'Crear Oferta Laboral – Portal UNAM',
            'escuelas' => $this->escuelaModel->todas(),
        ];
        return view('layouts/main', $data + ['content' => view('ofertas/crear', $data)]);
    }

    public function guardar()
    {
        // Verificar si está logueado
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $data = [
            'empleador_id' => $this->request->getPost('empleador_id'),
            'escuela_id' => $this->request->getPost('escuela_id'),
            'titulo' => $this->request->getPost('titulo'),
            'descripcion' => $this->request->getPost('descripcion'),
            'requisitos' => $this->request->getPost('requisitos'),
            'salario_min' => $this->request->getPost('salario_min'),
            'salario_max' => $this->request->getPost('salario_max'),
            'ubicacion' => $this->request->getPost('ubicacion'),
            'modalidad' => $this->request->getPost('modalidad'),
            'fecha_inicio' => $this->request->getPost('fecha_inicio'),
            'fecha_cierre' => $this->request->getPost('fecha_cierre'),
            'activa' => 1,
        ];

        // Subir archivo PDF si existe
        $archivo = $this->request->getFile('archivo_pdf');
        if ($archivo && $archivo->isValid() && !$archivo->hasMoved()) {
            $nombreArchivo = $archivo->getRandomName();
            $archivo->move(FCPATH . 'uploads/ofertas', $nombreArchivo);
            $data['archivo_pdf'] = $nombreArchivo;
        }

        if ($this->model->insert($data)) {
            return redirect()->to(base_url('ofertas'))
                           ->with('success', 'Oferta laboral creada exitosamente');
        } else {
            return redirect()->back()
                           ->with('error', 'Error al crear la oferta laboral');
        }
    }

    public function detalle(int $id): string
    {
        // Verificar si está logueado
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'))->send();
        }

        $oferta = $this->model->detalle($id);
        if (!$oferta) {
            return view('layouts/main', [
                'title'   => 'No encontrado',
                'content' => view('errors/not_found')
            ]);
        }
        return view('layouts/main', [
            'title'   => $oferta['titulo'] . ' – Portal UNAM',
            'oferta'  => $oferta,
            'content' => view('ofertas/detalle', ['oferta' => $oferta])
        ]);
    }
}

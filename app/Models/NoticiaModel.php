<?php

namespace App\Models;

use CodeIgniter\Model;

class NoticiaModel extends Model
{
    protected $table = 'noticias';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'titulo',
        'contenido',
        'imagen',
        'autor',
        'fecha_publicacion',
        'estado'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Obtener noticias publicadas ordenadas por fecha
    public function getNoticiasPublicadas($limit = null)
    {
        $builder = $this->where('estado', 'Publicada')
                        ->orderBy('fecha_publicacion', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    // Obtener noticia por ID
    public function getNoticia($id)
    {
        return $this->find($id);
    }
}

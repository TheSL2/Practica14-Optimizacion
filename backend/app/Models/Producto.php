<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'categoria_id',
        'imagen_url'
    ];

    public function categoria(): BelongsTo 
    {
        return $this->belongsTo(Categoria::class);
    }


    public function scopeBuscar($query, $termino) 
    {
        if (!$termino) return $query;
        return $query->where(function($q) use ($termino) {
            $q->where('nombre', 'LIKE', "%{$termino}%")
              ->orWhere('descripcion', 'LIKE', "%{$termino}%");
        });
    }

    public function scopeDeCategoria($query, $categoriaId) 
    {
        if (!$categoriaId) return $query;
        return $query->where('categoria_id', $categoriaId);
    }

    public function scopePrecioEntre($query, $min, $max) 
    {
        if ($min !== null && $min !== '') {
            $query->where('precio', '>=', $min);
        }
        if ($max !== null && $max !== '') {
            $query->where('precio', '<=', $max);
        }
        return $query;
    }

    public function scopeOrdenarPor($query, $orden) 
    {
        switch ($orden) {
            case 'nombre_az':
                return $query->orderBy('nombre', 'asc');
            case 'precio_menor':
                return $query->orderBy('precio', 'asc');
            case 'precio_mayor':
                return $query->orderBy('precio', 'desc');
            default:
                return $query->orderBy('id', 'desc');
        }
    }

    protected $with = ['categoria'];
}
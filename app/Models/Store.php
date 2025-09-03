<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'phone',
        'address',
        'logo',
        'status',
        'user_id',
    ];

    //-----------------------------------------------------
    // Relaciones
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    //-----------------------------------------------------
    // Campos permitidos para relaciones, orden y filtros
    protected $allowIncluded = ['user', 'products'];

    protected $allowSort = [
        'name',
        'description',
        'phone',
        'address',
        'logo',
        'status',
        'user_id',
    ];

    protected $allowFilter = [
        'name',
        'description',
        'phone',
        'address',
        'status',
        'user_id',
    ];

    //-----------------------------------------------------
    // Scopes para incluir relaciones dinámicamente
    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) {
            return $query;
        }

        $relations = explode(',', request('included'));
        $allowIncluded = collect($this->allowIncluded);

        foreach ($relations as $key => $relationship) {
            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }

        return $query->with($relations);
    }

    //-----------------------------------------------------
    // Scope para filtros dinámicos
    public function scopeFilter(Builder $query)
    {
        if (empty($this->allowFilter) || empty(request('filter'))) {
            return $query;
        }

        $filters = request('filter');
        $allowFilter = collect($this->allowFilter);

        foreach ($filters as $filter => $value) {
            if ($allowFilter->contains($filter)) {
                $query->where($filter, 'LIKE', '%' . $value . '%');
            }
        }

        return $query;
    }

    //-----------------------------------------------------
    // Scope para paginación o get simple
    public function scopeGetOrPaginate(Builder $query)
    {
        if (request('perPage')) {
            $perPage = intval(request('perPage'));

            if ($perPage) {
                return $query->paginate($perPage);
            }
        }

        return $query->get();
    }
}


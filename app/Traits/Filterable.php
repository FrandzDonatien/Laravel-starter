<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Filterable
{
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $key => $value) {
            if ($value === null || $value === '') continue;

            if (method_exists($this, 'filter' . ucfirst($key))) {
                $this->{'filter' . ucfirst($key)}($query, $value);
                continue;
            }

            if (in_array($key, $this->filterable ?? [])) {
                $query->where($key, $value);
                continue;
            }

            if ($key === 'search' && ! empty($this->searchable)) {
                $query->where(function (Builder $q) use ($value): void {
                    foreach ($this->searchable as $col) {
                        $q->orWhere($col, 'LIKE', "%{$value}%");
                    }
                });
            }

            if ($key === 'sort_by') {
                $dir = ($filters['sort_dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
                $query->orderBy($value, $dir);
            }
        }

        return $query;
    }
}

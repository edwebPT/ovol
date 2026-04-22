<?php

namespace App\Filters;
class ProductFilter
{
    public function apply($query, $filters)
    {
        if (!empty($filters['sku'])) {
            $query->where('sku', $filters['sku']);
        }

        if (!empty($filters['name'])) {
            $query->where('name', 'like', "%{$filters['name']}%");
        }

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (isset($filters['available'])) {
            $query->where('available', $filters['available']);
        }

        return $query;
    }
}

<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait CommonQueryScopes
{
    public function scopeFilterByStatus(Builder $q, ?string $status): Builder
    {
        return $status ? $q->where('status', $status) : $q;
    }

    public function scopeSearchByTitle(Builder $q, ?string $title): Builder
    {
        return $title ? $q->where('title','like',"%{$title}%") : $q;
    }
}

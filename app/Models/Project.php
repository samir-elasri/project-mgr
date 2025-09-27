<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use App\Traits\CommonQueryScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use CommonQueryScopes, HasFactory;

    protected $fillable = ['title','description','start_date','end_date','created_by'];

    public function user(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
    public function tasks(): HasMany { return $this->hasMany(Task::class); }
}

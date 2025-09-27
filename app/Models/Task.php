<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use App\Traits\CommonQueryScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use CommonQueryScopes, HasFactory;

    protected $fillable = ['title','description','status','due_date','project_id','assigned_to'];

    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function assignee(): BelongsTo { return $this->belongsTo(User::class,'assigned_to'); }
    public function comments(): HasMany { return $this->hasMany(Comment::class); }
}

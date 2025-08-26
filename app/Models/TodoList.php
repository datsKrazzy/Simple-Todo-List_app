<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TodoList extends Model
{
    use HasFactory, HasUuids; 

    protected $table = 'todo_lists';

    protected $fillable = [
        'title',
        'description',
        'is_completed',
        'user_id',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
    ];

    
    public $incrementing = false;
    protected $keyType = 'string';

    
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormTemplate extends Model
{
    protected $fillable = ['title','description','schema','created_by'];

    protected $casts = [
        'schema' => 'array',
    ];

    public function submissions()
    {
        return $this->hasMany(FormSubmission::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReglamentoConfirmation extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'reglamento_id', 'confirmed_at'];

    protected $casts = [
        'confirmed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reglamento()
    {
        return $this->belongsTo(Reglamento::class);
    }
}

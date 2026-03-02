<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reglamento extends Model
{
    use HasFactory;

    protected $fillable = ['titulo', 'pdf_path'];

    public function confirmations()
    {
        return $this->hasMany(ReglamentoConfirmation::class);
    }
}

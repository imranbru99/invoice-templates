<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceStencil extends Model
{
    protected $table = 'invoice_stencils';

    protected $fillable = ['name', 'default_note', 'taxed', 'currency'];

    protected $casts = ['taxed' => 'boolean'];
}

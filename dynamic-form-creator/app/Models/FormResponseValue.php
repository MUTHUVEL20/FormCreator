<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormResponseValue extends Model
{
    
    protected $fillable = ['response_id','field_id','value'];

    public function response () {

        return $this->belongsTo(FormResponse::class, 'response_id');
    }

     public function field()
    {
        return $this->belongsTo(FormField::class);
    }

}

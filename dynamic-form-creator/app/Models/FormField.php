<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    

    protected $fillable = ['form_id', 'label', 'type', 'required', 'placeholder', 'sort_order'];


     public function form () {

        return $this->belongsTo(Form::class);
     }

     public function options () {

        return $this->hasMany(FieldOption::class,'field_id');
     }

     public function value () {

      return $this->hasMany(FormResponseValue::class);
     }

}

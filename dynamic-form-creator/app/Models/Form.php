<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    
    protected $fillable = ['form_name'];


    protected static function boot() {

        parent::boot();


          static::deleting(function ($form) {
            // Get all field IDs
            $fieldIds = $form->fields->pluck('id');
            
            // Delete field options
            if ($fieldIds->isNotEmpty()) {
                \App\Models\FieldOption::whereIn('field_id', $fieldIds)->delete();
            }
            
            // Delete form fields
            $form->fields()->delete();
            
           
        });
    }


    public function fields () {

        return $this->hasMany(FormField::class)->orderBy('sort_order');
    }


    public function responses () {

        return $this->hasMany(FormResponse::class);
    }
}


// The boot() method is called when Laravel initializes the model. It's used to register model events - actions that happen automatically at certain points in the model's lifecycle.
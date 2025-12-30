<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Form;

use App\Models\FormResponse;

use App\Models\FormResponseValue;

class FormSubmissionController extends Controller
{
    
    public function index()
    {
        $forms = Form::all();
        return view('user.forms.index', compact('forms'));
    }


    public function show ($formId) {


        // WITH eager loading


        $form = Form::with(['fields.options'])->findOrFail($formId);

        return view('user.forms.show', compact('form'));


    }


    public function submit (Request $request,$formId) {


        $form = Form::with('fields')->findOrFail($formId);


        $rules = [];


        foreach($form->fields as $field) {

               if($field->required) {

                  $rules['field_'.$field->id] = 'required';
               }
        }

        $request->validate($rules);


        $responses = FormResponse::create([
                        'form_id' => $form->id,
                        'user_id'  => $request->user_identifier
                     ]);

         
       foreach($form->fields as $field) {

          $value = $request->input('field_'. $field->id);


          if(is_array($value)) {

              $value = implode(',', $value);
          }

           FormResponseValue::create([
                                       'response_id' => $responses->id,
                                       'field_id'  => $field->id,
                                       'value'    => $value
                                    
                                     ]);


            }


             return redirect()->route('user.forms.index')->with('success', 'Form submitted successfully!');


    }

}

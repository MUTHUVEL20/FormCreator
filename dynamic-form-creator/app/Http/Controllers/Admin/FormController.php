<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Form;

use App\Models\FormField;

use App\Models\FieldOption;

use App\Models\FormResponse;


use App\Models\FormResponseValue;



class FormController extends Controller
{
    //   public function index()
    // {
    //     $forms = Form::withCount('responses')->get();
    //     return view('admin.forms.index', compact('forms'));
    // }

      public function index()
    {
        // $forms = Form::withCount('responses')->get();

        $forms = Form::all();

        return view('admin.forms.index',compact('forms'));
    }

      public function create()
    {
        return view('admin.forms.create');
    }


    public function store (Request $request) {

           $request->validate([
                              'form_name' => 'required|string|max:255',
                              'fields'   => 'required|array|min:1',
                              'fields.*.label'  => 'required|string',
                              'fields.*.type' => 'required|string',
                              'fields.*.required' => 'boolean',
           ]);


           $form = Form::create([
                          'form_name' => $request->form_name
                     ]);


            foreach ($request-> fields as $index => $fieldData)   {


            $field  =  FormField::create([

                                    'form_id' => $form->id,
                                    'label'   => $fieldData['label'],
                                    'type'    =>  $fieldData['type'],
                                    'required' => $fieldData['required']?? false,
                                    'placeholder' => $fieldData['placeholder'],
                                    'sort_order'  => $index
                   ]);



                   if (in_array($fieldData['type'], ['dropdown','radio','checkbox'])) {

                     if (isset($fieldData['options']) && is_array($fieldData['options'])) {

                             foreach($fieldData['options'] as $option) {

                                 if(!empty($option)) {
                                   
                                  FieldOption::create([

                                        'field_id' => $field->id,
                                        'option_text' => $option

                                  ]);


                                 }

                             }



                     }



                   }


            }    
            
            return redirect()->route('admin.forms.index')->with('success','form created successfully');


    }


    public function destroy ($id) {
      

   


        $form = Form::findOrFail($id);

        $form->delete();

        return redirect()->route('admin.forms.index')->with('success','form deleted successfully');

    }



    public function responses ($formId)  {

        $form = Form::with('fields')->findOrFail($formId);


        $responses = FormResponse::where('form_id', $formId)->with([ 'values.field'])->latest()->get();


        return view('admin.forms.responses', compact('form','responses'));

    }



}

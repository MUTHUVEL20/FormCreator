@extends('layouts.app')

@section('title', 'Create New Form')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Create New Form</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.forms.store') }}" method="POST" id="createFormForm">
                    @csrf
                    
                    <!-- Form Name -->
                    <div class="mb-4">
                        <label for="form_name" class="form-label">Form Name *</label>
                        <input type="text" class="form-control @error('form_name') is-invalid @enderror" 
                               id="form_name" name="form_name" placeholder="e.g., Job Application Form" required>
                        @error('form_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <!-- Fields Section -->
                    <div class="mb-3">
                        <h5><i class="fas fa-list"></i> Form Fields</h5>
                        <p class="text-muted">Add fields to your form</p>
                    </div>

                    <div id="fieldsContainer"></div>

                    <button type="button" class="btn btn-secondary mb-4" onclick="addField()">
                        <i class="fas fa-plus"></i> Add Field
                    </button>

                    <hr>

                    <!-- Submit Button -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.forms.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Form
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>

 let fieldIndex = 0;

function addField () {

     const container = document.getElementById('fieldsContainer');


     const fieldHTML = `
                        <div class="card mb-3 field-item" id="field_${fieldIndex}">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <span><i class="fas fa-grip-vertical"></i> Field ${fieldIndex + 1}</span>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeField(${fieldIndex})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Field Label *</label>
                        <input type="text" class="form-control" name="fields[${fieldIndex}][label]" 
                               placeholder="e.g., Full Name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Field Type *</label>
                        <select class="form-select" name="fields[${fieldIndex}][type]" 
                                onchange="handleFieldTypeChange(${fieldIndex}, this.value)" required>
                            <option value="">Select Type</option>
                            <option value="text">Text</option>
                            <option value="textarea">Textarea</option>
                            <option value="number">Number</option>
                            <option value="date">Date</option>
                            <option value="dropdown">Dropdown</option>
                            <option value="radio">Radio</option>
                            <option value="checkbox">Checkbox</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Placeholder</label>
                        <input type="text" class="form-control" name="fields[${fieldIndex}][placeholder]" 
                               placeholder="Optional placeholder text">
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" 
                                   name="fields[${fieldIndex}][required]" value="1" id="required_${fieldIndex}">
                            <label class="form-check-label" for="required_${fieldIndex}">
                                Required Field
                            </label>
                        </div>
                    </div>
                </div>


                  <!-- Options Container (for dropdown/radio/checkbox) -->
                <div id="options_container_${fieldIndex}" style="display: none;">
                    <hr>
                    <label class="form-label">Options *</label>
                    <div id="options_${fieldIndex}">
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" name="fields[${fieldIndex}][options][]" 
                                   placeholder="Option 1">
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" 
                            onclick="addOption(${fieldIndex})">
                        <i class="fas fa-plus"></i> Add Option
                    </button>
                </div>
            </div>
        </div>
     
            `
           
            container.insertAdjacentHTML('beforeend', fieldHTML);

            fieldIndex++;
}


function removeField (index) {

const  field = document.getElementById(`field_${index}`);

   if(field && confirm('Remove the field?')) {

            field.remove();
   }

}


function handleFieldTypeChange (index,type) {

       const optionsContainer = document.getElementById(`options_container_${index}`);

       if(['dropdown', 'radio', 'checkbox'].includes(type)) {

          optionsContainer.style.display = 'block';
       }

       else {

        optionsContainer.style.display = 'none';
       }

}


function addOption (index) {

    const optionsDiv = document.getElementById(`options_${index}`);

    const optionCount  = optionsDiv.children.length + 1;

    const optionHtml = `
        <div class="input-group mb-2">
            <input type="text" class="form-control" name="fields[${index}][options][]" 
                   placeholder="Option ${optionCount}">
            <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;

    optionsDiv.insertAdjacentHTML('beforeend',optionHtml);


}

// Add first field on page load
document.addEventListener('DOMContentLoaded', function() {
    addField();
});


</script>
@endpush
@endsection
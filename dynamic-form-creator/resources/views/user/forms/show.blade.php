@extends('layouts.app')

@section('title', $form->form_name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-edit"></i> {{ $form->form_name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('user.forms.submit', $form->id) }}" method="POST">
                    @csrf

                    <!-- User Identifier -->
                    <div class="mb-4">
                        <label for="user_identifier" class="form-label">Your Name or Email *</label>
                        <input type="text" class="form-control" id="user_identifier" 
                               name="user_identifier" placeholder="Enter your name or email" required>
                    </div>

                    <hr>

                    <!-- Dynamic Fields -->
                    @foreach($form->fields as $field)
                        <div class="mb-4">
                            <label for="field_{{ $field->id }}" class="form-label">
                                {{ $field->label }}
                                @if($field->required)
                                    <span class="text-danger">*</span>
                                @endif
                            </label>

                            @if($field->type == 'text')
                                <input type="text" 
                                       class="form-control @error('field_' . $field->id) is-invalid @enderror" 
                                       id="field_{{ $field->id }}" 
                                       name="field_{{ $field->id }}"
                                       placeholder="{{ $field->placeholder }}"
                                       {{ $field->required ? 'required' : '' }}>

                            @elseif($field->type == 'textarea')
                                <textarea class="form-control @error('field_' . $field->id) is-invalid @enderror" 
                                          id="field_{{ $field->id }}" 
                                          name="field_{{ $field->id }}"
                                          rows="4"
                                          placeholder="{{ $field->placeholder }}"
                                          {{ $field->required ? 'required' : '' }}></textarea>

                            @elseif($field->type == 'number')
                                <input type="number" 
                                       class="form-control @error('field_' . $field->id) is-invalid @enderror" 
                                       id="field_{{ $field->id }}" 
                                       name="field_{{ $field->id }}"
                                       placeholder="{{ $field->placeholder }}"
                                       {{ $field->required ? 'required' : '' }}>

                            @elseif($field->type == 'date')
                                <input type="date" 
                                       class="form-control @error('field_' . $field->id) is-invalid @enderror" 
                                       id="field_{{ $field->id }}" 
                                       name="field_{{ $field->id }}"
                                       {{ $field->required ? 'required' : '' }}>

                            @elseif($field->type == 'dropdown')
                                <select class="form-select @error('field_' . $field->id) is-invalid @enderror" 
                                        id="field_{{ $field->id }}" 
                                        name="field_{{ $field->id }}"
                                        {{ $field->required ? 'required' : '' }}>
                                    <option value="">-- Select --</option>
                                    @foreach($field->options as $option)
                                        <option value="{{ $option->option_text }}">{{ $option->option_text }}</option>
                                    @endforeach
                                </select>

                            @elseif($field->type == 'radio')
                                @foreach($field->options as $option)
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="radio" 
                                               name="field_{{ $field->id }}" 
                                               id="field_{{ $field->id }}_{{ $option->id }}"
                                               value="{{ $option->option_text }}"
                                               {{ $field->required && $loop->first ? 'required' : '' }}>
                                        <label class="form-check-label" for="field_{{ $field->id }}_{{ $option->id }}">
                                            {{ $option->option_text }}
                                        </label>
                                    </div>
                                @endforeach

                            @elseif($field->type == 'checkbox')
                                @foreach($field->options as $option)
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               name="field_{{ $field->id }}[]" 
                                               id="field_{{ $field->id }}_{{ $option->id }}"
                                               value="{{ $option->option_text }}">
                                        <label class="form-check-label" for="field_{{ $field->id }}_{{ $option->id }}">
                                            {{ $option->option_text }}
                                        </label>
                                    </div>
                                @endforeach
                            @endif

                            @error('field_' . $field->id)
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach

                    <hr>

                    <!-- Submit Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('user.forms.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Forms
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-paper-plane"></i> Submit Form
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
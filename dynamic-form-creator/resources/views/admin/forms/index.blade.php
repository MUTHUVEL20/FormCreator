@extends('layouts.app')

@section('title', 'Admin - Manage Forms')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-cogs"></i> Manage Forms</h2>
            <a href="{{ route('admin.forms.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create New Form
            </a>
        </div>
    </div>
</div>

<div class="row">
   @forelse ($forms as $form)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-file-alt text-primary"></i> {{ $form->form_name }}
                    </h5>
                    <p class="card-text text-muted">
                        <small>
                            <i class="fas fa-calendar"></i> Created: {{ $form->created_at ->format('M d, Y')}}
                        </small>
                    </p>
                    <div class="alert alert-info">
                        <i class="fas fa-paper-plane"></i> 
                        <strong></strong> submissions
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('admin.forms.responses' , $form->id) }}" class="btn btn-sm btn-success">
                        <i class="fas fa-eye"></i> View Responses
                    </a>
                    <form action="{{ route('admin.forms.destroy', $form->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this form?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
           @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> No forms created yet. Create your first form!
            </div>
        </div>
       @endforelse
</div>
@endsection
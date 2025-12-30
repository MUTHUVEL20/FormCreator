@extends('layouts.app')

@section('title', 'Available Forms')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h2><i class="fas fa-list-alt"></i> Available Forms</h2>
        <p class="text-muted">Select a form to fill out</p>
    </div>
</div>

<div class="row">
    @forelse($forms as $form)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-file-alt fa-3x text-primary"></i>
                    </div>
                    <h5 class="card-title text-center">{{ $form->form_name }}</h5>
                    <p class="card-text text-muted text-center">
                        <small>
                            <i class="fas fa-calendar"></i> 
                            Created {{ $form->created_at->diffForHumans() }}
                        </small>
                    </p>
                </div>
                <div class="card-footer bg-white text-center">
                    <a href="{{ route('user.forms.show', $form->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Fill Form
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle"></i> 
                No forms available at the moment. Please check back later.
            </div>
        </div>
    @endforelse
</div>
@endsection
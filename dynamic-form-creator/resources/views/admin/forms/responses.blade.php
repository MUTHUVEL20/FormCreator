@extends('layouts.app')

@section('title', 'Form Responses')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2><i class="fas fa-paper-plane"></i> Responses for "{{ $form->form_name }}"</h2>
                <p class="text-muted">Total Submissions: {{ $responses->count() }}</p>
            </div>
            <a href="{{ route('admin.forms.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Forms
            </a>
        </div>
    </div>
</div>

@if($responses->isEmpty())
    <div class="alert alert-info text-center">
        <i class="fas fa-info-circle"></i> No submissions yet for this form.
    </div>
@else
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>User ID</th>
                            <th>Submitted At</th>
                            <th>Preview</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($responses as $response)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <i class="fas fa-user"></i> {{ $response->user_id }}
                                </td>
                                <td>
                                    <i class="fas fa-clock"></i> 
                                    {{ $response->created_at->format('M d, Y h:i A') }}
                                </td>
                                <td>
                                    @php
                                        $firstValue = $response->values->first();
                                    @endphp
                                    @if($firstValue)
                                        <small class="text-muted">
                                            {{ Str::limit($firstValue->value, 30) }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#responseModal{{ $response->id }}">
                                        <i class="fas fa-eye"></i> View Details
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal for each response -->
                            <div class="modal fade" id="responseModal{{ $response->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title">
                                                <i class="fas fa-file-alt"></i> Response Details
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" 
                                                    data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <strong>Submitted by:</strong> {{ $response->user_id }}<br>
                                                <strong>Date:</strong> {{ $response->created_at->format('F d, Y h:i A') }}
                                            </div>
                                            <hr>
                                            <table class="table table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th width="40%">Field Name</th>
                                                        <th>Value</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($response->values as $value)
                                                        <tr>
                                                            <td><strong>{{ $value->field->label }}</strong></td>
                                                            <td>{{ $value->value ?: '(No value)' }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                Close
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Contact Details</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3"><strong>Name:</strong></div>
                    <div class="col-md-9">{{ $contact->name }}</div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-3"><strong>Phone:</strong></div>
                    <div class="col-md-9">{{ $contact->phone }}</div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-3"><strong>Created:</strong></div>
                    <div class="col-md-9">{{ $contact->created_at->format('F d, Y \a\t h:i A') }}</div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-3"><strong>Updated:</strong></div>
                    <div class="col-md-9">{{ $contact->updated_at->format('F d, Y \a\t h:i A') }}</div>
                </div>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
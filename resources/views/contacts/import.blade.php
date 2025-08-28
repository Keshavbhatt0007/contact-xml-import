@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Import Contacts from XML</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('contacts.process-import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="xml_file" class="form-label">Select XML File</label>
                        <input type="file" class="form-control @error('xml_file') is-invalid @enderror" 
                               id="xml_file" name="xml_file" accept=".xml" required>
                        @error('xml_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Maximum file size: 2MB. Only XML files are allowed.</div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Back</a>
                        <button type="submit" class="btn btn-success">Import Contacts</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
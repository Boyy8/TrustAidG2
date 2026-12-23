@php
    $roleKey = ["Student"=>"student","PETAKOM Mart"=>"petakom","TD HEPA"=>"tdhepa","Admin"=>"admin"][auth()->user()->role->roleName ?? ""] ?? "admin";
@endphp
@extends("layouts.sidenav")
@section('title', 'TrustAid | Upload Student Data')
@section('role', 'admin')
@section('header', 'Upload Student Data')
@section('content')
    @include('UserManagement._alerts')
    @if (session('result'))
        @php $r = session('result'); @endphp
        <div class="alert alert-success border-0 rounded-4 shadow-sm">
            {{ $r['created'] }} student(s) saved.
            <a class="fw-bold" href="{{ route('students.notify') }}">Next: identify eligible students &amp; send emails →</a>
        </div>
        @if (count($r['skipped']))
            <div class="alert alert-warning border-0 rounded-4 shadow-sm">
                <strong>Skipped:</strong>
                @foreach ($r['skipped'] as $s) <div>• {{ $s }}</div> @endforeach
            </div>
        @endif
    @endif

    <div class="trust-card trust-card-accent" style="max-width: 720px">
        <div class="trust-card-header"><span><i class="bi bi-upload me-2"></i>Upload CSV</span></div>
        <form method="POST" action="{{ route('students.import.store') }}" enctype="multipart/form-data" class="p-4">
            @csrf
            <p class="text-muted small mb-3">
                Header row required: <code>name,email,matric,phone,family_income,financial_aid</code><br>
                In Excel use File → Save As → CSV. Students are saved first; you then choose who is eligible and send the activation emails.
            </p>
            <input type="file" name="file" accept=".csv,.txt" class="form-control mb-3" required>
            <button class="btn btn-role" type="submit">Upload Students</button>
        </form>
    </div>
@endsection
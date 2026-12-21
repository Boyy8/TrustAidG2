@extends('UserManagement.authlayout')
@section('title', 'TrustAid | Upload Student Data')
@section('content')
    <h2>Upload Student Data</h2>
    <p class="sub">
        Upload a CSV with this header row:<br>
        <code>name,email,matric,phone,family_income,financial_aid</code><br>
        (Excel: File → Save As → CSV.) Students are saved first; you then choose who is eligible and send the activation emails.
    </p>

    @if (session('result'))
        @php $r = session('result'); @endphp
        <div class="alert ok">{{ $r['created'] }} student(s) saved. Next: <a href="{{ route('students.notify') }}" style="color:#14573f;font-weight:700">identify eligible students &amp; send emails →</a></div>
        @if (count($r['skipped']))
            <div class="alert err">
                Skipped:<br>
                @foreach ($r['skipped'] as $s) • {{ $s }}<br> @endforeach
            </div>
        @endif
    @endif

    <form method="POST" action="{{ route('students.import.store') }}" enctype="multipart/form-data">
        @csrf
        <label for="file">CSV File</label>
        <input type="file" id="file" name="file" accept=".csv,.txt" required>
        <button class="btn" type="submit">Upload Students</button>
    </form>
    <a class="link" href="{{ route('module1.hub') }}">← Back to Module 1</a>
@endsection
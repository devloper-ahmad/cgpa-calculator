@extends('layouts.public')

@section('title', strtoupper($student->registration_no).' — Transcript')

@section('content')
    @include('transcript.partials.body')
@endsection

@push('scripts')
    @include('transcript.partials.modal-script')
@endpush

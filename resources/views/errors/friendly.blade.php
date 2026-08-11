@extends('errors::minimal')
@section('title', 'PayFlow needs your attention')
@section('code', $status)
@section('message')
    {{ $message }}
    @if($reference)<br><small>Support reference: {{ $reference }}</small>@endif
@endsection

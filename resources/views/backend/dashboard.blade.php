@extends('layouts.backend')

@section('title', 'Dashboard')

@section('content')
  <h1>Dashboard</h1>
  <p>Hello, {{ trim(auth()->user()->name) }}.</p>
@endsection

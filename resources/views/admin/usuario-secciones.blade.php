@extends('layouts.admin')
@section('content')
    @livewire('admin-usuario-secciones', ['userId' => $user->id])
@endsection
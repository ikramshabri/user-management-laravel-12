@extends('layouts.app') @section('content')<h1>Tambah User</h1><form method="POST" action="{{ route('users.store') }}">@csrf @include('users._form', ['submit' => 'Simpan'])</form>@endsection

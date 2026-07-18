@extends('layouts.app')

@section('title', 'Tambah Member')
@section('page-title', 'Tambah Member')
@section('breadcrumb', 'Member / Tambah')

@section('content')
    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
        <form method="POST" action="{{ route('member.store') }}" enctype="multipart/form-data">
            @csrf
            @include('member._form')
        </form>
    </div>
@endsection

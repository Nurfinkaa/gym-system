@extends('layouts.app')

@section('title', 'Edit Member')
@section('page-title', 'Edit Member')
@section('breadcrumb', 'Member / Edit')

@section('content')
    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
        <form method="POST" action="{{ route('member.update', $member) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('member._form')
        </form>
    </div>
@endsection

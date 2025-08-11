{{-- @extends('layouts.app')

@section('page-title')
    @include('servermanager::provider.ajax.show')
@endsection

@section('content')
    @include('servermanager::provider.ajax.show')
@endsection --}}


@extends('layouts.app')


@section('content')

    <div class="content-wrapper">
    {{-- <div class="project-wrapper border-top-0 d-lg-flex"> --}}
        @include($view)
    </div>

@endsection

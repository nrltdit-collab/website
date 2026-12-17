@extends('layouts.frontend')
@php($p = 'ind_transportation'; $rel1 = 'restaurants'; $rel2 = 'construction'; $rel3 = 'healthcare'; $rel4 = 'retail')
@section('title', \App\Models\Setting::value($p . '_meta_title'))
@section('description', \App\Models\Setting::value($p . '_meta_desc'))
@section('canonical', url()->current())
@section('content')
@include('frontend.partials.industry-template')
@endsection

@extends('layouts.frontend')
@php($p = 'ind_healthcare'; $rel1 = 'restaurants'; $rel2 = 'construction'; $rel3 = 'retail'; $rel4 = 'transportation')
@section('title', \App\Models\Setting::value($p . '_meta_title'))
@section('description', \App\Models\Setting::value($p . '_meta_desc'))
@section('canonical', url()->current())
@section('content')
@include('frontend.partials.industry-template')
@endsection

@extends('layouts.frontend')
@php($p = 'fo_merchant_cash_advance'; $rel1 = 'working_capital_loan'; $relName1 = 'Working Capital Loan'; $rel2 = 'business_line_of_credit'; $relName2 = 'Business Line of Credit'; $rel3 = 'equipment_financing'; $relName3 = 'Equipment Financing')
@section('title', \App\Models\Setting::value($p . '_meta_title'))
@section('description', \App\Models\Setting::value($p . '_meta_desc'))
@section('canonical', url()->current())
@section('content')
@include('frontend.partials.funding-template')
@endsection

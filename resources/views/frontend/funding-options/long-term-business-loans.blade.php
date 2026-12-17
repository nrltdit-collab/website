@extends('layouts.frontend')
@php($p = 'fo_long_term_business_loans'; $rel1 = 'working_capital_loan'; $relName1 = 'Working Capital Loan'; $rel2 = 'merchant_cash_advance'; $relName2 = 'Merchant Cash Advance'; $rel3 = 'business_line_of_credit'; $relName3 = 'Business Line of Credit')
@section('title', \App\Models\Setting::value($p . '_meta_title'))
@section('description', \App\Models\Setting::value($p . '_meta_desc'))
@section('canonical', url()->current())
@section('content')
@include('frontend.partials.funding-template')
@endsection

@extends('layouts.frontend')
@section('title', '500 — Something went wrong | Trust Bridge Funding')
@section('description', 'We hit an unexpected issue while loading this page. Your information has not been submitted from this screen.')
@section('content')
<main class="relative isolate flex-1 overflow-hidden bg-white">
  <div class="absolute inset-0 -z-10 hero-mesh opacity-80"></div>
  <div class="absolute inset-0 -z-10 grid-subtle opacity-60"></div>
  <section class="mx-auto flex min-h-[68vh] max-w-[1440px] items-center px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
    <div class="mx-auto w-full max-w-3xl text-center">
      <div class="mx-auto mb-8 flex h-24 w-24 items-center justify-center rounded-[2rem] border border-blue-100 bg-white shadow-xl shadow-navy-950/10 sm:h-28 sm:w-28">
        <svg class="h-12 w-12 text-royal-600 sm:h-14 sm:w-14" viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M7 36h34M11 36V23a13 13 0 0 1 26 0v13M18 36V25a6 6 0 0 1 12 0v11" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="24" cy="12" r="2" fill="currentColor"/></svg>
      </div>
      <p class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white/90 px-4 py-2 text-xs font-extrabold uppercase tracking-[.18em] text-royal-700 shadow-sm"><i data-lucide="triangle-alert" class="h-4 w-4"></i> Trust Bridge Funding · 500</p>
      <h1 class="mt-6 font-display text-4xl font-extrabold tracking-tight text-navy-950 sm:text-6xl">Something went wrong</h1>
      <p class="seo-summary mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg">We hit an unexpected issue while loading this page. Your information has not been submitted from this screen.</p>
      <div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row">
        <a href="{{ route('frontend.home') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-royal-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-royal-600/20 transition hover:bg-royal-700"><i data-lucide="house" class="h-4 w-4"></i>Return to safety</a>
        <a href="{{ route('frontend.contact') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-navy-950 transition hover:border-royal-300 hover:bg-sky-50"><i data-lucide="message-circle" class="h-4 w-4"></i>Contact our team</a>
      </div>
      <div class="mx-auto mt-12 flex max-w-xl items-center justify-center gap-3 rounded-2xl border border-slate-200/80 bg-white/80 p-4 text-left shadow-sm sm:p-5"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-royal-600"><i data-lucide="shield-check" class="h-5 w-5"></i></span><p class="text-xs leading-5 text-slate-500 sm:text-sm">Need help with a funding review? <a href="{{ route('frontend.contact') }}" class="font-bold text-royal-700 underline decoration-royal-200 underline-offset-4 hover:text-royal-800">Talk with our team</a>.</p></div>
    </div>
  </section>
</main>
@endsection

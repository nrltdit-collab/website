@extends('layouts.frontend')
@section('title', \App\Models\Setting::value('page_estimator_meta_title'))
@section('description', \App\Models\Setting::value('page_estimator_meta_desc'))
@section('canonical', url('estimator'))
@section('content')
@php($pageFaqs = collect([['q' => (string) \App\Models\Setting::value('page_estimator_faq_q1'), 'a' => (string) \App\Models\Setting::value('page_estimator_faq_a1')], ['q' => (string) \App\Models\Setting::value('page_estimator_faq_q2'), 'a' => (string) \App\Models\Setting::value('page_estimator_faq_a2')], ['q' => (string) \App\Models\Setting::value('page_estimator_faq_q3'), 'a' => (string) \App\Models\Setting::value('page_estimator_faq_a3')]])->filter(fn ($f) => trim($f['q']) !== '')->values()->all())
<script>window.TBF_FAQS = @json($pageFaqs);</script>
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn ($item) => ['@type'=>'Question','name'=>$item['q'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$item['a']]], $pageFaqs)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!}</script>

    <!-- Estimator Hero -->
    <section class="hero-mesh grid-subtle relative overflow-hidden pt-10 pb-14 sm:pt-14 sm:pb-16 border-b border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl hero-animate">
          <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 mb-5 flex-wrap"><a href="{{ route('frontend.home') }}" class="hover:text-royal-600 transition">{{ \App\Models\Setting::value('page_estimator_s002') }}</a><i data-lucide="{{ \App\Models\Setting::value('page_estimator_s003') }}" class="w-3.5 h-3.5 text-slate-300"></i><span class="text-navy-950 font-semibold">{{ \App\Models\Setting::value('page_estimator_s004') }}</span></nav>
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-blue-200/80 shadow-xs mb-6">
            <span class="w-2 h-2 rounded-full bg-royal-600"></span>
            <span class="text-[11px] sm:text-xs font-bold tracking-wide text-navy-900 uppercase">{{ \App\Models\Setting::value('page_estimator_s005') }}</span>
          </div>
          <h1 class="font-display font-extrabold text-3xl sm:text-5xl text-navy-950 tracking-tight leading-[1.12]">
            {{ \App\Models\Setting::value('page_estimator_s006') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal-700 to-royal-500">{{ \App\Models\Setting::value('page_estimator_s007') }}</span>
          </h1>
          <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed">
            {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_estimator_s008')) !!}
          </p>
        </div>
      </div>
    </section>
<section class="py-9 sm:py-12 bg-white border-b border-slate-100"><div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8"><div class="grid md:grid-cols-12 gap-0 overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 shadow-sm items-stretch"><div class="md:col-span-5 min-h-[220px] sm:min-h-[280px]"><img src="{{ asset(\App\Models\Setting::value('page_estimator_s001')) }}" alt="{{ \App\Models\Setting::value('page_estimator_s009') }}" loading="lazy" class="w-full h-full min-h-[220px] sm:min-h-[280px] object-cover"></div><div class="md:col-span-7 p-6 sm:p-9 lg:p-12 flex flex-col justify-center"><span class="text-[11px] font-bold uppercase tracking-[.18em] text-royal-600">{{ \App\Models\Setting::value('page_estimator_s010') }}</span><h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy-950 mt-3">{{ \App\Models\Setting::value('page_estimator_s011') }}</h2><p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl">{{ \App\Models\Setting::value('page_estimator_s012') }}</p><a href="{{ route('frontend.about') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700">{{ \App\Models\Setting::value('page_estimator_s013') }} <i data-lucide="{{ \App\Models\Setting::value('page_estimator_s014') }}" class="w-4 h-4"></i></a></div></div></div></section>


    <!-- Rate-Free Funding Capacity & Eligibility Estimator -->
    <section id="calculator" class="py-16 sm:py-20 lg:py-28 bg-slate-50 border-y border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
          <div class="lg:col-span-5 reveal-up">
            <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value('page_estimator_s015') }}</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
              {{ \App\Models\Setting::value('page_estimator_s016') }}
            </h2>
            <p class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">
              {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_estimator_s017')) !!}
            </p>
            <div class="mt-6 p-4 rounded-2xl bg-white border border-slate-200 flex items-start gap-3.5">
              <i data-lucide="{{ \App\Models\Setting::value('page_estimator_s018') }}" class="w-5 h-5 text-royal-600 shrink-0 mt-0.5"></i>
              <p class="text-xs text-slate-600 leading-relaxed">
                <strong>{{ \App\Models\Setting::value('page_estimator_s019') }}</strong> {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_estimator_s020')) !!}
              </p>
            </div>
          </div>

          <div class="lg:col-span-7 reveal-up">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-lg p-5 sm:p-9">
              <div class="space-y-6">
                <!-- Monthly Revenue Slider -->
                <div>
                  <div class="flex justify-between items-baseline mb-2">
                    <label for="f-monthly-rev" class="text-xs sm:text-sm font-bold text-navy-950">{{ \App\Models\Setting::value('page_estimator_s021') }}</label>
                    <span class="font-display font-extrabold text-lg sm:text-xl text-royal-600" x-text="'$' + Number(estimator.monthlyRev).toLocaleString()"></span>
                  </div>
                  <input id="f-monthly-rev" type="range" min="15000" max="400000" step="5000" x-model.number="estimator.monthlyRev" class="w-full tbf-slider my-2" />
                  <div class="flex justify-between text-[11px] text-slate-500 mt-1">
                    <span>{{ \App\Models\Setting::value('page_estimator_s022') }}</span>
                    <span>{{ \App\Models\Setting::value('page_estimator_s023') }}</span>
                    <span>{{ \App\Models\Setting::value('page_estimator_s024') }}</span>
                  </div>
                </div>

                <!-- Time in Business Slider -->
                <div>
                  <div class="flex justify-between items-baseline mb-2">
                    <label for="f-time-in-biz" class="text-xs sm:text-sm font-bold text-navy-950">{{ \App\Models\Setting::value('page_estimator_s025') }}</label>
                    <span class="font-display font-extrabold text-lg sm:text-xl text-navy-950" x-text="estimator.timeInBiz >= 60 ? '5+ Years' : estimator.timeInBiz + ' Months'"></span>
                  </div>
                  <input id="f-time-in-biz" type="range" min="6" max="60" step="3" x-model.number="estimator.timeInBiz" class="w-full tbf-slider my-2" />
                  <div class="flex justify-between text-[11px] text-slate-500 mt-1">
                    <span>{{ \App\Models\Setting::value('page_estimator_s026') }}</span>
                    <span>{{ \App\Models\Setting::value('page_estimator_s027') }}</span>
                    <span>{{ \App\Models\Setting::value('page_estimator_s028') }}</span>
                  </div>
                </div>

                <!-- Primary Use of Capital -->
                <div>
                  <label class="block text-xs sm:text-sm font-bold text-navy-950 mb-2">{{ \App\Models\Setting::value('page_estimator_s029') }}</label>
                  <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <button type="button" x-on:click="estimator.useOfFunds = 'Expansion'" :class="estimator.useOfFunds === 'Expansion' ? 'bg-navy-950 text-white border-navy-950' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'" class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer">{{ \App\Models\Setting::value('page_estimator_s030') }}</button>
                    <button type="button" x-on:click="estimator.useOfFunds = 'Inventory'" :class="estimator.useOfFunds === 'Inventory' ? 'bg-navy-950 text-white border-navy-950' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'" class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer">{{ \App\Models\Setting::value('page_estimator_s031') }}</button>
                    <button type="button" x-on:click="estimator.useOfFunds = 'Equipment'" :class="estimator.useOfFunds === 'Equipment' ? 'bg-navy-950 text-white border-navy-950' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'" class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer">{{ \App\Models\Setting::value('page_estimator_s032') }}</button>
                    <button type="button" x-on:click="estimator.useOfFunds = 'Cash Flow'" :class="estimator.useOfFunds === 'Cash Flow' ? 'bg-navy-950 text-white border-navy-950' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'" class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer">{{ \App\Models\Setting::value('page_estimator_s033') }}</button>
                  </div>
                </div>
              </div>

              <!-- Capacity Result Card (Strictly NO Rates) -->
              <div class="mt-8 rounded-2xl bg-gradient-to-br from-navy-950 via-navy-900 to-royal-700 p-5 sm:p-6 text-white">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-white/15">
                  <div>
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-blue-300">{{ \App\Models\Setting::value('page_estimator_s034') }}</span>
                    <div class="font-display font-extrabold text-2xl sm:text-4xl mt-1">
                      <span x-text="'$' + estimatorMinCap.toLocaleString()"></span>
                      <span class="text-blue-300 font-normal mx-1">–</span>
                      <span x-text="'$' + estimatorMaxCap.toLocaleString()"></span>
                    </div>
                  </div>
                  <button type="button" x-on:click="scrollToForm()" class="px-5 py-3 rounded-xl bg-white text-navy-950 hover:bg-blue-50 font-display font-bold text-xs sm:text-sm text-center transition shrink-0 cursor-pointer">
                    {{ \App\Models\Setting::value('page_estimator_s035') }}
                  </button>
                </div>
                <div class="mt-4 grid sm:grid-cols-2 gap-3 text-xs">
                  <div class="flex items-start gap-2 text-blue-100">
                    <i data-lucide="{{ \App\Models\Setting::value('page_estimator_s036') }}" class="w-4 h-4 text-blue-300 shrink-0 mt-0.5"></i>
                    <span><strong>{{ \App\Models\Setting::value('page_estimator_s037') }}</strong> <span x-text="estimatorDocsNeeded"></span></span>
                  </div>
                  <div class="flex items-start gap-2 text-blue-100">
                    <i data-lucide="{{ \App\Models\Setting::value('page_estimator_s038') }}" class="w-4 h-4 text-blue-300 shrink-0 mt-0.5"></i>
                    <span><strong>{{ \App\Models\Setting::value('page_estimator_s039') }}</strong> {{ \App\Models\Setting::value('page_estimator_s040') }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- How the Model Works -->
    <section class="py-16 sm:py-20 bg-white border-b border-slate-100">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center mb-12 reveal-up">
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value('page_estimator_s041') }}</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            {{ \App\Models\Setting::value('page_estimator_s042') }}
          </h2>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
          <div class="reveal-up rounded-2xl bg-slate-50 border border-slate-200/80 p-7">
            <span class="w-10 h-10 rounded-xl bg-navy-950 text-white font-display font-extrabold text-sm flex items-center justify-center mb-5">01</span>
            <h3 class="font-display font-bold text-lg text-navy-950">{{ \App\Models\Setting::value('page_estimator_s043') }}</h3>
            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">{!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_estimator_s044')) !!}</p>
          </div>
          <div class="reveal-up rounded-2xl bg-slate-50 border border-slate-200/80 p-7">
            <span class="w-10 h-10 rounded-xl bg-royal-600 text-white font-display font-extrabold text-sm flex items-center justify-center mb-5">02</span>
            <h3 class="font-display font-bold text-lg text-navy-950">{{ \App\Models\Setting::value('page_estimator_s045') }}</h3>
            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">{{ \App\Models\Setting::value('page_estimator_s046') }}</p>
          </div>
          <div class="reveal-up rounded-2xl bg-slate-50 border border-slate-200/80 p-7">
            <span class="w-10 h-10 rounded-xl bg-royal-500 text-white font-display font-extrabold text-sm flex items-center justify-center mb-5">03</span>
            <h3 class="font-display font-bold text-lg text-navy-950">{{ \App\Models\Setting::value('page_estimator_s047') }}</h3>
            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">{!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_estimator_s048')) !!}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Interactive Accordion FAQ -->
    <section class="py-16 sm:py-20 lg:py-28 bg-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal-up">
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value('page_estimator_s049') }}</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            {{ \App\Models\Setting::value('page_estimator_s050') }}
          </h2>
        </div>

        <div class="space-y-3.5 reveal-up">
          <template x-for="(faq, idx) in faqs" :key="idx">
            <div class="rounded-2xl border border-slate-200 overflow-hidden">
              <button
                type="button"
                x-on:click="activeFaq = activeFaq === idx ? null : idx"
                class="w-full flex items-center justify-between gap-4 p-5 sm:p-6 text-left bg-white hover:bg-slate-50/70 transition cursor-pointer"
              >
                <span class="font-display font-bold text-sm sm:text-base text-navy-950" x-text="faq.q"></span>
                <i data-lucide="{{ \App\Models\Setting::value('page_estimator_s051') }}" class="w-5 h-5 text-royal-600 shrink-0 transition-transform duration-200" :class="activeFaq === idx ? 'rotate-180' : ''"></i>
              </button>
              <div x-show="activeFaq === idx" x-collapse class="px-5 sm:px-6 pb-6 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-4" x-text="faq.a"></div>
            </div>
          </template>
        </div>
      </div>
    </section>

    <!-- Priority Offers CTA Band -->
    <section class="py-14 sm:py-16 bg-slate-50 border-y border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 reveal-up">
        <div class="rounded-3xl bg-gradient-to-r from-navy-950 via-navy-900 to-royal-700 p-7 sm:p-12 text-white flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 shadow-xl">
          <div class="max-w-2xl">
            <span class="inline-block px-3 py-1 rounded-full bg-blue-500/25 border border-blue-400/30 text-blue-200 text-xs font-bold uppercase tracking-wider mb-4">
              {{ \App\Models\Setting::value('page_estimator_s052') }}
            </span>
            <h2 class="font-display font-extrabold text-2xl sm:text-3xl tracking-tight">
              {{ \App\Models\Setting::value('page_estimator_s053') }}
            </h2>
            <p class="mt-3 text-sm sm:text-base text-slate-300 leading-relaxed">
              {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_estimator_s054')) !!}
            </p>
          </div>
          <div class="flex flex-col sm:flex-row gap-3.5 shrink-0 w-full lg:w-auto">
            <button type="button" x-on:click="scrollToForm()" class="px-6 py-3.5 rounded-xl bg-white text-navy-950 hover:bg-blue-50 font-display font-bold text-sm text-center transition cursor-pointer">
              {{ \App\Models\Setting::value('page_estimator_s055') }}
            </button>
            <a href="tel:8445018662" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-white font-display font-bold text-sm text-center transition">
              {{ \App\Models\Setting::value('page_estimator_s056') }}
            </a>
          </div>
        </div>
      </div>
    </section>


@endsection

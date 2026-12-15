@extends('layouts.frontend')
@section('title', 'Funding Capacity Estimator | Trust Bridge Funding')
@section('description', 'Estimate your business borrowing capacity from monthly revenue and time in business. Cash-flow based ranges with no generic rates — get a tailored offer in ~2 hours.')
@section('canonical', url('estimator'))
@section('content')
@php($pageFaqs = json_decode('[{"q":"How does the estimator calculate my range?","a":"The estimator uses a cash-flow model based on your monthly gross deposits and time in business. It produces a preliminary range — your final offer is tailored by an underwriter reviewing your actual bank statements."},{"q":"Why doesn\'t the estimator show rates or APRs?","a":"Because every business has unique deposit frequency, seasonality, and margins. We provide tailored written offers instead of generic estimates that rarely match reality."},{"q":"How accurate is the estimate?","a":"It\'s a directional guide. Completing the 60-second check gives you a precise, underwritten range within about 2 business hours."}]', true))
<script>window.TBF_FAQS = @json($pageFaqs);</script>
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn ($item) => ['@type'=>'Question','name'=>$item['q'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$item['a']]], $pageFaqs)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!}</script>

    <!-- Estimator Hero -->
    <section class="hero-mesh grid-subtle relative overflow-hidden pt-10 pb-14 sm:pt-14 sm:pb-16 border-b border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl hero-animate">
          <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 mb-5 flex-wrap"><a href="{{ route('frontend.home') }}" class="hover:text-royal-600 transition">Home</a><i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-300"></i><span class="text-navy-950 font-semibold">Estimator</span></nav>
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-blue-200/80 shadow-xs mb-6">
            <span class="w-2 h-2 rounded-full bg-royal-600"></span>
            <span class="text-[11px] sm:text-xs font-bold tracking-wide text-navy-900 uppercase">Cash-Flow Underwriting Model</span>
          </div>
          <h1 class="font-display font-extrabold text-3xl sm:text-5xl text-navy-950 tracking-tight leading-[1.12]">
            Estimate Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal-700 to-royal-500">Borrowing Capacity</span>
          </h1>
          <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed">
            Adjust the sliders below to preview your estimated funding range. Unlike traditional banks that rely on rigid credit formulas, we evaluate your gross monthly deposits and operational momentum — with zero generic rates guessed upfront.
          </p>
        </div>
      </div>
    </section>
<section class="py-9 sm:py-12 bg-white border-b border-slate-100"><div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8"><div class="grid md:grid-cols-12 gap-0 overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 shadow-sm items-stretch"><div class="md:col-span-5 min-h-[220px] sm:min-h-[280px]"><img src="{{ asset('images/blog-cashflow-planning.jpg') }}" alt="A small-business owner planning cash flow" loading="lazy" class="w-full h-full min-h-[220px] sm:min-h-[280px] object-cover"></div><div class="md:col-span-7 p-6 sm:p-9 lg:p-12 flex flex-col justify-center"><span class="text-[11px] font-bold uppercase tracking-[.18em] text-royal-600">Business owners, at work</span><h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy-950 mt-3">A small-business owner planning cash flow</h2><p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl">Use a directional estimate as a starting point, then review your real business needs with a specialist.</p><a href="{{ route('frontend.about') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700">How we work <i data-lucide="arrow-right" class="w-4 h-4"></i></a></div></div></div></section>


    <!-- Rate-Free Funding Capacity & Eligibility Estimator -->
    <section id="calculator" class="py-16 sm:py-20 lg:py-28 bg-slate-50 border-y border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
          <div class="lg:col-span-5 reveal-up">
            <span class="text-xs font-bold uppercase tracking-widest text-royal-600">Cash-Flow Underwriting Model</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
              Estimate Your Business Borrowing Capacity
            </h2>
            <p class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">
              Unlike traditional banks that rely solely on rigid credit formulas, we evaluate your gross monthly deposits and operational momentum. Adjust your figures to preview your estimated funding range—with zero generic rates guessed upfront.
            </p>
            <div class="mt-6 p-4 rounded-2xl bg-white border border-slate-200 flex items-start gap-3.5">
              <i data-lucide="info" class="w-5 h-5 text-royal-600 shrink-0 mt-0.5"></i>
              <p class="text-xs text-slate-600 leading-relaxed">
                <strong>Why don't we post generic rates?</strong> Every business has unique deposit frequency, seasonality, and industry margins. Our underwriters review your actual cash flow so you receive a tailored offer rather than an inflated advertised estimate.
              </p>
            </div>
          </div>

          <div class="lg:col-span-7 reveal-up">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-lg p-5 sm:p-9">
              <div class="space-y-6">
                <!-- Monthly Revenue Slider -->
                <div>
                  <div class="flex justify-between items-baseline mb-2">
                    <label class="text-xs sm:text-sm font-bold text-navy-950">Average Monthly Gross Revenue</label>
                    <span class="font-display font-extrabold text-lg sm:text-xl text-royal-600" x-text="'$' + Number(estimator.monthlyRev).toLocaleString()"></span>
                  </div>
                  <input type="range" min="15000" max="400000" step="5000" x-model.number="estimator.monthlyRev" class="w-full tbf-slider my-2" />
                  <div class="flex justify-between text-[11px] text-slate-400 mt-1">
                    <span>$15,000/mo</span>
                    <span>$200,000/mo</span>
                    <span>$400,000+/mo</span>
                  </div>
                </div>

                <!-- Time in Business Slider -->
                <div>
                  <div class="flex justify-between items-baseline mb-2">
                    <label class="text-xs sm:text-sm font-bold text-navy-950">Time in Business</label>
                    <span class="font-display font-extrabold text-lg sm:text-xl text-navy-950" x-text="estimator.timeInBiz >= 60 ? '5+ Years' : estimator.timeInBiz + ' Months'"></span>
                  </div>
                  <input type="range" min="6" max="60" step="3" x-model.number="estimator.timeInBiz" class="w-full tbf-slider my-2" />
                  <div class="flex justify-between text-[11px] text-slate-400 mt-1">
                    <span>6 Months</span>
                    <span>2.5 Years</span>
                    <span>5+ Years</span>
                  </div>
                </div>

                <!-- Primary Use of Capital -->
                <div>
                  <label class="block text-xs sm:text-sm font-bold text-navy-950 mb-2">Primary Use of Capital</label>
                  <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <button type="button" x-on:click="estimator.useOfFunds = 'Expansion'" :class="estimator.useOfFunds === 'Expansion' ? 'bg-navy-950 text-white border-navy-950' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'" class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer">Expansion</button>
                    <button type="button" x-on:click="estimator.useOfFunds = 'Inventory'" :class="estimator.useOfFunds === 'Inventory' ? 'bg-navy-950 text-white border-navy-950' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'" class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer">Inventory</button>
                    <button type="button" x-on:click="estimator.useOfFunds = 'Equipment'" :class="estimator.useOfFunds === 'Equipment' ? 'bg-navy-950 text-white border-navy-950' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'" class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer">Equipment</button>
                    <button type="button" x-on:click="estimator.useOfFunds = 'Cash Flow'" :class="estimator.useOfFunds === 'Cash Flow' ? 'bg-navy-950 text-white border-navy-950' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'" class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer">Cash Flow</button>
                  </div>
                </div>
              </div>

              <!-- Capacity Result Card (Strictly NO Rates) -->
              <div class="mt-8 rounded-2xl bg-gradient-to-br from-navy-950 via-navy-900 to-royal-700 p-5 sm:p-6 text-white">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-white/15">
                  <div>
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-blue-300">Estimated Qualification Range</span>
                    <div class="font-display font-extrabold text-2xl sm:text-4xl mt-1">
                      <span x-text="'$' + estimatorMinCap.toLocaleString()"></span>
                      <span class="text-blue-300 font-normal mx-1">–</span>
                      <span x-text="'$' + estimatorMaxCap.toLocaleString()"></span>
                    </div>
                  </div>
                  <button type="button" x-on:click="scrollToForm()" class="px-5 py-3 rounded-xl bg-white text-navy-950 hover:bg-blue-50 font-display font-bold text-xs sm:text-sm text-center transition shrink-0 cursor-pointer">
                    Start 60-Sec Check &rarr;
                  </button>
                </div>
                <div class="mt-4 grid sm:grid-cols-2 gap-3 text-xs">
                  <div class="flex items-start gap-2 text-blue-100">
                    <i data-lucide="file-text" class="w-4 h-4 text-blue-300 shrink-0 mt-0.5"></i>
                    <span><strong>Docs:</strong> <span x-text="estimatorDocsNeeded"></span></span>
                  </div>
                  <div class="flex items-start gap-2 text-blue-100">
                    <i data-lucide="clock" class="w-4 h-4 text-blue-300 shrink-0 mt-0.5"></i>
                    <span><strong>Decision:</strong> Under 2 business hours</span>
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
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">Under the Hood</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            How Our Cash-Flow Model Works
          </h2>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
          <div class="reveal-up rounded-2xl bg-slate-50 border border-slate-200/80 p-7">
            <span class="w-10 h-10 rounded-xl bg-navy-950 text-white font-display font-extrabold text-sm flex items-center justify-center mb-5">01</span>
            <h3 class="font-display font-bold text-lg text-navy-950">Deposits Drive Capacity</h3>
            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">Your average monthly gross deposits are the primary input. Consistent, growing deposits translate directly into higher qualification ranges.</p>
          </div>
          <div class="reveal-up rounded-2xl bg-slate-50 border border-slate-200/80 p-7">
            <span class="w-10 h-10 rounded-xl bg-royal-600 text-white font-display font-extrabold text-sm flex items-center justify-center mb-5">02</span>
            <h3 class="font-display font-bold text-lg text-navy-950">Tenure Multiplies It</h3>
            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">Businesses with 12+ months of operating history unlock higher multipliers and access to larger, longer-horizon programs.</p>
          </div>
          <div class="reveal-up rounded-2xl bg-slate-50 border border-slate-200/80 p-7">
            <span class="w-10 h-10 rounded-xl bg-royal-500 text-white font-display font-extrabold text-sm flex items-center justify-center mb-5">03</span>
            <h3 class="font-display font-bold text-lg text-navy-950">Advisors Tailor the Offer</h3>
            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">The estimator gives a directional range. A senior underwriter then reviews your actual bank statements for a precise, written offer.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Interactive Accordion FAQ -->
    <section class="py-16 sm:py-20 lg:py-28 bg-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal-up">
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">Estimator FAQ</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            Questions About the Estimator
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
                <i data-lucide="chevron-down" class="w-5 h-5 text-royal-600 shrink-0 transition-transform duration-200" :class="activeFaq === idx ? 'rotate-180' : ''"></i>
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
              Capital Acceleration Offer
            </span>
            <h2 class="font-display font-extrabold text-2xl sm:text-3xl tracking-tight">
              Priority Same-Day Underwriting + Dedicated Advisor Review
            </h2>
            <p class="mt-3 text-sm sm:text-base text-slate-300 leading-relaxed">
              Complete the 60-second form today to unlock expedited 2-hour underwriting and a side-by-side comparison of tailored commercial funding options.
            </p>
          </div>
          <div class="flex flex-col sm:flex-row gap-3.5 shrink-0 w-full lg:w-auto">
            <button type="button" x-on:click="scrollToForm()" class="px-6 py-3.5 rounded-xl bg-white text-navy-950 hover:bg-blue-50 font-display font-bold text-sm text-center transition cursor-pointer">
              Start 60-Second Check
            </button>
            <a href="tel:8445018662" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-white font-display font-bold text-sm text-center transition">
              Call (844) 501-8662
            </a>
          </div>
        </div>
      </div>
    </section>


@endsection

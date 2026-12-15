@extends('layouts.frontend')
@section('title', 'Trust Bridge Funding | 60-Second Business Funding Pre-Qualification ($5K–$600K)')
@section('description', 'Get pre-qualified for $5K–$600K in business funding in 60 seconds. Soft credit pull only, decisions in as little as 2 hours, same-day wire funding.')
@section('canonical', url('/'))
@section('content')
@php($pageFaqs = json_decode('[{"q":"Will checking my eligibility in the 60-second form affect my credit score?","a":"No. Submitting your initial pre-qualification request uses a soft credit inquiry only, which has zero impact on your personal or business FICO® score."},{"q":"How are my financing terms and pricing determined?","a":"Rather than quoting generic placeholder numbers upfront, our underwriting team evaluates your actual monthly deposit consistency, time in business, industry profile, and requested capital amount. You receive customized, transparent written offers to review with no obligation to accept."},{"q":"What are the minimum requirements to qualify?","a":"Most programs require at least 6 months of active U.S. business operations, $15,000 or more in average monthly gross deposits into a business bank account, and a personal credit score starting around 500+."},{"q":"How quickly can funds be deposited once approved?","a":"Pre-qualification decisions are commonly issued within 2 business hours. Once you select an offer and complete digital closing verification, funds can be wired to your business checking account the same day or within 24 hours."}]', true))
<script>window.TBF_FAQS = @json($pageFaqs);</script>
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn ($item) => ['@type'=>'Question','name'=>$item['q'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$item['a']]], $pageFaqs)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!}</script>

    <!-- 1. HERO SECTION WITH INTERACTIVE 60-SECOND AUTO-ADVANCING MULTI-STEP FORM -->
    <section id="prequal-form" class="hero-mesh grid-subtle relative overflow-hidden pt-10 pb-16 sm:pt-14 sm:pb-20 lg:pt-16 lg:pb-24 border-b border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-10 items-center">

          <!-- Left Narrative Column -->
          <div class="lg:col-span-6 hero-animate">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-blue-200/80 shadow-xs mb-6">
              <span class="w-2 h-2 rounded-full bg-royal-600"></span>
              <span class="text-[11px] sm:text-xs font-bold tracking-wide text-navy-900 uppercase">Direct Capital &amp; Institutional Funding Network</span>
            </div>

            <h1 class="font-display font-extrabold text-3xl sm:text-5xl lg:text-[3.25rem] text-navy-950 tracking-tight leading-[1.12]">
              Get Pre-Qualified for <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal-700 to-royal-500">$5K – $600K</span> in 60 Seconds.
            </h1>

            <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
              Answer 7 quick questions about your business cash flow. Receive custom-underwritten commercial funding offers in as little as 2 hours—with <strong class="text-navy-950 font-semibold">zero obligation</strong> and <strong class="text-navy-950 font-semibold">no hard credit pull</strong>.
            </p>

            <!-- Trust & Qualification Highlights -->
            <div class="mt-7 bg-white/95 border border-slate-200/90 rounded-2xl p-4 sm:p-5 shadow-xs max-w-xl">
              <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-3">Why Business Owners Choose Trust Bridge</p>
              <div class="grid sm:grid-cols-2 gap-2.5 sm:gap-3 text-xs sm:text-sm font-medium text-slate-700">
                <div class="flex items-center gap-2.5">
                  <span class="w-5 h-5 rounded-full bg-blue-100 text-royal-600 flex items-center justify-center shrink-0">
                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                  </span>
                  <span>6+ Months in Business</span>
                </div>
                <div class="flex items-center gap-2.5">
                  <span class="w-5 h-5 rounded-full bg-blue-100 text-royal-600 flex items-center justify-center shrink-0">
                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                  </span>
                  <span>$15,000+ Monthly Revenue</span>
                </div>
                <div class="flex items-center gap-2.5">
                  <span class="w-5 h-5 rounded-full bg-blue-100 text-royal-600 flex items-center justify-center shrink-0">
                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                  </span>
                  <span>No Collateral Required</span>
                </div>
                <div class="flex items-center gap-2.5">
                  <span class="w-5 h-5 rounded-full bg-blue-100 text-royal-600 flex items-center justify-center shrink-0">
                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                  </span>
                  <span>Same-Day Wire Funding</span>
                </div>
              </div>
            </div>

            <!-- Key Social Proof Metrics -->
            <div class="mt-8 grid grid-cols-3 gap-4 sm:gap-6 max-w-lg pt-6 border-t border-slate-200/80">
              <div>
                <div class="font-display font-extrabold text-xl sm:text-3xl text-navy-950">4.9 / 5</div>
                <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">Verified Client Rating</div>
              </div>
              <div>
                <div class="font-display font-extrabold text-xl sm:text-3xl text-royal-600">$3B+</div>
                <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">Capital Facilitated</div>
              </div>
              <div>
                <div class="font-display font-extrabold text-xl sm:text-3xl text-navy-950">2 Hrs</div>
                <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">Approval Decisions</div>
              </div>
            </div>
          </div>

          <!-- Right Column: 60-SECOND AUTO-ADVANCING 8-STEP FUNDING APPLICATION FORM -->
          <div class="lg:col-span-6 hero-animate">
            <div class="bg-white rounded-3xl border border-slate-200/95 shadow-2xl shadow-navy-950/10 p-6 sm:p-8 relative overflow-hidden sm:min-h-[470px]">
              <!-- Top Royal Blue Accent Bar -->
              <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-navy-900 via-royal-600 to-royal-500"></div>

              <!-- Form Header: Progress Bar, Step Counter & Time Remaining -->
              <div x-show="!formState.isProcessing && !formState.isCompleted" class="mb-6">
                <div class="flex items-center justify-between gap-2 mb-2.5">
                  <div class="flex items-center gap-2">
                    <button
                      type="button"
                      x-show="formState.step > 1"
                      x-cloak
                      x-on:click="prevStep()"
                      class="inline-flex items-center gap-1 text-xs font-bold text-slate-500 hover:text-royal-600 transition cursor-pointer"
                    >
                      <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                      <span>Back</span>
                    </button>
                    <span x-show="formState.step === 1" class="inline-flex items-center gap-1.5 text-xs font-bold text-royal-600">
                      <i data-lucide="zap" class="w-3.5 h-3.5"></i>
                      <span>60-Second Eligibility Check</span>
                    </span>
                  </div>

                  <span class="text-xs font-bold text-slate-500">
                    Step <span class="text-navy-950" x-text="formState.step"></span> of 8 &bull;
                    <span class="text-royal-600" x-text="'~' + secondsRemaining + ' sec left'"></span>
                  </span>
                </div>

                <!-- Animated Progress Track -->
                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                  <div
                    class="h-full bg-gradient-to-r from-royal-700 to-royal-500 rounded-full transition-all duration-300 ease-out"
                    :style="'width: ' + Math.round((formState.step / 8) * 100) + '%'"
                  ></div>
                </div>
              </div>

              <!-- STEP 1: Funding Amount Needed -->
              <div x-show="formState.step === 1 && !formState.isProcessing && !formState.isCompleted" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">Question 1 of 7</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  How much business funding do you need?
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <template x-for="opt in stepOptions.amounts" :key="opt.value">
                    <button
                      type="button"
                      x-on:click="selectAndAdvance('amount', opt.value)"
                      :class="formData.amount === opt.value
                        ? 'border-royal-600 bg-sky-50 ring-2 ring-royal-600/20 text-navy-950'
                        : 'border-slate-200 bg-white hover:border-royal-400 hover:bg-slate-50/80 text-navy-950'"
                      class="p-4 rounded-2xl border text-left transition-all flex items-center justify-between group cursor-pointer"
                    >
                      <div>
                        <div class="font-display font-extrabold text-base sm:text-lg" x-text="opt.label"></div>
                        <div class="text-xs text-slate-500 mt-0.5" x-text="opt.sub"></div>
                      </div>
                      <span
                        :class="formData.amount === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent group-hover:border-royal-400'"
                        class="w-6 h-6 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 2: Purpose of Funding -->
              <div x-show="formState.step === 2 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">Question 2 of 7</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  What is the primary purpose of this capital?
                </h2>
                <div class="space-y-2.5">
                  <template x-for="opt in stepOptions.purposes" :key="opt.value">
                    <button
                      type="button"
                      x-on:click="selectAndAdvance('purpose', opt.value)"
                      :class="formData.purpose === opt.value
                        ? 'border-royal-600 bg-sky-50 ring-2 ring-royal-600/20'
                        : 'border-slate-200 bg-white hover:border-royal-400 hover:bg-slate-50/80'"
                      class="w-full p-3.5 sm:p-4 rounded-2xl border text-left transition-all flex items-center justify-between gap-3 group cursor-pointer"
                    >
                      <div class="flex items-center gap-3.5">
                        <div
                          :class="formData.purpose === opt.value ? 'bg-royal-600 text-white' : 'bg-blue-50 text-royal-600 group-hover:bg-royal-600 group-hover:text-white'"
                          class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 transition"
                        >
                          <i :data-lucide="opt.icon" class="w-4 h-4"></i>
                        </div>
                        <span class="font-display font-bold text-sm sm:text-base text-navy-950" x-text="opt.label"></span>
                      </div>
                      <span
                        :class="formData.purpose === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent'"
                        class="w-6 h-6 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 3: Time in Business -->
              <div x-show="formState.step === 3 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">Question 3 of 7</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  How long has your business been operating?
                </h2>
                <div class="space-y-2.5">
                  <template x-for="opt in stepOptions.timeInBusiness" :key="opt.value">
                    <button
                      type="button"
                      x-on:click="selectAndAdvance('timeInBusiness', opt.value)"
                      :class="formData.timeInBusiness === opt.value
                        ? 'border-royal-600 bg-sky-50 ring-2 ring-royal-600/20'
                        : 'border-slate-200 bg-white hover:border-royal-400 hover:bg-slate-50/80'"
                      class="w-full p-3.5 sm:p-4 rounded-2xl border text-left transition-all flex items-center justify-between gap-3 group cursor-pointer"
                    >
                      <div>
                        <div class="font-display font-bold text-sm sm:text-base text-navy-950" x-text="opt.label"></div>
                        <div class="text-xs text-slate-500" x-text="opt.sub"></div>
                      </div>
                      <span
                        :class="formData.timeInBusiness === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent'"
                        class="w-6 h-6 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 4: Average Monthly Revenue -->
              <div x-show="formState.step === 4 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">Question 4 of 7</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  What is your average monthly gross revenue?
                </h2>
                <div class="space-y-2.5">
                  <template x-for="opt in stepOptions.monthlyRevenue" :key="opt.value">
                    <button
                      type="button"
                      x-on:click="selectAndAdvance('monthlyRevenue', opt.value)"
                      :class="formData.monthlyRevenue === opt.value
                        ? 'border-royal-600 bg-sky-50 ring-2 ring-royal-600/20'
                        : 'border-slate-200 bg-white hover:border-royal-400 hover:bg-slate-50/80'"
                      class="w-full p-3.5 sm:p-4 rounded-2xl border text-left transition-all flex items-center justify-between gap-3 group cursor-pointer"
                    >
                      <div>
                        <div class="font-display font-bold text-sm sm:text-base text-navy-950" x-text="opt.label"></div>
                        <div class="text-xs text-slate-500" x-text="opt.sub"></div>
                      </div>
                      <span
                        :class="formData.monthlyRevenue === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent'"
                        class="w-6 h-6 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 5: Estimated Credit Score -->
              <div x-show="formState.step === 5 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">Question 5 of 7</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  What is your estimated personal credit score?
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <template x-for="opt in stepOptions.creditScore" :key="opt.value">
                    <button
                      type="button"
                      x-on:click="selectAndAdvance('creditScore', opt.value)"
                      :class="formData.creditScore === opt.value
                        ? 'border-royal-600 bg-sky-50 ring-2 ring-royal-600/20'
                        : 'border-slate-200 bg-white hover:border-royal-400 hover:bg-slate-50/80'"
                      class="p-4 rounded-2xl border text-left transition-all flex items-center justify-between gap-2 group cursor-pointer"
                    >
                      <div>
                        <div class="font-display font-extrabold text-base text-navy-950" x-text="opt.label"></div>
                        <div class="text-xs text-slate-500 mt-0.5" x-text="opt.sub"></div>
                      </div>
                      <span
                        :class="formData.creditScore === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent'"
                        class="w-6 h-6 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 6: Business Entity Type -->
              <div x-show="formState.step === 6 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">Question 6 of 7</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  What is your business entity structure?
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <template x-for="opt in stepOptions.entityType" :key="opt.value">
                    <button
                      type="button"
                      x-on:click="selectAndAdvance('entityType', opt.value)"
                      :class="formData.entityType === opt.value
                        ? 'border-royal-600 bg-sky-50 ring-2 ring-royal-600/20'
                        : 'border-slate-200 bg-white hover:border-royal-400 hover:bg-slate-50/80'"
                      class="p-4 rounded-2xl border text-left transition-all flex items-center justify-between gap-2 group cursor-pointer"
                    >
                      <div>
                        <div class="font-display font-bold text-sm sm:text-base text-navy-950" x-text="opt.label"></div>
                        <div class="text-xs text-slate-500 mt-0.5" x-text="opt.sub"></div>
                      </div>
                      <span
                        :class="formData.entityType === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent'"
                        class="w-6 h-6 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 7: Industry / Business Sector -->
              <div x-show="formState.step === 7 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">Question 7 of 7</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  Which industry best describes your business?
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                  <template x-for="opt in stepOptions.industry" :key="opt.value">
                    <button
                      type="button"
                      x-on:click="selectAndAdvance('industry', opt.value)"
                      :class="formData.industry === opt.value
                        ? 'border-royal-600 bg-sky-50 ring-2 ring-royal-600/20'
                        : 'border-slate-200 bg-white hover:border-royal-400 hover:bg-slate-50/80'"
                      class="p-3.5 rounded-2xl border text-left transition-all flex items-center justify-between gap-2.5 group cursor-pointer"
                    >
                      <div class="flex items-center gap-2.5">
                        <div
                          :class="formData.industry === opt.value ? 'bg-royal-600 text-white' : 'bg-blue-50 text-royal-600'"
                          class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition"
                        >
                          <i :data-lucide="opt.icon" class="w-4 h-4"></i>
                        </div>
                        <span class="font-display font-bold text-xs sm:text-sm text-navy-950" x-text="opt.label"></span>
                      </div>
                      <span
                        :class="formData.industry === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent'"
                        class="w-5 h-5 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="check" class="w-3 h-3"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 8: FINAL CONTACT CAPTURE (Business, Name, Email, Mobile)-->
              <div x-show="formState.step === 8 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold mb-2">
                  <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                  <span>Profile Complete — Final Step</span>
                </div>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950">
                  Where should we send your custom funding offers?
                </h2>
                <p class="text-xs text-slate-500 mt-1 mb-5">
                  Reviewing <strong class="text-navy-950" x-text="formData.amount"></strong> for <strong class="text-navy-950" x-text="formData.purpose"></strong>.
                </p>

                <form x-on:submit.prevent="submitFinalForm($el)" class="space-y-3.5">
                  @csrf
                  <x-honeypot />
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Business Legal Name *</label>
                    <input
                      type="text"
                      required
                      x-model.trim="formData.businessName"
                      placeholder="e.g. Apex Logistics LLC"
                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:outline-none"
                    />
                  </div>

                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Your Full Name *</label>
                    <input
                      type="text"
                      required
                      x-model.trim="formData.fullName"
                      placeholder="Jordan Vance"
                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:outline-none"
                    />
                  </div>

                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                      <label class="block text-xs font-bold text-slate-700 mb-1">Work Email *</label>
                      <input
                        type="email"
                        required
                        x-model.trim="formData.email"
                        placeholder="jordan@company.com"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:outline-none"
                      />
                    </div>
                    <div>
                      <label class="block text-xs font-bold text-slate-700 mb-1">Mobile Number *</label>
                      <input
                        type="tel"
                        required
                        x-model="formData.phone"
                        x-on:input="formatPhone()"
                        placeholder="(555) 234-5678"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:outline-none"
                      />
                    </div>
                  </div>

                  @if (config('services.turnstile.site_key'))
                  <div class="pt-1">
                    <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light"></div>
                  </div>
                  @endif
                  <button
                    type="submit"
                    class="w-full mt-2 py-3.5 px-6 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-display font-bold text-sm shadow-md shadow-royal-600/20 hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer"
                  >
                    <span>See My Custom Funding Offers</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                  </button>
                </form>
              </div>

              <!-- ANIMATED UNDERWRITING SPINNER (1.2 SECONDS) -->
              <div x-show="formState.isProcessing" x-cloak class="py-14 text-center space-y-4">
                <div class="w-14 h-14 rounded-full border-4 border-blue-100 border-t-royal-600 animate-spin mx-auto"></div>
                <h3 class="font-display font-extrabold text-xl text-navy-950">Matching you with direct capital &amp; lending partners...</h3>
                <p class="text-xs text-slate-500 max-w-xs mx-auto">
                  Calibrating programs for <span class="font-bold text-navy-950" x-text="formData.businessName || 'your business'"></span> based on cash-flow profile.
                </p>
              </div>

              <!-- INSTANT PRE-QUALIFICATION SUMMARY (STRICTLY RATE-FREE) -->
              <div x-show="formState.isCompleted" x-cloak x-transition.opacity.duration.250ms class="space-y-5">
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
                      <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                      Pre-Qualification Profile Verified
                    </span>
                    <h3 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-2">
                      You're Pre-Qualified, <span x-text="formData.fullName.split(' ')[0]"></span>!
                    </h3>
                  </div>
                  <button type="button" x-on:click="resetForm()" class="text-xs font-bold text-royal-600 hover:underline shrink-0 cursor-pointer">
                    Edit Answers
                  </button>
                </div>

                <!-- Highlighted Approval Capacity Box (NO Rates / NO APRs) -->
                <div class="rounded-2xl bg-gradient-to-br from-navy-950 via-navy-900 to-royal-700 p-5 text-white">
                  <div class="flex items-center justify-between text-xs text-blue-200">
                    <span>Estimated Approval Range</span>
                    <span class="px-2 py-0.5 rounded bg-white/15 text-white font-semibold">As fast as 2 hours</span>
                  </div>
                  <div class="font-display font-extrabold text-2xl sm:text-3xl mt-1" x-text="prequalSummary.estimatedRange"></div>
                  <p class="text-xs text-blue-100 mt-2">
                    Best Program Match: <strong class="text-white" x-text="prequalSummary.recommendedProgram"></strong>
                  </p>
                </div>

                <!-- Submitted Profile Summary Grid -->
                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 grid grid-cols-2 gap-3 text-xs">
                  <div>
                    <span class="text-slate-400 block">Business Entity</span>
                    <span class="font-bold text-navy-950" x-text="formData.businessName + ' (' + formData.entityType + ')'"></span>
                  </div>
                  <div>
                    <span class="text-slate-400 block">Industry &amp; Tenure</span>
                    <span class="font-bold text-navy-950" x-text="formData.industry + ' • ' + formData.timeInBusiness"></span>
                  </div>
                  <div>
                    <span class="text-slate-400 block">Monthly Revenue</span>
                    <span class="font-bold text-navy-950" x-text="formData.monthlyRevenue"></span>
                  </div>
                  <div>
                    <span class="text-slate-400 block">Selected Use</span>
                    <span class="font-bold text-navy-950" x-text="formData.purpose"></span>
                  </div>
                </div>

                <div class="p-3.5 rounded-xl bg-sky-50 border border-blue-200/70 text-xs text-navy-900 leading-relaxed">
                  A senior funding specialist has received your profile and will reach out to <strong x-text="formData.phone"></strong> and <strong x-text="formData.email"></strong> with tailored written term sheets.
                </div>
              </div>

              <!-- Footer Security Lock Note -->
              <p class="text-[11px] text-slate-400 text-center mt-5 pt-4 border-t border-slate-100 flex items-center justify-center gap-1.5">
                <i data-lucide="lock" class="w-3.5 h-3.5 text-royal-600"></i>
                <span>Soft pull only &bull; Won't affect your credit score &bull; 256-bit SSL encrypted</span>
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
<section class="py-9 sm:py-12 bg-white border-b border-slate-100"><div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8"><div class="grid md:grid-cols-12 gap-0 overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 shadow-sm items-stretch"><div class="md:col-span-5 min-h-[220px] sm:min-h-[280px]"><img src="{{ asset('images/blog-owner-shop.jpg') }}" alt="A small-business owner reviewing the day’s operations" loading="lazy" class="w-full h-full min-h-[220px] sm:min-h-[280px] object-cover"></div><div class="md:col-span-7 p-6 sm:p-9 lg:p-12 flex flex-col justify-center"><span class="text-[11px] font-bold uppercase tracking-[.18em] text-royal-600">Business owners, at work</span><h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy-950 mt-3">A small-business owner reviewing the day’s operations</h2><p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl">The best funding conversations start with understanding the people and plans behind the business.</p><a href="{{ route('frontend.about') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700">How we work <i data-lucide="arrow-right" class="w-4 h-4"></i></a></div></div></div></section>


    <!-- Social Proof & Institutional Trust Strip -->
    <section class="bg-white py-7 border-b border-slate-100">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-5 text-slate-500">
          <div class="flex items-center gap-2.5">
            <div class="flex text-amber-400">
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
            </div>
            <span class="text-xs font-bold text-navy-950">Trusted by 55,000+ Small Businesses &amp; Institutional Partners</span>
          </div>
          <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-4 sm:gap-9 text-[11px] sm:text-xs font-bold tracking-wider uppercase text-slate-400 w-full sm:w-auto">
            <span class="flex items-center gap-2"><i data-lucide="shield-check" class="w-4 h-4 text-royal-600 shrink-0"></i> AICPA SOC 2</span>
            <span class="flex items-center gap-2"><i data-lucide="award" class="w-4 h-4 text-royal-600 shrink-0"></i> BBB Accredited A+</span>
            <span class="flex items-center gap-2"><i data-lucide="building-2" class="w-4 h-4 text-royal-600 shrink-0"></i> $3B+ Funded</span>
            <span class="flex items-center gap-2"><i data-lucide="lock" class="w-4 h-4 text-royal-600 shrink-0"></i> Bank-Grade Security</span>
          </div>
        </div>
      </div>
    </section>

    <!-- How It Works (3-Step Timeline) -->
    <section class="py-16 sm:py-20 lg:py-24 bg-white border-b border-slate-100">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gap-6 reveal-up">
          <div class="max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-widest text-royal-600">Streamlined Underwriting</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
              From 60-Second Form to Funded Account in 3 Steps
            </h2>
          </div>
          <p class="text-sm text-slate-600 max-w-md">
            When traditional banks slow you down with months of paperwork, Trust Bridge Funding blends real-time cash-flow data with dedicated advisors.
          </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 sm:gap-8">
          <div class="reveal-up relative rounded-2xl bg-slate-50 border border-slate-200/80 p-7 sm:p-8">
            <span class="w-10 h-10 rounded-xl bg-navy-950 text-white font-display font-extrabold text-sm flex items-center justify-center mb-6">01</span>
            <h3 class="font-display font-bold text-xl text-navy-950">Complete the 60-Second Form</h3>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
              Answer 7 quick questions about your revenue and capital goals. Checking your eligibility utilizes a soft credit inquiry only—zero impact on your FICO score.
            </p>
          </div>
          <div class="reveal-up relative rounded-2xl bg-slate-50 border border-slate-200/80 p-7 sm:p-8">
            <span class="w-10 h-10 rounded-xl bg-royal-600 text-white font-display font-extrabold text-sm flex items-center justify-center mb-6">02</span>
            <h3 class="font-display font-bold text-xl text-navy-950">Compare Custom Offers in ~2 Hours</h3>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
              A senior funding specialist reviews your last 3 months of business bank statements and walks you through tailored term sheets with full transparency.
            </p>
          </div>
          <div class="reveal-up relative rounded-2xl bg-slate-50 border border-slate-200/80 p-7 sm:p-8">
            <span class="w-10 h-10 rounded-xl bg-royal-500 text-white font-display font-extrabold text-sm flex items-center justify-center mb-6">03</span>
            <h3 class="font-display font-bold text-xl text-navy-950">Receive Funds Same Day</h3>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
              Sign your digital closing agreement and receive capital via direct ACH or FedWire into your business checking account—often the very same business day.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Funding Options Grid -->
    <section id="funding-options" class="py-16 sm:py-20 lg:py-28 bg-white">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center mb-14 reveal-up">
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">Tailored Capital Programs</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            The Right Funding Option for Every Stage of Growth
          </h2>
          <p class="mt-4 text-slate-600 text-sm sm:text-lg leading-relaxed">
            Select any financing program below to pre-load your 60-second eligibility check with custom terms built around your business deposits.
          </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7">
          <div class="reveal-up group rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/60 hover:shadow-xl hover:shadow-royal-600/5 transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-5">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center group-hover:bg-royal-600 group-hover:text-white transition">
                  <i data-lucide="briefcase" class="w-6 h-6"></i>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-royal-700 text-xs font-bold">Direct Capital</span>
              </div>
              <h3 class="font-display font-bold text-xl text-navy-950">Working Capital Loan</h3>
              <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">Fast lump-sum financing designed to stabilize cash flow, purchase bulk inventory, launch marketing, or cover immediate operational opportunities.</p>
              <ul class="mt-5 space-y-2 text-xs font-medium text-slate-700 border-t border-slate-100 pt-4">
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Funding from $5,000 to $600,000</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Daily, weekly, or monthly schedules</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Approvals in as little as 2 hours</span>
                    </li>
              </ul>
            </div>
            <div class="mt-7 flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
              <button
                type="button"
                x-on:click="selectProgramAndScroll('Working Capital Loan')"
                class="inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700 cursor-pointer"
              >
                <span>Check Eligibility</span>
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
              </button>
              <a href="{{ route('frontend.funding_options.working_capital_loan') }}" class="text-xs font-semibold text-slate-400 hover:text-navy-950 transition">Details</a>
            </div>
          </div>
          <div class="reveal-up group rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/60 hover:shadow-xl hover:shadow-royal-600/5 transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-5">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center group-hover:bg-royal-600 group-hover:text-white transition">
                  <i data-lucide="trending-up" class="w-6 h-6"></i>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-royal-700 text-xs font-bold">Direct Capital</span>
              </div>
              <h3 class="font-display font-bold text-xl text-navy-950">Merchant Cash Advance</h3>
              <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">Ideal for seasonal businesses or fluctuating card sales. Remittances flex naturally with your daily revenue so slower weeks never strain liquidity.</p>
              <ul class="mt-5 space-y-2 text-xs font-medium text-slate-700 border-t border-slate-100 pt-4">
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Evaluated on gross sales, not just FICO</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>No hard collateral requirements</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Same-day wire funding available</span>
                    </li>
              </ul>
            </div>
            <div class="mt-7 flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
              <button
                type="button"
                x-on:click="selectProgramAndScroll('Merchant Cash Advance')"
                class="inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700 cursor-pointer"
              >
                <span>Check Eligibility</span>
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
              </button>
              <a href="{{ route('frontend.funding_options.merchant_cash_advance') }}" class="text-xs font-semibold text-slate-400 hover:text-navy-950 transition">Details</a>
            </div>
          </div>
          <div class="reveal-up group rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/60 hover:shadow-xl hover:shadow-royal-600/5 transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-5">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center group-hover:bg-royal-600 group-hover:text-white transition">
                  <i data-lucide="layers" class="w-6 h-6"></i>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-royal-700 text-xs font-bold">Revolving Credit</span>
              </div>
              <h3 class="font-display font-bold text-xl text-navy-950">Business Line of Credit</h3>
              <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">Qualify once for a revolving credit facility up to $300,000. Draw capital whenever an expense arises and pay only on the funds you utilize.</p>
              <ul class="mt-5 space-y-2 text-xs font-medium text-slate-700 border-t border-slate-100 pt-4">
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Credit lines up to $300,000</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Replenishes automatically as you repay</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>On-demand ACH draws</span>
                    </li>
              </ul>
            </div>
            <div class="mt-7 flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
              <button
                type="button"
                x-on:click="selectProgramAndScroll('Business Line of Credit')"
                class="inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700 cursor-pointer"
              >
                <span>Check Eligibility</span>
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
              </button>
              <a href="{{ route('frontend.funding_options.business_line_of_credit') }}" class="text-xs font-semibold text-slate-400 hover:text-navy-950 transition">Details</a>
            </div>
          </div>
          <div class="reveal-up group rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/60 hover:shadow-xl hover:shadow-royal-600/5 transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-5">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center group-hover:bg-royal-600 group-hover:text-white transition">
                  <i data-lucide="truck" class="w-6 h-6"></i>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-royal-700 text-xs font-bold">Asset-Backed</span>
              </div>
              <h3 class="font-display font-bold text-xl text-navy-950">Equipment Financing</h3>
              <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">Purchase or upgrade commercial machinery, vehicles, medical systems, or restaurant equipment without draining your operating cash reserves.</p>
              <ul class="mt-5 space-y-2 text-xs font-medium text-slate-700 border-t border-slate-100 pt-4">
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Equipment acts as built-in collateral</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>New and used commercial gear eligible</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Preserves existing bank credit lines</span>
                    </li>
              </ul>
            </div>
            <div class="mt-7 flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
              <button
                type="button"
                x-on:click="selectProgramAndScroll('Equipment Financing')"
                class="inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700 cursor-pointer"
              >
                <span>Check Eligibility</span>
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
              </button>
              <a href="{{ route('frontend.funding_options.equipment_financing') }}" class="text-xs font-semibold text-slate-400 hover:text-navy-950 transition">Details</a>
            </div>
          </div>
          <div class="reveal-up group rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/60 hover:shadow-xl hover:shadow-royal-600/5 transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-5">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center group-hover:bg-royal-600 group-hover:text-white transition">
                  <i data-lucide="landmark" class="w-6 h-6"></i>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-royal-700 text-xs font-bold">Growth Capital</span>
              </div>
              <h3 class="font-display font-bold text-xl text-navy-950">Long-Term Business Loans</h3>
              <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">Built for established businesses with strong operating histories seeking multi-year capital for location build-outs, acquisitions, or major expansion.</p>
              <ul class="mt-5 space-y-2 text-xs font-medium text-slate-700 border-t border-slate-100 pt-4">
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Predictable fixed monthly schedules</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Larger capital allocations available</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Dedicated underwriting advisor</span>
                    </li>
              </ul>
            </div>
            <div class="mt-7 flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
              <button
                type="button"
                x-on:click="selectProgramAndScroll('Long-Term Business Loans')"
                class="inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700 cursor-pointer"
              >
                <span>Check Eligibility</span>
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
              </button>
              <a href="{{ route('frontend.funding_options.long_term_business_loans') }}" class="text-xs font-semibold text-slate-400 hover:text-navy-950 transition">Details</a>
            </div>
          </div>
          <div class="reveal-up group rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/60 hover:shadow-xl hover:shadow-royal-600/5 transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-5">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center group-hover:bg-royal-600 group-hover:text-white transition">
                  <i data-lucide="shield-check" class="w-6 h-6"></i>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-royal-700 text-xs font-bold">Partner Network</span>
              </div>
              <h3 class="font-display font-bold text-xl text-navy-950">SBA Loan Programs</h3>
              <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">Streamlined access to SBA-backed financing through our institutional lending partners, helping qualified owners secure long-horizon capital.</p>
              <ul class="mt-5 space-y-2 text-xs font-medium text-slate-700 border-t border-slate-100 pt-4">
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Guided packaging & document prep</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Commercial real estate & expansion use</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="check-circle-2" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>Extended repayment horizons</span>
                    </li>
              </ul>
            </div>
            <div class="mt-7 flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
              <button
                type="button"
                x-on:click="selectProgramAndScroll('SBA Loan Programs')"
                class="inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700 cursor-pointer"
              >
                <span>Check Eligibility</span>
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
              </button>
              <a href="{{ route('frontend.funding_options.sba_loans') }}" class="text-xs font-semibold text-slate-400 hover:text-navy-950 transition">Details</a>
            </div>
          </div>
        </div>
      </div>
    </section>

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

    <!-- Industries Served Grid -->
    <section id="industries" class="py-16 sm:py-20 lg:py-28 bg-navy-950 text-white">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6 reveal-up">
          <div>
            <span class="text-xs font-bold uppercase tracking-widest text-blue-400">Sector Expertise</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-4xl mt-2 tracking-tight">
              Built for 1,000+ Small Business Industries
            </h2>
          </div>
          <a href="{{ route('frontend.industries.restaurants') }}" class="inline-flex items-center gap-2 text-sm font-bold text-blue-300 hover:text-white transition">
            View All Industries
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <a href="{{ route('frontend.industries.restaurants') }}" class="reveal-up group p-6 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-blue-400/50 transition">
              <i data-lucide="utensils" class="w-7 h-7 text-blue-400 mb-4"></i>
              <h3 class="font-display font-bold text-lg">Restaurants</h3>
              <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">Kitchen upgrades, seasonal staffing, and multi-location build-outs.</p>
            </a>
            <a href="{{ route('frontend.industries.construction') }}" class="reveal-up group p-6 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-blue-400/50 transition">
              <i data-lucide="hard-hat" class="w-7 h-7 text-blue-400 mb-4"></i>
              <h3 class="font-display font-bold text-lg">Construction</h3>
              <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">Bridge mobilization costs and material purchases ahead of draw payouts.</p>
            </a>
            <a href="{{ route('frontend.industries.healthcare') }}" class="reveal-up group p-6 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-blue-400/50 transition">
              <i data-lucide="heart-pulse" class="w-7 h-7 text-blue-400 mb-4"></i>
              <h3 class="font-display font-bold text-lg">Healthcare</h3>
              <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">Diagnostic equipment, clinic expansion, and insurance cycle bridging.</p>
            </a>
            <a href="{{ route('frontend.industries.retail') }}" class="reveal-up group p-6 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-blue-400/50 transition">
              <i data-lucide="shopping-bag" class="w-7 h-7 text-blue-400 mb-4"></i>
              <h3 class="font-display font-bold text-lg">Retail & E-Com</h3>
              <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">Peak-season inventory stocking and omnichannel storefront growth.</p>
            </a>
            <a href="{{ route('frontend.industries.transportation') }}" class="reveal-up group p-6 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-blue-400/50 transition">
              <i data-lucide="truck" class="w-7 h-7 text-blue-400 mb-4"></i>
              <h3 class="font-display font-bold text-lg">Transportation</h3>
              <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">Fleet additions, commercial repairs, fuel reserves, and freight ops.</p>
            </a>
            <a href="{{ route('frontend.industries.consulting') }}" class="reveal-up group p-6 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-blue-400/50 transition">
              <i data-lucide="briefcase" class="w-7 h-7 text-blue-400 mb-4"></i>
              <h3 class="font-display font-bold text-lg">Consulting & B2B</h3>
              <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">Payroll scaling and enterprise contract fulfillment without equity dilution.</p>
            </a>
            <a href="{{ route('frontend.industries.landscaping') }}" class="reveal-up group p-6 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-blue-400/50 transition">
              <i data-lucide="trees" class="w-7 h-7 text-blue-400 mb-4"></i>
              <h3 class="font-display font-bold text-lg">Landscaping</h3>
              <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">Commercial mowers, crew expansion, and spring-to-fall cash flow.</p>
            </a>
            <a href="{{ route('frontend.industries.auto_gas') }}" class="reveal-up group p-6 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-blue-400/50 transition">
              <i data-lucide="fuel" class="w-7 h-7 text-blue-400 mb-4"></i>
              <h3 class="font-display font-bold text-lg">Auto & Gas</h3>
              <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">Bay lifts, POS upgrades, fuel inventory, and convenience store expansion.</p>
            </a>
        </div>
      </div>
    </section>

    <!-- Verified Client Testimonials -->
    <section class="py-16 sm:py-20 lg:py-24 bg-white border-b border-slate-100">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14 reveal-up">
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">Funded Business Stories</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            Trusted by Growth-Focused Business Owners
          </h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
          <div class="reveal-up rounded-2xl border border-slate-200 p-7 bg-slate-50/60 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="px-2.5 py-1 rounded-md bg-blue-100 text-royal-700 text-xs font-bold">$185,000 Funded</span>
                <span class="text-xs font-semibold text-slate-500">Construction</span>
              </div>
              <p class="text-sm text-slate-700 leading-relaxed">
                "Our traditional bank wanted 6 weeks of tax audits just to bridge a commercial project draw. Trust Bridge reviewed our bank statements in under two hours and wired capital the same afternoon."
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-200/80">
              <div class="font-display font-bold text-sm text-navy-950">Marcus Delgado</div>
              <div class="text-xs text-slate-500">Managing Partner, Delgado Civil Builders</div>
            </div>
          </div>

          <div class="reveal-up rounded-2xl border border-slate-200 p-7 bg-slate-50/60 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="px-2.5 py-1 rounded-md bg-blue-100 text-royal-700 text-xs font-bold">$95,000 Funded</span>
                <span class="text-xs font-semibold text-slate-500">Healthcare</span>
              </div>
              <p class="text-sm text-slate-700 leading-relaxed">
                "The 60-second form was effortless, and our advisor laid out two clear options tailored to our insurance reimbursement cycle without impacting our personal credit."
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-200/80">
              <div class="font-display font-bold text-sm text-navy-950">Dr. Elena Rostova</div>
              <div class="text-xs text-slate-500">Founder, ClearView Dental &amp; Diagnostics</div>
            </div>
          </div>

          <div class="reveal-up rounded-2xl border border-slate-200 p-7 bg-slate-50/60 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="px-2.5 py-1 rounded-md bg-blue-100 text-royal-700 text-xs font-bold">$240,000 Funded</span>
                <span class="text-xs font-semibold text-slate-500">Logistics</span>
              </div>
              <p class="text-sm text-slate-700 leading-relaxed">
                "We needed two additional freight units ahead of Q4 peak contracts. Having direct access to equipment and working capital options under one roof saved us weeks."
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-200/80">
              <div class="font-display font-bold text-sm text-navy-950">Devon Brooks</div>
              <div class="text-xs text-slate-500">CEO, Heartland Freight &amp; Transport LLC</div>
            </div>
          </div>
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

    <!-- Interactive Accordion FAQ -->
    <section class="py-16 sm:py-20 lg:py-28 bg-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal-up">
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">Common Questions</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            Frequently Asked Questions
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

    <!-- Direct Advisory & Contact Section -->
    <section id="contact" class="py-16 sm:py-20 bg-slate-50 border-t border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-white border border-slate-200 p-8 sm:p-12 shadow-sm grid lg:grid-cols-12 gap-8 items-center">
          <div class="lg:col-span-7">
            <span class="text-xs font-bold uppercase tracking-widest text-royal-600">Direct Underwriting Desk</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy-950 mt-2 tracking-tight">
              Prefer to Speak With a Funding Specialist First?
            </h2>
            <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">
              Our commercial capital advisors are available Monday–Friday, 8:30 AM – 7:00 PM EST to help structure the right financing solution for your business.
            </p>
            <div class="mt-6 flex flex-wrap gap-6 text-sm">
              <a href="tel:8445018662" class="inline-flex items-center gap-2.5 font-bold text-navy-950 hover:text-royal-600 transition">
                <span class="w-9 h-9 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center"><i data-lucide="phone" class="w-4 h-4"></i></span>
                (844) 501-8662
              </a>
              <a href="mailto:funding@trustbridgefunding.com" class="inline-flex items-center gap-2.5 font-bold text-navy-950 hover:text-royal-600 transition">
                <span class="w-9 h-9 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center"><i data-lucide="mail" class="w-4 h-4"></i></span>
                funding@trustbridgefunding.com
              </a>
            </div>
          </div>
          <div class="lg:col-span-5 flex flex-col sm:flex-row lg:flex-col gap-3.5">
            <button type="button" x-on:click="scrollToForm()" class="w-full py-4 px-6 rounded-2xl bg-royal-600 hover:bg-royal-700 text-white font-display font-bold text-sm shadow-md transition flex items-center justify-center gap-2 cursor-pointer">
              <span>Launch 60-Second Eligibility Form</span>
              <i data-lucide="arrow-up" class="w-4 h-4"></i>
            </button>
          </div>
        </div>
      </div>
    </section>


@endsection

@extends('layouts.frontend')
@section('title', \App\Models\Setting::value('page_offers_meta_title'))
@section('description', \App\Models\Setting::value('page_offers_meta_desc'))
@section('canonical', url('offers'))
@php($minimalChrome = true)
@section('content')
@php($pageFaqs = collect([['q' => (string) \App\Models\Setting::value('page_offers_faq_q1'), 'a' => (string) \App\Models\Setting::value('page_offers_faq_a1')], ['q' => (string) \App\Models\Setting::value('page_offers_faq_q2'), 'a' => (string) \App\Models\Setting::value('page_offers_faq_a2')], ['q' => (string) \App\Models\Setting::value('page_offers_faq_q3'), 'a' => (string) \App\Models\Setting::value('page_offers_faq_a3')], ['q' => (string) \App\Models\Setting::value('page_offers_faq_q4'), 'a' => (string) \App\Models\Setting::value('page_offers_faq_a4')]])->filter(fn ($f) => trim($f['q']) !== '')->values()->all())
<script>window.TBF_FAQS = @json($pageFaqs);</script>
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn ($item) => ['@type'=>'Question','name'=>$item['q'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$item['a']]], $pageFaqs)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!}</script>
<section id="prequal-form" class="hero-mesh grid-subtle relative overflow-hidden pt-10 pb-16 sm:pt-14 sm:pb-20 border-b border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-12 gap-10 items-center">
          <div class="lg:col-span-6 hero-animate">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-blue-200/80 shadow-xs mb-6">
              <span class="w-2 h-2 rounded-full bg-royal-600"></span>
              <span class="text-[11px] sm:text-xs font-bold tracking-wide text-navy-900 uppercase">{{ \App\Models\Setting::value('page_offers_s002') }}</span>
            </div>
            <h1 class="font-display font-extrabold text-3xl sm:text-5xl text-navy-950 tracking-tight leading-[1.12]">
              {{ \App\Models\Setting::value('page_offers_s003') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal-700 to-royal-500">{{ \App\Models\Setting::value('page_offers_s004') }}</span>
            </h1>
            <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
              {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_offers_s005')) !!}
            </p>
            <div class="mt-7 grid grid-cols-3 gap-3 max-w-xl">
              <div class="rounded-xl bg-white border border-slate-200/90 px-4 py-3">
                <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <i data-lucide="{{ \App\Models\Setting::value('page_offers_s006') }}" class="w-3.5 h-3.5 text-royal-600"></i> {{ \App\Models\Setting::value('page_offers_s007') }}
                </div>
                <div class="font-display font-extrabold text-sm sm:text-base text-navy-950 mt-1">{{ \App\Models\Setting::value('page_offers_s008') }}</div>
              </div>
              <div class="rounded-xl bg-white border border-slate-200/90 px-4 py-3">
                <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <i data-lucide="{{ \App\Models\Setting::value('page_offers_s009') }}" class="w-3.5 h-3.5 text-royal-600"></i> {{ \App\Models\Setting::value('page_offers_s010') }}
                </div>
                <div class="font-display font-extrabold text-sm sm:text-base text-navy-950 mt-1">{{ \App\Models\Setting::value('page_offers_s011') }}</div>
              </div>
              <div class="rounded-xl bg-white border border-slate-200/90 px-4 py-3">
                <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <i data-lucide="{{ \App\Models\Setting::value('page_offers_s012') }}" class="w-3.5 h-3.5 text-royal-600"></i> {{ \App\Models\Setting::value('page_offers_s013') }}
                </div>
                <div class="font-display font-extrabold text-sm sm:text-base text-navy-950 mt-1">{{ \App\Models\Setting::value('page_offers_s014') }}</div>
              </div>
            </div>
            <div class="mt-7 flex flex-wrap gap-3">
              <button type="button" x-on:click="scrollToForm()" class="px-6 py-3.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-display font-bold text-sm shadow-md shadow-royal-600/20 transition inline-flex items-center gap-2 cursor-pointer">
                <span>{{ \App\Models\Setting::value('page_offers_s015') }}</span>
                <i data-lucide="{{ \App\Models\Setting::value('page_offers_s016') }}" class="w-4 h-4"></i>
              </button>
              <a href="tel:8445018662" class="px-6 py-3.5 rounded-xl bg-white border border-slate-200 hover:border-royal-400 text-navy-950 font-display font-bold text-sm transition inline-flex items-center gap-2">
                <i data-lucide="{{ \App\Models\Setting::value('page_offers_s017') }}" class="w-4 h-4 text-royal-600"></i>
                {{ \App\Models\Setting::value('page_offers_s018') }}
              </a>
            </div>
            <div class="mt-8 grid grid-cols-3 gap-4 sm:gap-6 max-w-lg pt-6 border-t border-slate-200/80">
              <div>
                <div class="font-display font-extrabold text-xl sm:text-2xl text-navy-950">{{ \App\Models\Setting::value('page_offers_s019') }}</div>
                <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">{{ \App\Models\Setting::value('page_offers_s020') }}</div>
              </div>
              <div>
                <div class="font-display font-extrabold text-xl sm:text-2xl text-royal-600">{{ \App\Models\Setting::value('page_offers_s021') }}</div>
                <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">{{ \App\Models\Setting::value('page_offers_s022') }}</div>
              </div>
              <div>
                <div class="font-display font-extrabold text-xl sm:text-2xl text-navy-950">{{ \App\Models\Setting::value('page_offers_s023') }}</div>
                <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">{{ \App\Models\Setting::value('page_offers_s024') }}</div>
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
                      <i data-lucide="{{ \App\Models\Setting::value('page_offers_s025') }}" class="w-3.5 h-3.5"></i>
                      <span>{{ \App\Models\Setting::value('page_offers_s026') }}</span>
                    </button>
                    <span x-show="formState.step === 1" class="inline-flex items-center gap-1.5 text-xs font-bold text-royal-600">
                      <i data-lucide="{{ \App\Models\Setting::value('page_offers_s027') }}" class="w-3.5 h-3.5"></i>
                      <span>{{ \App\Models\Setting::value('page_offers_s028') }}</span>
                    </span>
                  </div>

                  <span class="text-xs font-bold text-slate-500">
                    {{ \App\Models\Setting::value('page_offers_s029') }} <span class="text-navy-950" x-text="formState.step"></span> {{ \App\Models\Setting::value('page_offers_s030') }}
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
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_offers_s031') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_offers_s032') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value('page_offers_s033') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 2: Purpose of Funding -->
              <div x-show="formState.step === 2 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_offers_s034') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_offers_s035') }}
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
                          <i :data-lucide="{{ \App\Models\Setting::value('page_offers_s036') }}" class="w-4 h-4"></i>
                        </div>
                        <span class="font-display font-bold text-sm sm:text-base text-navy-950" x-text="opt.label"></span>
                      </div>
                      <span
                        :class="formData.purpose === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent'"
                        class="w-6 h-6 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="{{ \App\Models\Setting::value('page_offers_s037') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 3: Time in Business -->
              <div x-show="formState.step === 3 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_offers_s038') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_offers_s039') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value('page_offers_s040') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 4: Average Monthly Revenue -->
              <div x-show="formState.step === 4 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_offers_s041') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_offers_s042') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value('page_offers_s043') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 5: Estimated Credit Score -->
              <div x-show="formState.step === 5 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_offers_s044') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_offers_s045') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value('page_offers_s046') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 6: Business Entity Type -->
              <div x-show="formState.step === 6 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_offers_s047') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_offers_s048') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value('page_offers_s049') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 7: Industry / Business Sector -->
              <div x-show="formState.step === 7 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_offers_s050') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_offers_s051') }}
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
                          <i :data-lucide="{{ \App\Models\Setting::value('page_offers_s052') }}" class="w-4 h-4"></i>
                        </div>
                        <span class="font-display font-bold text-xs sm:text-sm text-navy-950" x-text="opt.label"></span>
                      </div>
                      <span
                        :class="formData.industry === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent'"
                        class="w-5 h-5 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="{{ \App\Models\Setting::value('page_offers_s053') }}" class="w-3 h-3"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 8: FINAL CONTACT CAPTURE (Business, Name, Email, Mobile)-->
              <div x-show="formState.step === 8 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold mb-2">
                  <i data-lucide="{{ \App\Models\Setting::value('page_offers_s054') }}" class="w-3.5 h-3.5"></i>
                  <span>{{ \App\Models\Setting::value('page_offers_s055') }}</span>
                </div>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950">
                  {{ \App\Models\Setting::value('page_offers_s056') }}
                </h2>
                <p class="text-xs text-slate-500 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_offers_s057') }} <strong class="text-navy-950" x-text="formData.amount"></strong> {{ \App\Models\Setting::value('page_offers_s058') }} <strong class="text-navy-950" x-text="formData.purpose"></strong>.
                </p>

                <form x-on:submit.prevent="submitFinalForm($el)" class="space-y-3.5">
                  @csrf
                  <x-honeypot />
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1" for="f-businessname">Business Legal Name *</label>
                    <input
                      type="text"
                      required
                      x-model.trim="formData.businessName"
                      placeholder="e.g. Apex Logistics LLC"
                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:outline-none" id="f-businessname" />
                  </div>

                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1" for="f-fullname">Your Full Name *</label>
                    <input
                      type="text"
                      required
                      x-model.trim="formData.fullName"
                      placeholder="Jordan Vance"
                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:outline-none" id="f-fullname" />
                  </div>

                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                      <label class="block text-xs font-bold text-slate-700 mb-1" for="f-email">Work Email *</label>
                      <input
                        type="email"
                        required
                        x-model.trim="formData.email"
                        placeholder="jordan@company.com"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:outline-none" id="f-email" />
                    </div>
                    <div>
                      <label class="block text-xs font-bold text-slate-700 mb-1" for="f-phone">Mobile Number *</label>
                      <input
                        type="tel"
                        required
                        x-model="formData.phone"
                        x-on:input="formatPhone()"
                        placeholder="(555) 234-5678"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:outline-none" id="f-phone" />
                    </div>
                  </div>

                  @if (config('services.turnstile.site_key'))
                  <div class="pt-1">
                    <div class="cf-turnstile w-full" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light" data-size="flexible"></div>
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
                <h3 class="font-display font-extrabold text-xl text-navy-950">{{ \App\Models\Setting::value('page_offers_s059') }}</h3>
                <p class="text-xs text-slate-500 max-w-xs mx-auto">
                  {{ \App\Models\Setting::value('page_offers_s060') }} <span class="font-bold text-navy-950" x-text="formData.businessName || 'your business'"></span> {{ \App\Models\Setting::value('page_offers_s061') }}
                </p>
              </div>

              <!-- INSTANT PRE-QUALIFICATION SUMMARY (STRICTLY RATE-FREE) -->
              <div x-show="formState.isCompleted" x-cloak x-transition.opacity.duration.250ms class="space-y-5">
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
                      <i data-lucide="{{ \App\Models\Setting::value('page_offers_s062') }}" class="w-3.5 h-3.5"></i>
                      {{ \App\Models\Setting::value('page_offers_s063') }}
                    </span>
                    <h3 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-2">
                      {{ \App\Models\Setting::value('page_offers_s064') }} <span x-text="formData.fullName.split(' ')[0]"></span>!
                    </h3>
                  </div>
                  <button type="button" x-on:click="resetForm()" class="text-xs font-bold text-royal-600 hover:underline shrink-0 cursor-pointer">
                    {{ \App\Models\Setting::value('page_offers_s065') }}
                  </button>
                </div>

                <!-- Highlighted Approval Capacity Box (NO Rates / NO APRs) -->
                <div class="rounded-2xl bg-gradient-to-br from-navy-950 via-navy-900 to-royal-700 p-5 text-white">
                  <div class="flex items-center justify-between text-xs text-blue-200">
                    <span>{{ \App\Models\Setting::value('page_offers_s066') }}</span>
                    <span class="px-2 py-0.5 rounded bg-white/15 text-white font-semibold">{{ \App\Models\Setting::value('page_offers_s067') }}</span>
                  </div>
                  <div class="font-display font-extrabold text-2xl sm:text-3xl mt-1" x-text="prequalSummary.estimatedRange"></div>
                  <p class="text-xs text-blue-100 mt-2">
                    {{ \App\Models\Setting::value('page_offers_s068') }} <strong class="text-white" x-text="prequalSummary.recommendedProgram"></strong>
                  </p>
                </div>

                <!-- Submitted Profile Summary Grid -->
                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 grid grid-cols-2 gap-3 text-xs">
                  <div>
                    <span class="text-slate-500 block">{{ \App\Models\Setting::value('page_offers_s069') }}</span>
                    <span class="font-bold text-navy-950" x-text="formData.businessName + ' (' + formData.entityType + ')'"></span>
                  </div>
                  <div>
                    <span class="text-slate-500 block">{{ \App\Models\Setting::value('page_offers_s070') }}</span>
                    <span class="font-bold text-navy-950" x-text="formData.industry + ' • ' + formData.timeInBusiness"></span>
                  </div>
                  <div>
                    <span class="text-slate-500 block">{{ \App\Models\Setting::value('page_offers_s071') }}</span>
                    <span class="font-bold text-navy-950" x-text="formData.monthlyRevenue"></span>
                  </div>
                  <div>
                    <span class="text-slate-500 block">{{ \App\Models\Setting::value('page_offers_s072') }}</span>
                    <span class="font-bold text-navy-950" x-text="formData.purpose"></span>
                  </div>
                </div>

                <div class="p-3.5 rounded-xl bg-sky-50 border border-blue-200/70 text-xs text-navy-900 leading-relaxed">
                  {{ \App\Models\Setting::value('page_offers_s073') }} <strong x-text="formData.phone"></strong> {{ \App\Models\Setting::value('page_offers_s074') }} <strong x-text="formData.email"></strong> {{ \App\Models\Setting::value('page_offers_s075') }}
                </div>
              </div>

              <!-- Footer Security Lock Note -->
              <p class="text-[11px] text-slate-500 text-center mt-5 pt-4 border-t border-slate-100 flex items-center justify-center gap-1.5">
                <i data-lucide="{{ \App\Models\Setting::value('page_offers_s076') }}" class="w-3.5 h-3.5 text-royal-600"></i>
                <span>{{ \App\Models\Setting::value('page_offers_s077') }}</span>
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
<section class="py-10 sm:py-14 bg-white border-b border-slate-100"><div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8"><div class="grid md:grid-cols-12 overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 shadow-sm items-stretch"><div class="md:col-span-5 min-h-[220px] sm:min-h-[270px]"><img src="{{ asset(\App\Models\Setting::value('page_offers_s001')) }}" alt="{{ \App\Models\Setting::value('page_offers_s078') }}" loading="lazy" class="w-full h-full min-h-[220px] sm:min-h-[270px] object-cover"></div><div class="md:col-span-7 p-6 sm:p-9 flex flex-col justify-center"><span class="text-[11px] font-bold uppercase tracking-[.18em] text-royal-600">{{ \App\Models\Setting::value('page_offers_s079') }}</span><h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy-950 mt-3">{{ \App\Models\Setting::value('page_offers_s080') }}</h2><p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">{!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_offers_s081')) !!}</p><button type="button" x-on:click="scrollToForm()" class="mt-5 inline-flex self-start items-center gap-2 rounded-xl bg-royal-600 hover:bg-royal-700 text-white px-5 py-3 text-sm font-bold">{{ \App\Models\Setting::value('page_offers_s082') }} <i data-lucide="{{ \App\Models\Setting::value('page_offers_s083') }}" class="w-4 h-4"></i></button></div></div></div></section>

<section class="py-14 sm:py-18 bg-slate-50 border-b border-slate-200/80"><div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8"><div class="text-center max-w-2xl mx-auto mb-9"><span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value('page_offers_s084') }}</span><h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy-950 mt-2">{{ \App\Models\Setting::value('page_offers_s085') }}</h2><p class="text-sm text-slate-600 mt-3">{{ \App\Models\Setting::value('page_offers_s086') }}</p></div><div class="grid md:grid-cols-3 gap-4"><article class="rounded-2xl bg-white border border-slate-200 p-6"><span class="w-10 h-10 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center"><i data-lucide="{{ \App\Models\Setting::value('page_offers_s087') }}" class="w-5 h-5"></i></span><h3 class="font-display font-bold text-lg text-navy-950 mt-4">{{ \App\Models\Setting::value('page_offers_s088') }}</h3><p class="text-sm text-slate-600 mt-2 leading-relaxed">{!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_offers_s089')) !!}</p></article><article class="rounded-2xl bg-white border border-slate-200 p-6"><span class="w-10 h-10 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center"><i data-lucide="{{ \App\Models\Setting::value('page_offers_s090') }}" class="w-5 h-5"></i></span><h3 class="font-display font-bold text-lg text-navy-950 mt-4">{{ \App\Models\Setting::value('page_offers_s091') }}</h3><p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ \App\Models\Setting::value('page_offers_s092') }}</p></article><article class="rounded-2xl bg-white border border-slate-200 p-6"><span class="w-10 h-10 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center"><i data-lucide="{{ \App\Models\Setting::value('page_offers_s093') }}" class="w-5 h-5"></i></span><h3 class="font-display font-bold text-lg text-navy-950 mt-4">{{ \App\Models\Setting::value('page_offers_s094') }}</h3><p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ \App\Models\Setting::value('page_offers_s095') }}</p></article></div></div></section>
<section class="py-14 sm:py-18 bg-white border-b border-slate-100"><div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8"><div class="text-center mb-9"><span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value('page_offers_s096') }}</span><h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy-950 mt-2">{{ \App\Models\Setting::value('page_offers_s097') }}</h2></div><div class="grid md:grid-cols-3 gap-5"><div class="flex gap-4"><span class="w-10 h-10 rounded-xl bg-navy-950 text-white font-display font-extrabold flex items-center justify-center shrink-0">01</span><div><h3 class="font-display font-bold text-navy-950">{{ \App\Models\Setting::value('page_offers_s098') }}</h3><p class="text-sm text-slate-600 mt-2">{{ \App\Models\Setting::value('page_offers_s099') }}</p></div></div><div class="flex gap-4"><span class="w-10 h-10 rounded-xl bg-royal-600 text-white font-display font-extrabold flex items-center justify-center shrink-0">02</span><div><h3 class="font-display font-bold text-navy-950">{{ \App\Models\Setting::value('page_offers_s100') }}</h3><p class="text-sm text-slate-600 mt-2">{{ \App\Models\Setting::value('page_offers_s101') }}</p></div></div><div class="flex gap-4"><span class="w-10 h-10 rounded-xl bg-royal-500 text-white font-display font-extrabold flex items-center justify-center shrink-0">03</span><div><h3 class="font-display font-bold text-navy-950">{{ \App\Models\Setting::value('page_offers_s102') }}</h3><p class="text-sm text-slate-600 mt-2">{{ \App\Models\Setting::value('page_offers_s103') }}</p></div></div></div><div class="text-center mt-9"><button type="button" x-on:click="scrollToForm()" class="inline-flex items-center gap-2 rounded-xl bg-royal-600 hover:bg-royal-700 text-white px-6 py-3.5 text-sm font-bold shadow-md">{{ \App\Models\Setting::value('page_offers_s104') }} <i data-lucide="{{ \App\Models\Setting::value('page_offers_s105') }}" class="w-4 h-4"></i></button></div></div></section>
<section class="py-14 sm:py-16 bg-slate-50 border-b border-slate-200/80"><div class="max-w-[900px] mx-auto px-4 sm:px-6 lg:px-8"><div class="text-center mb-8"><span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value('page_offers_s106') }}</span><h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy-950 mt-2">{{ \App\Models\Setting::value('page_offers_s107') }}</h2></div><div class="space-y-3"><template x-for="(faq, idx) in faqs" :key="idx"><div class="rounded-2xl border border-slate-200 bg-white overflow-hidden"><button type="button" x-on:click="activeFaq = activeFaq === idx ? null : idx" class="w-full flex items-center justify-between gap-4 p-4 sm:p-5 text-left"><span class="font-display font-bold text-sm sm:text-base text-navy-950" x-text="faq.q"></span><i data-lucide="{{ \App\Models\Setting::value('page_offers_s108') }}" class="w-4 h-4 text-royal-600 shrink-0" :class="activeFaq === idx ? 'rotate-180' : ''"></i></button><div x-show="activeFaq === idx" x-collapse class="px-4 sm:px-5 pb-5 text-sm text-slate-600 leading-relaxed" x-text="faq.a"></div></div></template></div><div class="text-center mt-8"><button type="button" x-on:click="scrollToForm()" class="font-bold text-royal-600 hover:text-royal-700 text-sm">{{ \App\Models\Setting::value('page_offers_s109') }}</button></div></div></section>

@endsection

@extends('layouts.frontend')
@section('title', \App\Models\Setting::value('page_about_meta_title'))
@section('description', \App\Models\Setting::value('page_about_meta_desc'))
@section('canonical', url('about'))
@section('content')
@php($pageFaqs = collect([['q' => (string) \App\Models\Setting::value('page_about_faq_q1'), 'a' => (string) \App\Models\Setting::value('page_about_faq_a1')], ['q' => (string) \App\Models\Setting::value('page_about_faq_q2'), 'a' => (string) \App\Models\Setting::value('page_about_faq_a2')], ['q' => (string) \App\Models\Setting::value('page_about_faq_q3'), 'a' => (string) \App\Models\Setting::value('page_about_faq_a3')], ['q' => (string) \App\Models\Setting::value('page_about_faq_q4'), 'a' => (string) \App\Models\Setting::value('page_about_faq_a4')]])->filter(fn ($f) => trim($f['q']) !== '')->values()->all())
<script>window.TBF_FAQS = @json($pageFaqs);</script>
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn ($item) => ['@type'=>'Question','name'=>$item['q'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$item['a']]], $pageFaqs)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!}</script>

    <!-- HERO WITH PRE-QUAL FORM -->
    <section id="prequal-form" class="hero-mesh grid-subtle relative overflow-hidden pt-10 pb-16 sm:pt-14 sm:pb-20 border-b border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-12 gap-10 items-center">
          <div class="lg:col-span-6 hero-animate">
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 mb-5 flex-wrap"><a href="{{ route('frontend.home') }}" class="hover:text-royal-600 transition">{{ \App\Models\Setting::value('page_about_s002') }}</a><i data-lucide="{{ \App\Models\Setting::value('page_about_s003') }}" class="w-3.5 h-3.5 text-slate-300"></i><span class="text-navy-950 font-semibold">{{ \App\Models\Setting::value('page_about_s004') }}</span></nav>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-blue-200/80 shadow-xs mb-6">
              <span class="w-2 h-2 rounded-full bg-royal-600"></span>
              <span class="text-[11px] sm:text-xs font-bold tracking-wide text-navy-900 uppercase">{{ \App\Models\Setting::value('page_about_s005') }}</span>
            </div>
            <h1 class="font-display font-extrabold text-3xl sm:text-5xl text-navy-950 tracking-tight leading-[1.12]">
              {{ \App\Models\Setting::value('page_about_s006') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal-700 to-royal-500">{{ \App\Models\Setting::value('page_about_s007') }}</span>
            </h1>
            <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
              {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_about_s008')) !!}
            </p>
            <div class="mt-7 grid grid-cols-3 gap-3 max-w-xl">
              <div class="rounded-xl bg-white border border-slate-200/90 px-4 py-3">
                <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <i data-lucide="{{ \App\Models\Setting::value('page_about_s009') }}" class="w-3.5 h-3.5 text-royal-600"></i> {{ \App\Models\Setting::value('page_about_s010') }}
                </div>
                <div class="font-display font-extrabold text-sm sm:text-base text-navy-950 mt-1">{{ \App\Models\Setting::value('page_about_s011') }}</div>
              </div>
              <div class="rounded-xl bg-white border border-slate-200/90 px-4 py-3">
                <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <i data-lucide="{{ \App\Models\Setting::value('page_about_s012') }}" class="w-3.5 h-3.5 text-royal-600"></i> {{ \App\Models\Setting::value('page_about_s013') }}
                </div>
                <div class="font-display font-extrabold text-sm sm:text-base text-navy-950 mt-1">{{ \App\Models\Setting::value('page_about_s014') }}</div>
              </div>
              <div class="rounded-xl bg-white border border-slate-200/90 px-4 py-3">
                <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <i data-lucide="{{ \App\Models\Setting::value('page_about_s015') }}" class="w-3.5 h-3.5 text-royal-600"></i> {{ \App\Models\Setting::value('page_about_s016') }}
                </div>
                <div class="font-display font-extrabold text-sm sm:text-base text-navy-950 mt-1">{{ \App\Models\Setting::value('page_about_s017') }}</div>
              </div>
            </div>
            <div class="mt-7 flex flex-wrap gap-3">
              <button type="button" x-on:click="scrollToForm()" class="px-6 py-3.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-display font-bold text-sm shadow-md shadow-royal-600/20 transition inline-flex items-center gap-2 cursor-pointer">
                <span>{{ \App\Models\Setting::value('page_about_s018') }}</span>
                <i data-lucide="{{ \App\Models\Setting::value('page_about_s019') }}" class="w-4 h-4"></i>
              </button>
              <a href="tel:8445018662" class="px-6 py-3.5 rounded-xl bg-white border border-slate-200 hover:border-royal-400 text-navy-950 font-display font-bold text-sm transition inline-flex items-center gap-2">
                <i data-lucide="{{ \App\Models\Setting::value('page_about_s020') }}" class="w-4 h-4 text-royal-600"></i>
                {{ \App\Models\Setting::value('page_about_s021') }}
              </a>
            </div>
            <div class="mt-8 grid grid-cols-3 gap-4 sm:gap-6 max-w-lg pt-6 border-t border-slate-200/80">
              <div>
                <div class="font-display font-extrabold text-xl sm:text-2xl text-navy-950">{{ \App\Models\Setting::value('page_about_s022') }}</div>
                <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">{{ \App\Models\Setting::value('page_about_s023') }}</div>
              </div>
              <div>
                <div class="font-display font-extrabold text-xl sm:text-2xl text-royal-600">{{ \App\Models\Setting::value('page_about_s024') }}</div>
                <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">{{ \App\Models\Setting::value('page_about_s025') }}</div>
              </div>
              <div>
                <div class="font-display font-extrabold text-xl sm:text-2xl text-navy-950">{{ \App\Models\Setting::value('page_about_s026') }}</div>
                <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">{{ \App\Models\Setting::value('page_about_s027') }}</div>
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
                      <i data-lucide="{{ \App\Models\Setting::value('page_about_s028') }}" class="w-3.5 h-3.5"></i>
                      <span>{{ \App\Models\Setting::value('page_about_s029') }}</span>
                    </button>
                    <span x-show="formState.step === 1" class="inline-flex items-center gap-1.5 text-xs font-bold text-royal-600">
                      <i data-lucide="{{ \App\Models\Setting::value('page_about_s030') }}" class="w-3.5 h-3.5"></i>
                      <span>{{ \App\Models\Setting::value('page_about_s031') }}</span>
                    </span>
                  </div>

                  <span class="text-xs font-bold text-slate-500">
                    {{ \App\Models\Setting::value('page_about_s032') }} <span class="text-navy-950" x-text="formState.step"></span> {{ \App\Models\Setting::value('page_about_s033') }}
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
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_about_s034') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_about_s035') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value('page_about_s036') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 2: Purpose of Funding -->
              <div x-show="formState.step === 2 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_about_s037') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_about_s038') }}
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
                          <i :data-lucide="{{ \App\Models\Setting::value('page_about_s039') }}" class="w-4 h-4"></i>
                        </div>
                        <span class="font-display font-bold text-sm sm:text-base text-navy-950" x-text="opt.label"></span>
                      </div>
                      <span
                        :class="formData.purpose === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent'"
                        class="w-6 h-6 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="{{ \App\Models\Setting::value('page_about_s040') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 3: Time in Business -->
              <div x-show="formState.step === 3 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_about_s041') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_about_s042') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value('page_about_s043') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 4: Average Monthly Revenue -->
              <div x-show="formState.step === 4 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_about_s044') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_about_s045') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value('page_about_s046') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 5: Estimated Credit Score -->
              <div x-show="formState.step === 5 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_about_s047') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_about_s048') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value('page_about_s049') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 6: Business Entity Type -->
              <div x-show="formState.step === 6 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_about_s050') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_about_s051') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value('page_about_s052') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 7: Industry / Business Sector -->
              <div x-show="formState.step === 7 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value('page_about_s053') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_about_s054') }}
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
                          <i :data-lucide="{{ \App\Models\Setting::value('page_about_s055') }}" class="w-4 h-4"></i>
                        </div>
                        <span class="font-display font-bold text-xs sm:text-sm text-navy-950" x-text="opt.label"></span>
                      </div>
                      <span
                        :class="formData.industry === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent'"
                        class="w-5 h-5 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="{{ \App\Models\Setting::value('page_about_s056') }}" class="w-3 h-3"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 8: FINAL CONTACT CAPTURE (Business, Name, Email, Mobile)-->
              <div x-show="formState.step === 8 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold mb-2">
                  <i data-lucide="{{ \App\Models\Setting::value('page_about_s057') }}" class="w-3.5 h-3.5"></i>
                  <span>{{ \App\Models\Setting::value('page_about_s058') }}</span>
                </div>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950">
                  {{ \App\Models\Setting::value('page_about_s059') }}
                </h2>
                <p class="text-xs text-slate-500 mt-1 mb-5">
                  {{ \App\Models\Setting::value('page_about_s060') }} <strong class="text-navy-950" x-text="formData.amount"></strong> {{ \App\Models\Setting::value('page_about_s061') }} <strong class="text-navy-950" x-text="formData.purpose"></strong>.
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
                <h3 class="font-display font-extrabold text-xl text-navy-950">{{ \App\Models\Setting::value('page_about_s062') }}</h3>
                <p class="text-xs text-slate-500 max-w-xs mx-auto">
                  {{ \App\Models\Setting::value('page_about_s063') }} <span class="font-bold text-navy-950" x-text="formData.businessName || 'your business'"></span> {{ \App\Models\Setting::value('page_about_s064') }}
                </p>
              </div>

              <!-- INSTANT PRE-QUALIFICATION SUMMARY (STRICTLY RATE-FREE) -->
              <div x-show="formState.isCompleted" x-cloak x-transition.opacity.duration.250ms class="space-y-5">
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
                      <i data-lucide="{{ \App\Models\Setting::value('page_about_s065') }}" class="w-3.5 h-3.5"></i>
                      {{ \App\Models\Setting::value('page_about_s066') }}
                    </span>
                    <h3 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-2">
                      {{ \App\Models\Setting::value('page_about_s067') }} <span x-text="formData.fullName.split(' ')[0]"></span>!
                    </h3>
                  </div>
                  <button type="button" x-on:click="resetForm()" class="text-xs font-bold text-royal-600 hover:underline shrink-0 cursor-pointer">
                    {{ \App\Models\Setting::value('page_about_s068') }}
                  </button>
                </div>

                <!-- Highlighted Approval Capacity Box (NO Rates / NO APRs) -->
                <div class="rounded-2xl bg-gradient-to-br from-navy-950 via-navy-900 to-royal-700 p-5 text-white">
                  <div class="flex items-center justify-between text-xs text-blue-200">
                    <span>{{ \App\Models\Setting::value('page_about_s069') }}</span>
                    <span class="px-2 py-0.5 rounded bg-white/15 text-white font-semibold">{{ \App\Models\Setting::value('page_about_s070') }}</span>
                  </div>
                  <div class="font-display font-extrabold text-2xl sm:text-3xl mt-1" x-text="prequalSummary.estimatedRange"></div>
                  <p class="text-xs text-blue-100 mt-2">
                    {{ \App\Models\Setting::value('page_about_s071') }} <strong class="text-white" x-text="prequalSummary.recommendedProgram"></strong>
                  </p>
                </div>

                <!-- Submitted Profile Summary Grid -->
                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 grid grid-cols-2 gap-3 text-xs">
                  <div>
                    <span class="text-slate-500 block">{{ \App\Models\Setting::value('page_about_s072') }}</span>
                    <span class="font-bold text-navy-950" x-text="formData.businessName + ' (' + formData.entityType + ')'"></span>
                  </div>
                  <div>
                    <span class="text-slate-500 block">{{ \App\Models\Setting::value('page_about_s073') }}</span>
                    <span class="font-bold text-navy-950" x-text="formData.industry + ' • ' + formData.timeInBusiness"></span>
                  </div>
                  <div>
                    <span class="text-slate-500 block">{{ \App\Models\Setting::value('page_about_s074') }}</span>
                    <span class="font-bold text-navy-950" x-text="formData.monthlyRevenue"></span>
                  </div>
                  <div>
                    <span class="text-slate-500 block">{{ \App\Models\Setting::value('page_about_s075') }}</span>
                    <span class="font-bold text-navy-950" x-text="formData.purpose"></span>
                  </div>
                </div>

                <div class="p-3.5 rounded-xl bg-sky-50 border border-blue-200/70 text-xs text-navy-900 leading-relaxed">
                  {{ \App\Models\Setting::value('page_about_s076') }} <strong x-text="formData.phone"></strong> {{ \App\Models\Setting::value('page_about_s077') }} <strong x-text="formData.email"></strong> {{ \App\Models\Setting::value('page_about_s078') }}
                </div>
              </div>

              <!-- Footer Security Lock Note -->
              <p class="text-[11px] text-slate-500 text-center mt-5 pt-4 border-t border-slate-100 flex items-center justify-center gap-1.5">
                <i data-lucide="{{ \App\Models\Setting::value('page_about_s079') }}" class="w-3.5 h-3.5 text-royal-600"></i>
                <span>{{ \App\Models\Setting::value('page_about_s080') }}</span>
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
<section class="py-9 sm:py-12 bg-white border-b border-slate-100"><div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8"><div class="grid md:grid-cols-12 gap-0 overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 shadow-sm items-stretch"><div class="md:col-span-5 min-h-[220px] sm:min-h-[280px]"><img src="{{ asset(\App\Models\Setting::value('page_about_s001')) }}" alt="{{ \App\Models\Setting::value('page_about_s081') }}" loading="lazy" class="w-full h-full min-h-[220px] sm:min-h-[280px] object-cover"></div><div class="md:col-span-7 p-6 sm:p-9 lg:p-12 flex flex-col justify-center"><span class="text-[11px] font-bold uppercase tracking-[.18em] text-royal-600">{{ \App\Models\Setting::value('page_about_s082') }}</span><h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy-950 mt-3">{{ \App\Models\Setting::value('page_about_s083') }}</h2><p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl">{{ \App\Models\Setting::value('page_about_s084') }}</p><a href="{{ route('frontend.about') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700">{{ \App\Models\Setting::value('page_about_s085') }} <i data-lucide="{{ \App\Models\Setting::value('page_about_s086') }}" class="w-4 h-4"></i></a></div></div></div></section>


    <x-trust-strip />

    <!-- Our Story -->
    <section class="py-16 sm:py-20 bg-white border-b border-slate-100">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10">
          <div class="lg:col-span-7 reveal-up">
            <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value('page_about_s087') }}</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
              {{ \App\Models\Setting::value('page_about_s088') }}
            </h2>
            <div class="mt-5 space-y-4">
              <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_about_s089')) !!}
              </p>
              <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_about_s090')) !!}
              </p>
              <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_about_s091')) !!}
              </p>
            </div>
          </div>
          <div class="lg:col-span-5 reveal-up">
            <div class="rounded-2xl bg-gradient-to-br from-navy-950 via-navy-900 to-royal-700 p-6 sm:p-8 text-white">
              <h3 class="font-display font-bold text-lg">{{ \App\Models\Setting::value('page_about_s092') }}</h3>
              <div class="mt-6 space-y-5">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <span class="text-sm text-blue-200">{{ \App\Models\Setting::value('page_about_s093') }}</span>
                  <span class="font-display font-extrabold text-xl">{{ \App\Models\Setting::value('page_about_s094') }}</span>
                </div>
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <span class="text-sm text-blue-200">{{ \App\Models\Setting::value('page_about_s095') }}</span>
                  <span class="font-display font-extrabold text-xl">{{ \App\Models\Setting::value('page_about_s096') }}</span>
                </div>
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <span class="text-sm text-blue-200">{{ \App\Models\Setting::value('page_about_s097') }}</span>
                  <span class="font-display font-extrabold text-xl">{{ \App\Models\Setting::value('page_about_s098') }}</span>
                </div>
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <span class="text-sm text-blue-200">{{ \App\Models\Setting::value('page_about_s099') }}</span>
                  <span class="font-display font-extrabold text-xl">{{ \App\Models\Setting::value('page_about_s100') }}</span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-sm text-blue-200">{{ \App\Models\Setting::value('page_about_s101') }}</span>
                  <span class="font-display font-extrabold text-xl">{{ \App\Models\Setting::value('page_about_s102') }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Core Values -->
    <section class="py-16 sm:py-20 bg-slate-50 border-b border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center mb-12 reveal-up">
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value('page_about_s103') }}</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            {{ \App\Models\Setting::value('page_about_s104') }}
          </h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <div class="reveal-up rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/50 hover:shadow-lg transition">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center mb-4">
              <i data-lucide="{{ \App\Models\Setting::value('page_about_s105') }}" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-base text-navy-950">{{ \App\Models\Setting::value('page_about_s106') }}</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_about_s107')) !!}</p>
          </div>
          <div class="reveal-up rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/50 hover:shadow-lg transition">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center mb-4">
              <i data-lucide="{{ \App\Models\Setting::value('page_about_s108') }}" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-base text-navy-950">{{ \App\Models\Setting::value('page_about_s109') }}</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_about_s110')) !!}</p>
          </div>
          <div class="reveal-up rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/50 hover:shadow-lg transition">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center mb-4">
              <i data-lucide="{{ \App\Models\Setting::value('page_about_s111') }}" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-base text-navy-950">{{ \App\Models\Setting::value('page_about_s112') }}</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_about_s113')) !!}</p>
          </div>
          <div class="reveal-up rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/50 hover:shadow-lg transition">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center mb-4">
              <i data-lucide="{{ \App\Models\Setting::value('page_about_s114') }}" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-base text-navy-950">{{ \App\Models\Setting::value('page_about_s115') }}</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ \App\Models\Setting::value('page_about_s116') }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- How It Works (3-Step Timeline) -->
    <section class="py-16 sm:py-20 lg:py-24 bg-white border-b border-slate-100">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gap-6 reveal-up">
          <div class="max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value('page_about_s117') }}</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
              {{ \App\Models\Setting::value('page_about_s118') }}
            </h2>
          </div>
          <p class="text-sm text-slate-600 max-w-md">
            {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_about_s119')) !!}
          </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 sm:gap-8">
          <div class="reveal-up relative rounded-2xl bg-slate-50 border border-slate-200/80 p-7 sm:p-8">
            <span class="w-10 h-10 rounded-xl bg-navy-950 text-white font-display font-extrabold text-sm flex items-center justify-center mb-6">01</span>
            <h3 class="font-display font-bold text-xl text-navy-950">{{ \App\Models\Setting::value('page_about_s120') }}</h3>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
              {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_about_s121')) !!}
            </p>
          </div>
          <div class="reveal-up relative rounded-2xl bg-slate-50 border border-slate-200/80 p-7 sm:p-8">
            <span class="w-10 h-10 rounded-xl bg-royal-600 text-white font-display font-extrabold text-sm flex items-center justify-center mb-6">02</span>
            <h3 class="font-display font-bold text-xl text-navy-950">{{ \App\Models\Setting::value('page_about_s122') }}</h3>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
              {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_about_s123')) !!}
            </p>
          </div>
          <div class="reveal-up relative rounded-2xl bg-slate-50 border border-slate-200/80 p-7 sm:p-8">
            <span class="w-10 h-10 rounded-xl bg-royal-500 text-white font-display font-extrabold text-sm flex items-center justify-center mb-6">03</span>
            <h3 class="font-display font-bold text-xl text-navy-950">{{ \App\Models\Setting::value('page_about_s124') }}</h3>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
              {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_about_s125')) !!}
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Offices -->
    <section class="py-16 sm:py-20 bg-white">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-12 reveal-up">
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value('page_about_s126') }}</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            {{ \App\Models\Setting::value('page_about_s127') }}
          </h2>
        </div>
        <div class="max-w-md">
          <div class="reveal-up rounded-2xl border border-slate-200/90 bg-slate-50/60 p-6">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center mb-4">
              <i data-lucide="{{ \App\Models\Setting::value('page_about_s128') }}" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-base text-navy-950">{{ \App\Models\Setting::value('page_about_s129') }}</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ \App\Models\Setting::value('page_about_s130') }}<br />{{ \App\Models\Setting::value('page_about_s131') }}</p>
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
              {{ \App\Models\Setting::value('page_about_s132') }}
            </span>
            <h2 class="font-display font-extrabold text-2xl sm:text-3xl tracking-tight">
              {{ \App\Models\Setting::value('page_about_s133') }}
            </h2>
            <p class="mt-3 text-sm sm:text-base text-slate-300 leading-relaxed">
              {!! \App\Models\Setting::richHtml(\App\Models\Setting::value('page_about_s134')) !!}
            </p>
          </div>
          <div class="flex flex-col sm:flex-row gap-3.5 shrink-0 w-full lg:w-auto">
            <button type="button" x-on:click="scrollToForm()" class="px-6 py-3.5 rounded-xl bg-white text-navy-950 hover:bg-blue-50 font-display font-bold text-sm text-center transition cursor-pointer">
              {{ \App\Models\Setting::value('page_about_s135') }}
            </button>
            <a href="tel:8445018662" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-white font-display font-bold text-sm text-center transition">
              {{ \App\Models\Setting::value('page_about_s136') }}
            </a>
          </div>
        </div>
      </div>
    </section>


@endsection

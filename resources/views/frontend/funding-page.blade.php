@extends('layouts.frontend')
@php
    $rel1 = $rels[0]['key'] ?? '';
    $relName1 = $rels[0]['name'] ?? '';
    $rel2 = $rels[1]['key'] ?? '';
    $relName2 = $rels[1]['name'] ?? '';
    $rel3 = $rels[2]['key'] ?? '';
    $relName3 = $rels[2]['name'] ?? '';
    $rel4 = $rels[3]['key'] ?? '';
    $relName4 = $rels[3]['name'] ?? '';
@endphp
@section('title', \App\Models\Setting::value($p . '_meta_title'))
@section('description', \App\Models\Setting::value($p . '_meta_desc'))
@section('canonical', url()->current())
@section('content')
@php($pageFaqs = collect([['q' => (string) \App\Models\Setting::value($p . '_faq_q1'), 'a' => (string) \App\Models\Setting::value($p . '_faq_a1')], ['q' => (string) \App\Models\Setting::value($p . '_faq_q2'), 'a' => (string) \App\Models\Setting::value($p . '_faq_a2')], ['q' => (string) \App\Models\Setting::value($p . '_faq_q3'), 'a' => (string) \App\Models\Setting::value($p . '_faq_a3')], ['q' => (string) \App\Models\Setting::value($p . '_faq_q4'), 'a' => (string) \App\Models\Setting::value($p . '_faq_a4')]])->filter(fn ($f) => trim($f['q']) !== '')->values()->all())
<script>window.TBF_FAQS = @json($pageFaqs);</script>
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn ($item) => ['@type'=>'Question','name'=>$item['q'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$item['a']]], $pageFaqs)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!}</script>

    <!-- HERO WITH PRE-QUAL FORM -->
    <section id="prequal-form" class="hero-mesh grid-subtle relative overflow-hidden pt-10 pb-16 sm:pt-14 sm:pb-20 border-b border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-12 gap-10 items-center">
          <div class="lg:col-span-6 hero-animate">
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 mb-5 flex-wrap"><a href="{{ route('frontend.home') }}" class="hover:text-royal-600 transition">{{ \App\Models\Setting::value($p . '_s002') }}</a><i data-lucide="{{ \App\Models\Setting::value($p . '_s003') }}" class="w-3.5 h-3.5 text-slate-300"></i><a href="{{ route('frontend.home') }}#funding-options" class="hover:text-royal-600 transition">{{ \App\Models\Setting::value($p . '_s004') }}</a><i data-lucide="{{ \App\Models\Setting::value($p . '_s005') }}" class="w-3.5 h-3.5 text-slate-300"></i><span class="text-navy-950 font-semibold">{{ \App\Models\Setting::value($p . '_s006') }}</span></nav>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-blue-200/80 shadow-xs mb-6">
              <span class="w-2 h-2 rounded-full bg-royal-600"></span>
              <span class="text-[11px] sm:text-xs font-bold tracking-wide text-navy-900 uppercase">{{ \App\Models\Setting::value($p . '_s007') }}</span>
            </div>
            <h1 class="font-display font-extrabold text-3xl sm:text-5xl text-navy-950 tracking-tight leading-[1.12]">
              {{ \App\Models\Setting::value($p . '_s008') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal-700 to-royal-500">{{ \App\Models\Setting::value($p . '_s009') }}</span>
            </h1>
            <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
              {{!! \App\Models\Setting::richHtml(\App\Models\Setting::value($p . '_s010')) !!}}
            </p>
            <div class="mt-7 grid grid-cols-3 gap-3 max-w-xl">
              <div class="rounded-xl bg-white border border-slate-200/90 px-4 py-3">
                <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                  <i data-lucide="{{ \App\Models\Setting::value($p . '_s011') }}" class="w-3.5 h-3.5 text-royal-600"></i> {{ \App\Models\Setting::value($p . '_s012') }}
                </div>
                <div class="font-display font-extrabold text-sm sm:text-base text-navy-950 mt-1">{{ \App\Models\Setting::value($p . '_s013') }}</div>
              </div>
              <div class="rounded-xl bg-white border border-slate-200/90 px-4 py-3">
                <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                  <i data-lucide="{{ \App\Models\Setting::value($p . '_s014') }}" class="w-3.5 h-3.5 text-royal-600"></i> {{ \App\Models\Setting::value($p . '_s015') }}
                </div>
                <div class="font-display font-extrabold text-sm sm:text-base text-navy-950 mt-1">{{ \App\Models\Setting::value($p . '_s016') }}</div>
              </div>
              <div class="rounded-xl bg-white border border-slate-200/90 px-4 py-3">
                <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                  <i data-lucide="{{ \App\Models\Setting::value($p . '_s017') }}" class="w-3.5 h-3.5 text-royal-600"></i> {{ \App\Models\Setting::value($p . '_s018') }}
                </div>
                <div class="font-display font-extrabold text-sm sm:text-base text-navy-950 mt-1">{{ \App\Models\Setting::value($p . '_s019') }}</div>
              </div>
            </div>
            <div class="mt-7 flex flex-wrap gap-3">
              <button type="button" x-on:click="scrollToForm()" class="px-6 py-3.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-display font-bold text-sm shadow-md shadow-royal-600/20 transition inline-flex items-center gap-2 cursor-pointer">
                <span>{{ \App\Models\Setting::value($p . '_s020') }}</span>
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s021') }}" class="w-4 h-4"></i>
              </button>
              <a href="tel:8445018662" class="px-6 py-3.5 rounded-xl bg-white border border-slate-200 hover:border-royal-400 text-navy-950 font-display font-bold text-sm transition inline-flex items-center gap-2">
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s022') }}" class="w-4 h-4 text-royal-600"></i>
                {{ \App\Models\Setting::value($p . '_s023') }}
              </a>
            </div>
            <div class="mt-8 grid grid-cols-3 gap-4 sm:gap-6 max-w-lg pt-6 border-t border-slate-200/80">
              <div>
                <div class="font-display font-extrabold text-xl sm:text-2xl text-navy-950">{{ \App\Models\Setting::value($p . '_s024') }}</div>
                <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">{{ \App\Models\Setting::value($p . '_s025') }}</div>
              </div>
              <div>
                <div class="font-display font-extrabold text-xl sm:text-2xl text-royal-600">{{ \App\Models\Setting::value($p . '_s026') }}</div>
                <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">{{ \App\Models\Setting::value($p . '_s027') }}</div>
              </div>
              <div>
                <div class="font-display font-extrabold text-xl sm:text-2xl text-navy-950">{{ \App\Models\Setting::value($p . '_s028') }}</div>
                <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">{{ \App\Models\Setting::value($p . '_s029') }}</div>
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
                      <i data-lucide="{{ \App\Models\Setting::value($p . '_s030') }}" class="w-3.5 h-3.5"></i>
                      <span>{{ \App\Models\Setting::value($p . '_s031') }}</span>
                    </button>
                    <span x-show="formState.step === 1" class="inline-flex items-center gap-1.5 text-xs font-bold text-royal-600">
                      <i data-lucide="{{ \App\Models\Setting::value($p . '_s032') }}" class="w-3.5 h-3.5"></i>
                      <span>{{ \App\Models\Setting::value($p . '_s033') }}</span>
                    </span>
                  </div>

                  <span class="text-xs font-bold text-slate-500">
                    {{ \App\Models\Setting::value($p . '_s034') }} <span class="text-navy-950" x-text="formState.step"></span> {{ \App\Models\Setting::value($p . '_s035') }}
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
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value($p . '_s036') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value($p . '_s037') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value($p . '_s038') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 2: Purpose of Funding -->
              <div x-show="formState.step === 2 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value($p . '_s039') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value($p . '_s040') }}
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
                          <i :data-lucide="{{ \App\Models\Setting::value($p . '_s041') }}" class="w-4 h-4"></i>
                        </div>
                        <span class="font-display font-bold text-sm sm:text-base text-navy-950" x-text="opt.label"></span>
                      </div>
                      <span
                        :class="formData.purpose === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent'"
                        class="w-6 h-6 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="{{ \App\Models\Setting::value($p . '_s042') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 3: Time in Business -->
              <div x-show="formState.step === 3 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value($p . '_s043') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value($p . '_s044') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value($p . '_s045') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 4: Average Monthly Revenue -->
              <div x-show="formState.step === 4 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value($p . '_s046') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value($p . '_s047') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value($p . '_s048') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 5: Estimated Credit Score -->
              <div x-show="formState.step === 5 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value($p . '_s049') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value($p . '_s050') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value($p . '_s051') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 6: Business Entity Type -->
              <div x-show="formState.step === 6 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value($p . '_s052') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value($p . '_s053') }}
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
                        <i data-lucide="{{ \App\Models\Setting::value($p . '_s054') }}" class="w-3.5 h-3.5"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 7: Industry / Business Sector -->
              <div x-show="formState.step === 7 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-royal-600">{{ \App\Models\Setting::value($p . '_s055') }}</span>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-1 mb-5">
                  {{ \App\Models\Setting::value($p . '_s056') }}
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
                          <i :data-lucide="{{ \App\Models\Setting::value($p . '_s057') }}" class="w-4 h-4"></i>
                        </div>
                        <span class="font-display font-bold text-xs sm:text-sm text-navy-950" x-text="opt.label"></span>
                      </div>
                      <span
                        :class="formData.industry === opt.value ? 'bg-royal-600 text-white border-royal-600' : 'border-slate-300 text-transparent'"
                        class="w-5 h-5 rounded-full border flex items-center justify-center shrink-0 transition"
                      >
                        <i data-lucide="{{ \App\Models\Setting::value($p . '_s058') }}" class="w-3 h-3"></i>
                      </span>
                    </button>
                  </template>
                </div>
              </div>

              <!-- STEP 8: FINAL CONTACT CAPTURE (Business, Name, Email, Mobile)-->
              <div x-show="formState.step === 8 && !formState.isProcessing && !formState.isCompleted" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold mb-2">
                  <i data-lucide="{{ \App\Models\Setting::value($p . '_s059') }}" class="w-3.5 h-3.5"></i>
                  <span>{{ \App\Models\Setting::value($p . '_s060') }}</span>
                </div>
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950">
                  {{ \App\Models\Setting::value($p . '_s061') }}
                </h2>
                <p class="text-xs text-slate-500 mt-1 mb-5">
                  {{ \App\Models\Setting::value($p . '_s062') }} <strong class="text-navy-950" x-text="formData.amount"></strong> {{ \App\Models\Setting::value($p . '_s063') }} <strong class="text-navy-950" x-text="formData.purpose"></strong>.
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
                <h3 class="font-display font-extrabold text-xl text-navy-950">{{ \App\Models\Setting::value($p . '_s064') }}</h3>
                <p class="text-xs text-slate-500 max-w-xs mx-auto">
                  {{ \App\Models\Setting::value($p . '_s065') }} <span class="font-bold text-navy-950" x-text="formData.businessName || 'your business'"></span> {{ \App\Models\Setting::value($p . '_s066') }}
                </p>
              </div>

              <!-- INSTANT PRE-QUALIFICATION SUMMARY (STRICTLY RATE-FREE) -->
              <div x-show="formState.isCompleted" x-cloak x-transition.opacity.duration.250ms class="space-y-5">
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
                      <i data-lucide="{{ \App\Models\Setting::value($p . '_s067') }}" class="w-3.5 h-3.5"></i>
                      {{ \App\Models\Setting::value($p . '_s068') }}
                    </span>
                    <h3 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950 mt-2">
                      {{ \App\Models\Setting::value($p . '_s069') }} <span x-text="formData.fullName.split(' ')[0]"></span>!
                    </h3>
                  </div>
                  <button type="button" x-on:click="resetForm()" class="text-xs font-bold text-royal-600 hover:underline shrink-0 cursor-pointer">
                    {{ \App\Models\Setting::value($p . '_s070') }}
                  </button>
                </div>

                <!-- Highlighted Approval Capacity Box (NO Rates / NO APRs) -->
                <div class="rounded-2xl bg-gradient-to-br from-navy-950 via-navy-900 to-royal-700 p-5 text-white">
                  <div class="flex items-center justify-between text-xs text-blue-200">
                    <span>{{ \App\Models\Setting::value($p . '_s071') }}</span>
                    <span class="px-2 py-0.5 rounded bg-white/15 text-white font-semibold">{{ \App\Models\Setting::value($p . '_s072') }}</span>
                  </div>
                  <div class="font-display font-extrabold text-2xl sm:text-3xl mt-1" x-text="prequalSummary.estimatedRange"></div>
                  <p class="text-xs text-blue-100 mt-2">
                    {{ \App\Models\Setting::value($p . '_s073') }} <strong class="text-white" x-text="prequalSummary.recommendedProgram"></strong>
                  </p>
                </div>

                <!-- Submitted Profile Summary Grid -->
                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 grid grid-cols-2 gap-3 text-xs">
                  <div>
                    <span class="text-slate-400 block">{{ \App\Models\Setting::value($p . '_s074') }}</span>
                    <span class="font-bold text-navy-950" x-text="formData.businessName + ' (' + formData.entityType + ')'"></span>
                  </div>
                  <div>
                    <span class="text-slate-400 block">{{ \App\Models\Setting::value($p . '_s075') }}</span>
                    <span class="font-bold text-navy-950" x-text="formData.industry + ' • ' + formData.timeInBusiness"></span>
                  </div>
                  <div>
                    <span class="text-slate-400 block">{{ \App\Models\Setting::value($p . '_s076') }}</span>
                    <span class="font-bold text-navy-950" x-text="formData.monthlyRevenue"></span>
                  </div>
                  <div>
                    <span class="text-slate-400 block">{{ \App\Models\Setting::value($p . '_s077') }}</span>
                    <span class="font-bold text-navy-950" x-text="formData.purpose"></span>
                  </div>
                </div>

                <div class="p-3.5 rounded-xl bg-sky-50 border border-blue-200/70 text-xs text-navy-900 leading-relaxed">
                  {{ \App\Models\Setting::value($p . '_s078') }} <strong x-text="formData.phone"></strong> {{ \App\Models\Setting::value($p . '_s079') }} <strong x-text="formData.email"></strong> {{ \App\Models\Setting::value($p . '_s080') }}
                </div>
              </div>

              <!-- Footer Security Lock Note -->
              <p class="text-[11px] text-slate-400 text-center mt-5 pt-4 border-t border-slate-100 flex items-center justify-center gap-1.5">
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s081') }}" class="w-3.5 h-3.5 text-royal-600"></i>
                <span>{{ \App\Models\Setting::value($p . '_s082') }}</span>
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
<section class="py-9 sm:py-12 bg-white border-b border-slate-100"><div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8"><div class="grid md:grid-cols-12 gap-0 overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 shadow-sm items-stretch"><div class="md:col-span-5 min-h-[220px] sm:min-h-[280px]"><img src="{{ asset(\App\Models\Setting::value($p . '_s001')) }}" alt="{{ \App\Models\Setting::value($p . '_s083') }}" loading="lazy" class="w-full h-full min-h-[220px] sm:min-h-[280px] object-cover"></div><div class="md:col-span-7 p-6 sm:p-9 lg:p-12 flex flex-col justify-center"><span class="text-[11px] font-bold uppercase tracking-[.18em] text-royal-600">{{ \App\Models\Setting::value($p . '_s084') }}</span><h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy-950 mt-3">{{ \App\Models\Setting::value($p . '_s085') }}</h2><p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl">{{ \App\Models\Setting::value($p . '_s086') }}</p><a href="{{ route('frontend.about') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700">{{ \App\Models\Setting::value($p . '_s087') }} <i data-lucide="{{ \App\Models\Setting::value($p . '_s088') }}" class="w-4 h-4"></i></a></div></div></div></section>


    <x-trust-strip />

    <!-- Overview -->
    <section class="py-16 sm:py-20 bg-white border-b border-slate-100">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10">
          <div class="lg:col-span-7 reveal-up">
            <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value($p . '_s089') }}</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
              {{ \App\Models\Setting::value($p . '_s090') }}
            </h2>
            <div class="mt-5 space-y-4">
<p class="text-sm sm:text-base text-slate-600 leading-relaxed">{{!! \App\Models\Setting::richHtml(\App\Models\Setting::value($p . '_s091')) !!}}</p>
<p class="text-sm sm:text-base text-slate-600 leading-relaxed">{{!! \App\Models\Setting::richHtml(\App\Models\Setting::value($p . '_s092')) !!}}</p>
            </div>
          </div>
          <div class="lg:col-span-5 reveal-up">
            <div class="rounded-2xl bg-gradient-to-br from-navy-950 via-navy-900 to-royal-700 p-6 sm:p-7 text-white">
              <h3 class="font-display font-bold text-base">{{ \App\Models\Setting::value($p . '_s093') }}</h3>
              <ul class="mt-4 space-y-2.5 text-sm text-blue-100">
                  <li class="flex items-center gap-2">
                    <i data-lucide="{{ \App\Models\Setting::value($p . '_s094') }}" class="w-4 h-4 text-royal-600 shrink-0"></i>
                    <span>{{ \App\Models\Setting::value($p . '_s095') }}</span>
                  </li>
                  <li class="flex items-center gap-2">
                    <i data-lucide="{{ \App\Models\Setting::value($p . '_s096') }}" class="w-4 h-4 text-royal-600 shrink-0"></i>
                    <span>{{ \App\Models\Setting::value($p . '_s097') }}</span>
                  </li>
                  <li class="flex items-center gap-2">
                    <i data-lucide="{{ \App\Models\Setting::value($p . '_s098') }}" class="w-4 h-4 text-royal-600 shrink-0"></i>
                    <span>{{ \App\Models\Setting::value($p . '_s099') }}</span>
                  </li>
              </ul>
              <button type="button" x-on:click="scrollToForm()" class="mt-6 w-full py-3 rounded-xl bg-white text-navy-950 hover:bg-blue-50 font-display font-bold text-sm transition cursor-pointer">
                {{ \App\Models\Setting::value($p . '_s100') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Key Benefits -->
    <section class="py-16 sm:py-20 bg-slate-50 border-b border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center mb-12 reveal-up">
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value($p . '_s101') }}</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            {{ \App\Models\Setting::value($p . '_s102') }}
          </h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <div class="reveal-up rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/50 hover:shadow-lg transition">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center mb-4">
              <i data-lucide="{{ \App\Models\Setting::value($p . '_s103') }}" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-base text-navy-950">{{ \App\Models\Setting::value($p . '_s104') }}</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ \App\Models\Setting::value($p . '_s105') }}</p>
          </div>
          <div class="reveal-up rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/50 hover:shadow-lg transition">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center mb-4">
              <i data-lucide="{{ \App\Models\Setting::value($p . '_s106') }}" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-base text-navy-950">{{ \App\Models\Setting::value($p . '_s107') }}</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ \App\Models\Setting::value($p . '_s108') }}</p>
          </div>
          <div class="reveal-up rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/50 hover:shadow-lg transition">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center mb-4">
              <i data-lucide="{{ \App\Models\Setting::value($p . '_s109') }}" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-base text-navy-950">{{ \App\Models\Setting::value($p . '_s110') }}</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ \App\Models\Setting::value($p . '_s111') }}</p>
          </div>
          <div class="reveal-up rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/50 hover:shadow-lg transition">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center mb-4">
              <i data-lucide="{{ \App\Models\Setting::value($p . '_s112') }}" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-base text-navy-950">{{ \App\Models\Setting::value($p . '_s113') }}</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ \App\Models\Setting::value($p . '_s114') }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Common Uses -->
    <section class="py-16 sm:py-20 bg-white border-b border-slate-100">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-12 reveal-up">
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value($p . '_s115') }}</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            {{ \App\Models\Setting::value($p . '_s116') }}
          </h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <div class="reveal-up rounded-2xl bg-slate-50 border border-slate-200/80 p-6 hover:border-royal-400/60 transition">
            <div class="flex items-center gap-3 mb-3">
              <div class="w-9 h-9 rounded-lg bg-white text-royal-600 flex items-center justify-center shadow-xs">
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s117') }}" class="w-4 h-4"></i>
              </div>
              <h3 class="font-display font-bold text-sm text-navy-950">{{ \App\Models\Setting::value($p . '_s118') }}</h3>
            </div>
            <p class="text-sm text-slate-600 leading-relaxed">{{ \App\Models\Setting::value($p . '_s119') }}</p>
          </div>
          <div class="reveal-up rounded-2xl bg-slate-50 border border-slate-200/80 p-6 hover:border-royal-400/60 transition">
            <div class="flex items-center gap-3 mb-3">
              <div class="w-9 h-9 rounded-lg bg-white text-royal-600 flex items-center justify-center shadow-xs">
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s120') }}" class="w-4 h-4"></i>
              </div>
              <h3 class="font-display font-bold text-sm text-navy-950">{{ \App\Models\Setting::value($p . '_s121') }}</h3>
            </div>
            <p class="text-sm text-slate-600 leading-relaxed">{{ \App\Models\Setting::value($p . '_s122') }}</p>
          </div>
          <div class="reveal-up rounded-2xl bg-slate-50 border border-slate-200/80 p-6 hover:border-royal-400/60 transition">
            <div class="flex items-center gap-3 mb-3">
              <div class="w-9 h-9 rounded-lg bg-white text-royal-600 flex items-center justify-center shadow-xs">
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s123') }}" class="w-4 h-4"></i>
              </div>
              <h3 class="font-display font-bold text-sm text-navy-950">{{ \App\Models\Setting::value($p . '_s124') }}</h3>
            </div>
            <p class="text-sm text-slate-600 leading-relaxed">{{ \App\Models\Setting::value($p . '_s125') }}</p>
          </div>
          <div class="reveal-up rounded-2xl bg-slate-50 border border-slate-200/80 p-6 hover:border-royal-400/60 transition">
            <div class="flex items-center gap-3 mb-3">
              <div class="w-9 h-9 rounded-lg bg-white text-royal-600 flex items-center justify-center shadow-xs">
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s126') }}" class="w-4 h-4"></i>
              </div>
              <h3 class="font-display font-bold text-sm text-navy-950">{{ \App\Models\Setting::value($p . '_s127') }}</h3>
            </div>
            <p class="text-sm text-slate-600 leading-relaxed">{{ \App\Models\Setting::value($p . '_s128') }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Requirements -->
    <section class="py-16 sm:py-20 bg-slate-50 border-b border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
          <div class="lg:col-span-5 reveal-up">
            <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value($p . '_s129') }}</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
              {{ \App\Models\Setting::value($p . '_s130') }}
            </h2>
            <p class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">
              {{!! \App\Models\Setting::richHtml(\App\Models\Setting::value($p . '_s131')) !!}}
            </p>
          </div>
          <div class="lg:col-span-7 reveal-up">
            <div class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8">
              <ul class="space-y-3.5">
              <li class="flex items-start gap-2.5 text-sm text-slate-700">
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s132') }}" class="w-4 h-4 text-royal-600 shrink-0 mt-0.5"></i>
                <span>{{ \App\Models\Setting::value($p . '_s133') }}</span>
              </li>
              <li class="flex items-start gap-2.5 text-sm text-slate-700">
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s134') }}" class="w-4 h-4 text-royal-600 shrink-0 mt-0.5"></i>
                <span>{{ \App\Models\Setting::value($p . '_s135') }}</span>
              </li>
              <li class="flex items-start gap-2.5 text-sm text-slate-700">
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s136') }}" class="w-4 h-4 text-royal-600 shrink-0 mt-0.5"></i>
                <span>{{ \App\Models\Setting::value($p . '_s137') }}</span>
              </li>
              <li class="flex items-start gap-2.5 text-sm text-slate-700">
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s138') }}" class="w-4 h-4 text-royal-600 shrink-0 mt-0.5"></i>
                <span>{{ \App\Models\Setting::value($p . '_s139') }}</span>
              </li>
              <li class="flex items-start gap-2.5 text-sm text-slate-700">
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s140') }}" class="w-4 h-4 text-royal-600 shrink-0 mt-0.5"></i>
                <span>{{ \App\Models\Setting::value($p . '_s141') }}</span>
              </li>
              </ul>
              <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
                <button type="button" x-on:click="scrollToForm()" class="flex-1 py-3 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-display font-bold text-sm transition cursor-pointer">
                  {{ \App\Models\Setting::value($p . '_s142') }}
                </button>
                <a href="tel:8445018662" class="flex-1 py-3 rounded-xl border border-slate-200 hover:border-royal-400 text-navy-950 font-display font-bold text-sm text-center transition">
                  {{ \App\Models\Setting::value($p . '_s143') }}
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- How It Works (3-Step Timeline) -->
    <section class="py-16 sm:py-20 lg:py-24 bg-white border-b border-slate-100">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gap-6 reveal-up">
          <div class="max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value($p . '_s144') }}</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
              {{ \App\Models\Setting::value($p . '_s145') }}
            </h2>
          </div>
          <p class="text-sm text-slate-600 max-w-md">
            {{!! \App\Models\Setting::richHtml(\App\Models\Setting::value($p . '_s146')) !!}}
          </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 sm:gap-8">
          <div class="reveal-up relative rounded-2xl bg-slate-50 border border-slate-200/80 p-7 sm:p-8">
            <span class="w-10 h-10 rounded-xl bg-navy-950 text-white font-display font-extrabold text-sm flex items-center justify-center mb-6">01</span>
            <h3 class="font-display font-bold text-xl text-navy-950">{{ \App\Models\Setting::value($p . '_s147') }}</h3>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
              {{!! \App\Models\Setting::richHtml(\App\Models\Setting::value($p . '_s148')) !!}}
            </p>
          </div>
          <div class="reveal-up relative rounded-2xl bg-slate-50 border border-slate-200/80 p-7 sm:p-8">
            <span class="w-10 h-10 rounded-xl bg-royal-600 text-white font-display font-extrabold text-sm flex items-center justify-center mb-6">02</span>
            <h3 class="font-display font-bold text-xl text-navy-950">{{ \App\Models\Setting::value($p . '_s149') }}</h3>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
              {{!! \App\Models\Setting::richHtml(\App\Models\Setting::value($p . '_s150')) !!}}
            </p>
          </div>
          <div class="reveal-up relative rounded-2xl bg-slate-50 border border-slate-200/80 p-7 sm:p-8">
            <span class="w-10 h-10 rounded-xl bg-royal-500 text-white font-display font-extrabold text-sm flex items-center justify-center mb-6">03</span>
            <h3 class="font-display font-bold text-xl text-navy-950">{{ \App\Models\Setting::value($p . '_s151') }}</h3>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
              {{!! \App\Models\Setting::richHtml(\App\Models\Setting::value($p . '_s152')) !!}}
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Interactive Accordion FAQ -->
    <section class="py-16 sm:py-20 lg:py-28 bg-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal-up">
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value($p . '_s153') }}</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            {{ \App\Models\Setting::value($p . '_s154') }}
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
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s155') }}" class="w-5 h-5 text-royal-600 shrink-0 transition-transform duration-200" :class="activeFaq === idx ? 'rotate-180' : ''"></i>
              </button>
              <div x-show="activeFaq === idx" x-collapse class="px-5 sm:px-6 pb-6 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-4" x-text="faq.a"></div>
            </div>
          </template>
        </div>
      </div>
    </section>

    <!-- Related Programs -->
    <section class="py-16 sm:py-20 bg-slate-50 border-t border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6 reveal-up">
          <div>
            <span class="text-xs font-bold uppercase tracking-widest text-royal-600">{{ \App\Models\Setting::value($p . '_s156') }}</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
              {{ \App\Models\Setting::value($p . '_s157') }}
            </h2>
          </div>
          <a href="{{ route('frontend.home') }}#funding-options" class="inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700 transition">
            {{ \App\Models\Setting::value($p . '_s158') }}
            <i data-lucide="{{ \App\Models\Setting::value($p . '_s159') }}" class="w-4 h-4"></i>
          </a>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
          <div class="reveal-up group rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/60 hover:shadow-xl hover:shadow-royal-600/5 transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-5">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center group-hover:bg-royal-600 group-hover:text-white transition">
                  <i data-lucide="{{ \App\Models\Setting::value($p . '_s160') }}" class="w-6 h-6"></i>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-royal-700 text-xs font-bold">{{ \App\Models\Setting::value($p . '_s161') }}</span>
              </div>
              <h3 class="font-display font-bold text-xl text-navy-950">{{ \App\Models\Setting::value($p . '_s162') }}</h3>
              <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">{{!! \App\Models\Setting::richHtml(\App\Models\Setting::value($p . '_s163')) !!}}</p>
              <ul class="mt-5 space-y-2 text-xs font-medium text-slate-700 border-t border-slate-100 pt-4">
                    <li class="flex items-center gap-2">
                      <i data-lucide="{{ \App\Models\Setting::value($p . '_s164') }}" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>{{ \App\Models\Setting::value($p . '_s165') }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="{{ \App\Models\Setting::value($p . '_s166') }}" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>{{ \App\Models\Setting::value($p . '_s167') }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="{{ \App\Models\Setting::value($p . '_s168') }}" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>{{ \App\Models\Setting::value($p . '_s169') }}</span>
                    </li>
              </ul>
            </div>
            <div class="mt-7 flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
              <button
                type="button"
                x-on:click="selectProgramAndScroll('{{ $relName1 }}')"
                class="inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700 cursor-pointer"
              >
                <span>{{ \App\Models\Setting::value($p . '_s170') }}</span>
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s171') }}" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
              </button>
              <a href="{{ route('frontend.funding_options.' . $rel1) }}" class="text-xs font-semibold text-slate-400 hover:text-navy-950 transition">{{ \App\Models\Setting::value($p . '_s172') }}</a>
            </div>
          </div>
          <div class="reveal-up group rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/60 hover:shadow-xl hover:shadow-royal-600/5 transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-5">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center group-hover:bg-royal-600 group-hover:text-white transition">
                  <i data-lucide="{{ \App\Models\Setting::value($p . '_s173') }}" class="w-6 h-6"></i>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-royal-700 text-xs font-bold">{{ \App\Models\Setting::value($p . '_s174') }}</span>
              </div>
              <h3 class="font-display font-bold text-xl text-navy-950">{{ \App\Models\Setting::value($p . '_s175') }}</h3>
              <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">{{!! \App\Models\Setting::richHtml(\App\Models\Setting::value($p . '_s176')) !!}}</p>
              <ul class="mt-5 space-y-2 text-xs font-medium text-slate-700 border-t border-slate-100 pt-4">
                    <li class="flex items-center gap-2">
                      <i data-lucide="{{ \App\Models\Setting::value($p . '_s177') }}" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>{{ \App\Models\Setting::value($p . '_s178') }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="{{ \App\Models\Setting::value($p . '_s179') }}" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>{{ \App\Models\Setting::value($p . '_s180') }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="{{ \App\Models\Setting::value($p . '_s181') }}" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>{{ \App\Models\Setting::value($p . '_s182') }}</span>
                    </li>
              </ul>
            </div>
            <div class="mt-7 flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
              <button
                type="button"
                x-on:click="selectProgramAndScroll('{{ $relName2 }}')"
                class="inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700 cursor-pointer"
              >
                <span>{{ \App\Models\Setting::value($p . '_s183') }}</span>
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s184') }}" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
              </button>
              <a href="{{ route('frontend.funding_options.' . $rel2) }}" class="text-xs font-semibold text-slate-400 hover:text-navy-950 transition">{{ \App\Models\Setting::value($p . '_s185') }}</a>
            </div>
          </div>
          <div class="reveal-up group rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-7 hover:border-royal-500/60 hover:shadow-xl hover:shadow-royal-600/5 transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-5">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center group-hover:bg-royal-600 group-hover:text-white transition">
                  <i data-lucide="{{ \App\Models\Setting::value($p . '_s186') }}" class="w-6 h-6"></i>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-royal-700 text-xs font-bold">{{ \App\Models\Setting::value($p . '_s187') }}</span>
              </div>
              <h3 class="font-display font-bold text-xl text-navy-950">{{ \App\Models\Setting::value($p . '_s188') }}</h3>
              <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">{{!! \App\Models\Setting::richHtml(\App\Models\Setting::value($p . '_s189')) !!}}</p>
              <ul class="mt-5 space-y-2 text-xs font-medium text-slate-700 border-t border-slate-100 pt-4">
                    <li class="flex items-center gap-2">
                      <i data-lucide="{{ \App\Models\Setting::value($p . '_s190') }}" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>{{ \App\Models\Setting::value($p . '_s191') }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="{{ \App\Models\Setting::value($p . '_s192') }}" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>{{ \App\Models\Setting::value($p . '_s193') }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                      <i data-lucide="{{ \App\Models\Setting::value($p . '_s194') }}" class="w-4 h-4 text-royal-600 shrink-0"></i>
                      <span>{{ \App\Models\Setting::value($p . '_s195') }}</span>
                    </li>
              </ul>
            </div>
            <div class="mt-7 flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
              <button
                type="button"
                x-on:click="selectProgramAndScroll('{{ $relName3 }}')"
                class="inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700 cursor-pointer"
              >
                <span>{{ \App\Models\Setting::value($p . '_s196') }}</span>
                <i data-lucide="{{ \App\Models\Setting::value($p . '_s197') }}" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
              </button>
              <a href="{{ route('frontend.funding_options.' . $rel3) }}" class="text-xs font-semibold text-slate-400 hover:text-navy-950 transition">{{ \App\Models\Setting::value($p . '_s198') }}</a>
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
              {{ \App\Models\Setting::value($p . '_s199') }}
            </span>
            <h2 class="font-display font-extrabold text-2xl sm:text-3xl tracking-tight">
              {{ \App\Models\Setting::value($p . '_s200') }}
            </h2>
            <p class="mt-3 text-sm sm:text-base text-slate-300 leading-relaxed">
              {{!! \App\Models\Setting::richHtml(\App\Models\Setting::value($p . '_s201')) !!}}
            </p>
          </div>
          <div class="flex flex-col sm:flex-row gap-3.5 shrink-0 w-full lg:w-auto">
            <button type="button" x-on:click="scrollToForm()" class="px-6 py-3.5 rounded-xl bg-white text-navy-950 hover:bg-blue-50 font-display font-bold text-sm text-center transition cursor-pointer">
              {{ \App\Models\Setting::value($p . '_s202') }}
            </button>
            <a href="tel:8445018662" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-white font-display font-bold text-sm text-center transition">
              {{ \App\Models\Setting::value($p . '_s203') }}
            </a>
          </div>
        </div>
      </div>
    </section>
@endsection

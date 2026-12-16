<!doctype html>
<html lang="en-US" class="scroll-smooth">
@php
    $siteUrl = rtrim(config('app.url') ?: request()->getSchemeAndHttpHost(), '/');
    $seoTitle = trim($__env->yieldContent('title', $seoTitle ?? \App\Models\Setting::value('default_title') ?? 'Trust Bridge Funding | Business Funding Options'));
    $seoDescription = trim($__env->yieldContent('description', $seoDescription ?? \App\Models\Setting::value('default_description') ?? 'Explore tailored business funding options with Trust Bridge Funding. Start with a soft-inquiry eligibility check.'));
    $seoCanonical = trim($__env->yieldContent('canonical', request()->url()));
    $seoImage = trim($__env->yieldContent('og_image', asset('images/blog-owner-shop.jpg')));

    $brandName = \App\Models\Setting::brandName();
    $brandLines = \App\Models\Setting::brandLines();
    $headerLogo = \App\Models\Setting::imageUrl('header_logo');
    $footerLogo = \App\Models\Setting::imageUrl('footer_logo') ?? $headerLogo;
    $phone = (string) (\App\Models\Setting::value('phone') ?? '');
    $phoneHref = 'tel:'.preg_replace('/[^0-9+]/', '', $phone);
    $email = (string) (\App\Models\Setting::value('email') ?? '');
    $address = (string) (\App\Models\Setting::value('address') ?? '');
    $footerAbout = (string) (\App\Models\Setting::value('about') ?? '');
    $footerDisclosure = (string) (\App\Models\Setting::value('disclosure') ?? '');
    $footerCopyright = (string) (\App\Models\Setting::value('copyright') ?? '');
    $footerMinimalDisclaimer = (string) (\App\Models\Setting::value('minimal_disclaimer') ?? '');

    $phoneE164 = preg_replace('/\D/', '', $phone);
    if (strlen($phoneE164) === 10) {
        $phoneE164 = '+1'.$phoneE164;
    }
    $brandLogoJsonLd = $headerLogo ?? asset('images/trust-bridge-mark.svg');

    $socials = [];
    foreach (['facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'twitter' => 'X', 'instagram' => 'Instagram'] as $socialKey => $socialLabel) {
        $socialUrl = \App\Models\Setting::value($socialKey);
        if (filled($socialUrl)) {
            $socials[] = ['url' => $socialUrl, 'label' => $socialLabel, 'icon' => $socialKey];
        }
    }
@endphp
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $seoTitle }}</title>
  <meta name="description" content="{{ $seoDescription }}">
  <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
  <meta name="author" content="Trust Bridge Funding">
  <link rel="canonical" href="{{ $seoCanonical }}">
  <link rel="alternate" hreflang="en-US" href="{{ $seoCanonical }}">
  <meta name="theme-color" content="#061021">
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:site_name" content="Trust Bridge Funding">
  <meta property="og:locale" content="en_US">
  <meta property="og:title" content="{{ $seoTitle }}">
  <meta property="og:description" content="{{ $seoDescription }}">
  <meta property="og:url" content="{{ $seoCanonical }}">
  <meta property="og:image" content="{{ $seoImage }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $seoTitle }}">
  <meta name="twitter:description" content="{{ $seoDescription }}">
  <meta name="twitter:image" content="{{ $seoImage }}">
  @if (\App\Models\Setting::imageUrl('favicon'))
    <link rel="icon" href="{{ \App\Models\Setting::imageUrl('favicon') }}">
  @else
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/trust-bridge-mark.svg') }}">
  @endif
  @fonts
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @if (config('services.turnstile.site_key'))
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  @endif
  <script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
      ['@type'=>'Organization','@id'=>$siteUrl.'/#organization','name'=>$brandName,'url'=>$siteUrl,'logo'=>$brandLogoJsonLd,'telephone'=>$phoneE164,'email'=>$email,'address'=>['@type'=>'PostalAddress','streetAddress'=>$address,'addressCountry'=>'US']],
      ['@type'=>'FinancialService','@id'=>$siteUrl.'/#financial-service','name'=>$brandName,'url'=>$siteUrl,'provider'=>['@id'=>$siteUrl.'/#organization'],'areaServed'=>['@type'=>'Country','name'=>'United States'],'telephone'=>$phoneE164],
      ['@type'=>'WebSite','@id'=>$siteUrl.'/#website','url'=>$siteUrl.'/','name'=>'Trust Bridge Funding','publisher'=>['@id'=>$siteUrl.'/#organization'],'inLanguage'=>'en-US'],
      ['@type'=>'WebPage','@id'=>$seoCanonical.'#webpage','url'=>$seoCanonical,'name'=>$seoTitle,'description'=>$seoDescription,'isPartOf'=>['@id'=>$siteUrl.'/#website'],'about'=>['@id'=>$siteUrl.'/#financial-service'],'inLanguage'=>'en-US','speakable'=>['@type'=>'SpeakableSpecification','cssSelector'=>['h1','.seo-summary']]]
    ]
  ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!}</script>
  @stack('structured_data')
</head>
<body class="selection:bg-royal-600 selection:text-white flex flex-col min-h-screen" x-data="trustBridgeApp()">

<div class="display-controls"><button type="button" class="theme-toggle" data-theme-toggle aria-label="Switch color theme"><span aria-hidden="true">☾</span><span>Dark mode</span></button></div>
  <!-- Toast Notification Banner -->
  <div
    x-show="toast.show"
    x-cloak
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-6"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-6"
    class="fixed bottom-6 right-6 z-50 max-w-sm bg-navy-950 text-white px-5 py-4 rounded-2xl shadow-2xl border border-blue-900/60 flex items-start gap-3.5"
  >
    <div class="w-8 h-8 rounded-full bg-royal-600/30 text-blue-300 flex items-center justify-center shrink-0 mt-0.5">
      <i data-lucide="shield-check" class="w-4 h-4"></i>
    </div>
    <div class="text-xs leading-relaxed">
      <p class="font-display font-bold text-sm text-white" x-text="toast.title"></p>
      <p class="text-slate-300 mt-0.5" x-text="toast.message"></p>
    </div>
  </div>
  
@if(!empty($minimalChrome))
<header class="sticky top-0 z-40 glass-header border-b border-slate-200/80">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 h-[68px] flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 shrink-0" aria-label="Trust Bridge Funding">
        @if ($headerLogo)
          <img src="{{ $headerLogo }}" alt="{{ $brandName }}" class="h-10 w-auto max-w-[190px] object-contain" />
        @else
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-navy-900 via-royal-700 to-royal-500 flex items-center justify-center text-white shadow-sm">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17h18"/><path d="M5 17V9a7 7 0 0 1 14 0v8"/><path d="M9 17v-5a3 3 0 0 1 6 0v5"/></svg>
        </div><div><span class="font-display font-extrabold text-[18px] tracking-tight text-navy-950 block leading-none">{{ $brandLines[0] }}</span><span class="text-[10px] font-bold tracking-[0.22em] text-royal-600 uppercase mt-1 block">{{ $brandLines[1] }}</span></div>
        @endif
      </div>
      <div class="hidden sm:flex items-center gap-2 text-xs font-semibold text-slate-500"><i data-lucide="lock" class="w-4 h-4 text-royal-600"></i> {{ \App\Models\Setting::value('trust_note') }}</div>
      <a href="#prequal-form" class="inline-flex items-center gap-2 rounded-full bg-royal-600 hover:bg-royal-700 text-white px-4 sm:px-5 py-2.5 text-xs sm:text-sm font-bold shadow-sm transition">Check Eligibility <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
  </header>
@else
<!-- Minimal Top Utility Bar -->
  <div class="bg-navy-950 text-slate-300 text-xs py-2 px-4 border-b border-white/10">
    <div class="max-w-[1440px] mx-auto flex items-center justify-between gap-4">
      <div class="flex items-center gap-2 truncate">
        <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse shrink-0"></span>
        <span class="truncate">{!! \App\Models\Setting::boldText(\App\Models\Setting::value('announcement') ?? '', 'text-white font-semibold') !!}</span>
      </div>
      <div class="hidden sm:flex items-center gap-5 shrink-0 font-medium">
        <a href="{{ $phoneHref }}" class="hover:text-white transition inline-flex items-center gap-1.5">
          <i data-lucide="phone" class="w-3.5 h-3.5 text-blue-400"></i>
          {{ $phone }}
        </a>
        <a href="{{ route('login') }}" class="hover:text-white transition">Client Portal</a>
      </div>
    </div>
  </div>
  <!-- Sticky Frosted-Glass Header with Hover-Bridge Megamenus -->
  <header
    x-on:keydown.escape.window="activeMega = null; mobileMenu = false"
    x-on:click.outside="activeMega = null"
    class="sticky top-0 z-40 glass-header border-b border-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.03)]"
  >
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-[76px]">

        <!-- Brand Wordmark -->
        <a href="{{ route('frontend.home') }}" class="flex items-center gap-3 group shrink-0" aria-label="{{ $brandName }}">
          @if ($headerLogo)
            <img src="{{ $headerLogo }}" alt="{{ $brandName }}" class="h-10 w-auto max-w-[200px] object-contain" />
          @else
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-navy-900 via-royal-700 to-royal-500 flex items-center justify-center text-white shadow-sm group-hover:shadow-md transition">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 17h18"/>
              <path d="M5 17V9a7 7 0 0 1 14 0v8"/>
              <path d="M9 17v-5a3 3 0 0 1 6 0v5"/>
            </svg>
          </div>
          <div>
            <span class="font-display font-extrabold text-[19px] tracking-tight text-navy-950 block leading-none">{{ $brandLines[0] }}</span>
            <span class="text-[10px] font-bold tracking-[0.24em] text-royal-600 uppercase mt-1 block">{{ $brandLines[1] }}</span>
          </div>
          @endif
        </a>

        <!-- Desktop Primary Navigation -->
        <nav class="hidden lg:flex items-center gap-1.5">
          <a href="{{ route('frontend.home') }}" class="px-3.5 py-2 rounded-full text-sm font-semibold text-royal-600 bg-sky-50/90 transition">Home</a>

          <!-- Funding Options Megamenu Trigger -->
          <div class="relative" x-on:mouseenter="openMenu('funding')" x-on:mouseleave="scheduleClose()">
            <button
              type="button"
              x-on:click="toggleMenu('funding')"
              :class="activeMega === 'funding' ? 'text-royal-600 bg-slate-100/80' : 'text-slate-700 hover:text-navy-950 hover:bg-slate-100/60'"
              class="px-3.5 py-2 rounded-full text-sm font-semibold inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <span>Funding Options</span>
              <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="activeMega === 'funding' ? 'rotate-180 text-royal-600' : ''"></i>
            </button>
          </div>

          <!-- Industries Megamenu Trigger -->
          <div class="relative" x-on:mouseenter="openMenu('industries')" x-on:mouseleave="scheduleClose()">
            <button
              type="button"
              x-on:click="toggleMenu('industries')"
              :class="activeMega === 'industries' ? 'text-royal-600 bg-slate-100/80' : 'text-slate-700 hover:text-navy-950 hover:bg-slate-100/60'"
              class="px-3.5 py-2 rounded-full text-sm font-semibold inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <span>Industries</span>
              <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="activeMega === 'industries' ? 'rotate-180 text-royal-600' : ''"></i>
            </button>
          </div>

          <a href="{{ route('frontend.estimator') }}" class="px-3.5 py-2 rounded-full text-sm font-semibold text-slate-700 hover:text-navy-950 hover:bg-slate-100/60 transition">Estimator</a>
          <a href="{{ route('frontend.offers') }}" class="px-3.5 py-2 rounded-full text-sm font-semibold text-slate-700 hover:text-navy-950 hover:bg-slate-100/60 transition">Offers</a>

          <!-- Company Megamenu Trigger -->
          <div class="relative" x-on:mouseenter="openMenu('company')" x-on:mouseleave="scheduleClose()">
            <button
              type="button"
              x-on:click="toggleMenu('company')"
              :class="activeMega === 'company' ? 'text-royal-600 bg-slate-100/80' : 'text-slate-700 hover:text-navy-950 hover:bg-slate-100/60'"
              class="px-3.5 py-2 rounded-full text-sm font-semibold inline-flex items-center gap-1.5 transition cursor-pointer"
            >
              <span>Company</span>
              <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="activeMega === 'company' ? 'rotate-180 text-royal-600' : ''"></i>
            </button>
          </div>
        </nav>

        <!-- Right CTA & Mobile Trigger -->
        <div class="hidden lg:flex items-center gap-3 shrink-0">
          <button
            type="button"
            x-on:click="scrollToForm()"
            class="px-5 py-2.5 rounded-full bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold shadow-sm hover:shadow-md transition inline-flex items-center gap-2 cursor-pointer"
          >
            <span>Check Eligibility</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </button>
        </div>

        <button
          x-on:click="mobileMenu = !mobileMenu"
          type="button"
          aria-label="Toggle Menu"
          class="lg:hidden p-2.5 rounded-xl border border-slate-200 bg-white text-navy-950 hover:bg-slate-50 transition"
        >
          <i data-lucide="menu" class="w-5 h-5" x-show="!mobileMenu"></i>
          <i data-lucide="x" class="w-5 h-5" x-show="mobileMenu" x-cloak></i>
        </button>
      </div>
    </div>

    <!-- MEGAMENU 1: FUNDING OPTIONS (With Invisible Hover Bridge top-full pt-1) -->
    <div
      x-show="activeMega === 'funding'"
      x-cloak
      x-on:mouseenter="openMenu('funding')"
      x-on:mouseleave="scheduleClose()"
      x-transition:enter="transition ease-out duration-150"
      x-transition:enter-start="opacity-0 -translate-y-1"
      x-transition:enter-end="opacity-100 translate-y-0"
      x-transition:leave="transition ease-in duration-100"
      x-transition:leave-start="opacity-100 translate-y-0"
      x-transition:leave-end="opacity-0 -translate-y-1"
      class="hidden lg:block absolute top-full left-0 right-0 pt-1"
    >
      <div class="bg-white border-t border-b border-slate-200/90 shadow-2xl shadow-navy-950/10">
        <div class="max-w-[1440px] mx-auto px-8 py-7 grid grid-cols-12 gap-8">
          <div class="col-span-8">
            <div class="flex items-center justify-between mb-4 pb-2.5 border-b border-slate-100">
              <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Commercial Capital Programs</span>
              <a href="{{ route('frontend.home') }}#funding-options" x-on:click="activeMega = null" class="text-xs font-bold text-royal-600 hover:text-royal-700">All Funding Options &rarr;</a>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
              <template x-for="prog in fundingPrograms" :key="prog.slug">
                <a
                  :href="window.TBF_ROUTE_MAP['funding-options/' + prog.slug]"
                  x-on:click="activeMega = null"
                  class="group p-3 rounded-xl hover:bg-sky-50/80 border border-transparent hover:border-blue-100 transition flex items-center gap-3.5"
                >
                  <div class="w-10 h-10 rounded-xl bg-blue-50 text-royal-600 flex items-center justify-center shrink-0 group-hover:bg-royal-600 group-hover:text-white transition">
                    <i :data-lucide="prog.icon" class="w-5 h-5"></i>
                  </div>
                  <div>
                    <div class="font-display font-bold text-sm text-navy-950 group-hover:text-royal-600" x-text="prog.name"></div>
                    <p class="text-xs text-slate-500" x-text="prog.shortNote"></p>
                  </div>
                </a>
              </template>
            </div>
          </div>
          <div class="col-span-4 bg-gradient-to-br from-navy-950 to-navy-800 rounded-2xl p-6 text-white flex flex-col justify-between">
            <div>
              <span class="inline-block px-2.5 py-1 rounded-md bg-blue-500/20 text-blue-300 text-[11px] font-bold mb-2.5">60-Second Check</span>
              <h4 class="font-display font-bold text-base leading-snug">Compare multiple funding structures in one review.</h4>
              <p class="text-xs text-slate-300 mt-2 leading-relaxed">No generic rate tables—receive tailored offers matched to your actual monthly deposits.</p>
            </div>
            <button type="button" x-on:click="activeMega = null; scrollToForm()" class="mt-5 w-full py-2.5 px-4 rounded-xl bg-royal-600 hover:bg-royal-500 text-white text-xs font-bold text-center transition cursor-pointer">
              Start 60-Second Form &rarr;
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- MEGAMENU 2: INDUSTRIES (With Invisible Hover Bridge) -->
    <div
      x-show="activeMega === 'industries'"
      x-cloak
      x-on:mouseenter="openMenu('industries')"
      x-on:mouseleave="scheduleClose()"
      x-transition:enter="transition ease-out duration-150"
      x-transition:enter-start="opacity-0 -translate-y-1"
      x-transition:enter-end="opacity-100 translate-y-0"
      x-transition:leave="transition ease-in duration-100"
      x-transition:leave-start="opacity-100 translate-y-0"
      x-transition:leave-end="opacity-0 -translate-y-1"
      class="hidden lg:block absolute top-full left-0 right-0 pt-1"
    >
      <div class="bg-white border-t border-b border-slate-200/90 shadow-2xl shadow-navy-950/10">
        <div class="max-w-[1440px] mx-auto px-8 py-7">
          <div class="flex items-center justify-between mb-4 pb-2.5 border-b border-slate-100">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sector-Specific Financing</span>
            <a href="{{ route('frontend.home') }}#industries" x-on:click="activeMega = null" class="text-xs font-bold text-royal-600 hover:text-royal-700">Explore All Industries &rarr;</a>
          </div>
          <div class="grid grid-cols-4 gap-3">
            <template x-for="ind in industries" :key="ind.slug">
              <a :href="window.TBF_ROUTE_MAP['industries/' + ind.slug]" x-on:click="activeMega = null" class="group p-3 rounded-xl hover:bg-sky-50/80 transition flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-blue-50 text-royal-600 flex items-center justify-center group-hover:bg-royal-600 group-hover:text-white transition">
                  <i :data-lucide="ind.icon" class="w-4 h-4"></i>
                </div>
                <span class="text-sm font-semibold text-navy-950 group-hover:text-royal-600" x-text="ind.name"></span>
              </a>
            </template>
          </div>
        </div>
      </div>
    </div>

    <!-- MEGAMENU 3: COMPANY (With Invisible Hover Bridge) -->
    <div
      x-show="activeMega === 'company'"
      x-cloak
      x-on:mouseenter="openMenu('company')"
      x-on:mouseleave="scheduleClose()"
      x-transition:enter="transition ease-out duration-150"
      x-transition:enter-start="opacity-0 -translate-y-1"
      x-transition:enter-end="opacity-100 translate-y-0"
      x-transition:leave="transition ease-in duration-100"
      x-transition:leave-start="opacity-100 translate-y-0"
      x-transition:leave-end="opacity-0 -translate-y-1"
      class="hidden lg:block absolute top-full left-0 right-0 pt-1"
    >
      <div class="bg-white border-t border-b border-slate-200/90 shadow-2xl shadow-navy-950/10">
        <div class="max-w-[1440px] mx-auto px-8 py-6 grid grid-cols-3 gap-5">
          <a href="{{ route('frontend.about') }}" x-on:click="activeMega = null" class="group p-4 rounded-2xl hover:bg-sky-50/80 border border-slate-100 hover:border-blue-100 transition flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-royal-600 flex items-center justify-center shrink-0 group-hover:bg-royal-600 group-hover:text-white transition">
              <i data-lucide="building-2" class="w-5 h-5"></i>
            </div>
            <div>
              <div class="font-display font-bold text-sm text-navy-950 group-hover:text-royal-600">About Trust Bridge</div>
              <p class="text-xs text-slate-500 mt-0.5">Our underwriting approach &amp; institutional network.</p>
            </div>
          </a>
          <a href="{{ route('frontend.faq') }}" x-on:click="activeMega = null" class="group p-4 rounded-2xl hover:bg-sky-50/80 border border-slate-100 hover:border-blue-100 transition flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-royal-600 flex items-center justify-center shrink-0 group-hover:bg-royal-600 group-hover:text-white transition">
              <i data-lucide="help-circle" class="w-5 h-5"></i>
            </div>
            <div>
              <div class="font-display font-bold text-sm text-navy-950 group-hover:text-royal-600">Underwriting FAQ</div>
              <p class="text-xs text-slate-500 mt-0.5">Eligibility rules, soft credit pulls &amp; funding speed.</p>
            </div>
          </a>
          <a href="{{ route('frontend.contact') }}" x-on:click="activeMega = null" class="group p-4 rounded-2xl hover:bg-sky-50/80 border border-slate-100 hover:border-blue-100 transition flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-royal-600 flex items-center justify-center shrink-0 group-hover:bg-royal-600 group-hover:text-white transition">
              <i data-lucide="headphones" class="w-5 h-5"></i>
            </div>
            <div>
              <div class="font-display font-bold text-sm text-navy-950 group-hover:text-royal-600">Contact &amp; Offices</div>
              <p class="text-xs text-slate-500 mt-0.5">Connect directly with a senior funding advisor.</p>
            </div>
          </a>
        </div>
      </div>
    </div>

    <!-- RESPONSIVE MOBILE DRAWER -->
    <div
      x-show="mobileMenu"
      x-cloak
      x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="opacity-0 -translate-y-2"
      x-transition:enter-end="opacity-100 translate-y-0"
      class="lg:hidden bg-white border-b border-slate-200 shadow-xl max-h-[calc(100vh-76px)] overflow-y-auto"
    >
      <div class="px-4 py-5 space-y-1.5">
        <a href="{{ route('frontend.home') }}" x-on:click="mobileMenu = false" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold text-royal-600 bg-sky-50">Home</a>

        <div>
          <button type="button" x-on:click="mobileSub = mobileSub === 'funding' ? null : 'funding'" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-bold text-navy-950 hover:bg-slate-50">
            <span>Funding Options</span>
            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 transition-transform" :class="mobileSub === 'funding' ? 'rotate-180 text-royal-600' : ''"></i>
          </button>
          <div x-show="mobileSub === 'funding'" x-collapse class="pl-4 pr-2 py-1.5 space-y-1">
            <template x-for="prog in fundingPrograms" :key="prog.slug">
              <a :href="window.TBF_ROUTE_MAP['funding-options/' + prog.slug]" x-on:click="mobileMenu = false" class="block py-2 px-3 rounded-lg text-xs font-semibold text-slate-600 hover:bg-sky-50 hover:text-royal-600" x-text="prog.name"></a>
            </template>
          </div>
        </div>

        <div>
          <button type="button" x-on:click="mobileSub = mobileSub === 'industries' ? null : 'industries'" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-bold text-navy-950 hover:bg-slate-50">
            <span>Industries</span>
            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 transition-transform" :class="mobileSub === 'industries' ? 'rotate-180 text-royal-600' : ''"></i>
          </button>
          <div x-show="mobileSub === 'industries'" x-collapse class="pl-4 pr-2 py-1.5 grid grid-cols-2 gap-1">
            <template x-for="ind in industries" :key="ind.slug">
              <a :href="window.TBF_ROUTE_MAP['industries/' + ind.slug]" x-on:click="mobileMenu = false" class="block py-2 px-3 rounded-lg text-xs font-semibold text-slate-600 hover:bg-sky-50" x-text="ind.name"></a>
            </template>
          </div>
        </div>

        <a href="{{ route('frontend.estimator') }}" x-on:click="mobileMenu = false" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold text-navy-950 hover:bg-slate-50">Estimator</a>
        <a href="{{ route('frontend.offers') }}" x-on:click="mobileMenu = false" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold text-navy-950 hover:bg-slate-50">Offers</a>
        <a href="{{ route('frontend.about') }}" x-on:click="mobileMenu = false" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold text-navy-950 hover:bg-slate-50">About Us</a>
        <a href="{{ route('frontend.faq') }}" x-on:click="mobileMenu = false" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold text-navy-950 hover:bg-slate-50">FAQ</a>

        <div class="pt-3 mt-2 border-t border-slate-100 flex flex-col gap-2.5">
          <button type="button" x-on:click="mobileMenu = false; scrollToForm()" class="w-full py-3 rounded-xl bg-royal-600 text-white text-center text-sm font-bold shadow-sm">
            Start 60-Second Application &rarr;
          </button>
          <a href="{{ $phoneHref }}" class="w-full py-2.5 rounded-xl border border-slate-200 text-navy-950 text-center text-xs font-bold">
            Call {{ $phone }}
          </a>
        </div>
      </div>
    </div>
  </header>
@endif
@yield('content')
@if(!empty($minimalChrome))
<footer class="bg-navy-950 text-slate-400 py-7 border-t border-white/10"><div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs"><span>{{ $footerCopyright }}</span><div class="flex flex-wrap justify-center gap-4"><a href="{{ route('frontend.privacy') }}" class="hover:text-white">Privacy</a><a href="{{ route('frontend.terms') }}" class="hover:text-white">Terms</a><a href="{{ route('frontend.commercial_financing_disclosure') }}" class="hover:text-white">Financing Disclosure</a><a href="{{ route('frontend.state_disclosures') }}" class="hover:text-white">State Disclosures</a></div></div><p class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 mt-4 text-[10px] leading-relaxed text-slate-500">{{ $footerMinimalDisclaimer }}</p></footer>
@else
<footer class="bg-navy-950 text-slate-400 pt-16 pb-12 border-t border-white/10 mt-auto">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid sm:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
        <div class="lg:col-span-4">
          <a href="{{ route('frontend.home') }}" class="flex items-center gap-3" aria-label="{{ $brandName }}">
            @if ($footerLogo)
              <img src="{{ $footerLogo }}" alt="{{ $brandName }}" class="h-10 w-auto max-w-[200px] object-contain" />
            @else
            <div class="w-9 h-9 rounded-xl bg-royal-600 flex items-center justify-center text-white">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 17h18"/>
                <path d="M5 17V9a7 7 0 0 1 14 0v8"/>
                <path d="M9 17v-5a3 3 0 0 1 6 0v5"/>
              </svg>
            </div>
            <div>
              <span class="font-display font-extrabold text-lg tracking-tight text-white block leading-none">{{ $brandLines[0] }}</span>
              <span class="text-[10px] font-bold tracking-[0.22em] text-blue-400 uppercase mt-1 block">{{ $brandLines[1] }}</span>
            </div>
            @endif
          </a>
          <p class="mt-4 text-xs leading-relaxed text-slate-400 max-w-sm">
            {{ $footerAbout }}
          </p>
          @if (count($socials))
            <div class="mt-4 flex items-center gap-2.5">
              @foreach ($socials as $social)
                <a
                  href="{{ $social['url'] }}"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="w-9 h-9 rounded-lg bg-white/10 hover:bg-royal-600 text-slate-300 hover:text-white flex items-center justify-center transition"
                  aria-label="{{ $social['label'] }}"
                >
                  <i data-lucide="{{ $social['icon'] }}" class="w-4 h-4"></i>
                </a>
              @endforeach
            </div>
          @endif
        </div>

        <div class="lg:col-span-3">
          <h4 class="font-display font-bold text-xs uppercase tracking-wider text-white mb-4">Funding Options</h4>
          <ul class="space-y-2.5 text-xs">
            <li><a href="{{ route('frontend.funding_options.working_capital_loan') }}" class="hover:text-white transition">Working Capital Loan</a></li>
            <li><a href="{{ route('frontend.funding_options.merchant_cash_advance') }}" class="hover:text-white transition">Merchant Cash Advance</a></li>
            <li><a href="{{ route('frontend.funding_options.business_line_of_credit') }}" class="hover:text-white transition">Business Line of Credit</a></li>
            <li><a href="{{ route('frontend.funding_options.equipment_financing') }}" class="hover:text-white transition">Equipment Financing</a></li>
            <li><a href="{{ route('frontend.funding_options.long_term_business_loans') }}" class="hover:text-white transition">Long-Term Business Loans</a></li>
            <li><a href="{{ route('frontend.funding_options.sba_loans') }}" class="hover:text-white transition">SBA Loan Programs</a></li>
          </ul>
        </div>

        <div class="lg:col-span-2">
          <h4 class="font-display font-bold text-xs uppercase tracking-wider text-white mb-4">Company</h4>
          <ul class="space-y-2.5 text-xs">
            <li><a href="{{ route('frontend.about') }}" class="hover:text-white transition">About Us</a></li>
            <li><a href="{{ route('frontend.home') }}#industries" class="hover:text-white transition">Industries</a></li>
            <li><a href="{{ route('frontend.offers') }}" class="hover:text-white transition">Special Offers</a></li>
            <li><a href="{{ route('frontend.estimator') }}" class="hover:text-white transition">Estimator</a></li>
            <li><a href="{{ route('frontend.faq') }}" class="hover:text-white transition">FAQ</a></li>
            <li><a href="{{ route('frontend.contact') }}" class="hover:text-white transition">Contact</a></li>
          </ul>
        </div>

        <div class="lg:col-span-3">
          <h4 class="font-display font-bold text-xs uppercase tracking-wider text-white mb-4">Corporate Offices</h4>
          <ul class="space-y-3 text-xs"><li><strong class="text-slate-200 block">Corporate Office</strong>{{ $address }}</li></ul>
        </div>
      </div>

      <div class="pt-8 text-[11px] leading-relaxed text-slate-500 space-y-3">
        <p>
          <strong>Commercial Financing Disclosure:</strong> {{ $footerDisclosure }}
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2 text-slate-400">
          <span>{{ $footerCopyright }}</span>
          <div class="flex gap-5">
            <a href="{{ route('frontend.privacy') }}" class="hover:text-white transition">Privacy Policy</a>
            <a href="{{ route('frontend.terms') }}" class="hover:text-white transition">Terms of Use</a>
            <a href="{{ route('frontend.state_disclosures') }}" class="hover:text-white transition">State Disclosures</a>
          </div>
        </div>
      </div>
    </div>
  <div class="text-xs text-center pb-5"><a href="{{ route('frontend.blog.index') }}" class="hover:text-white">Blog &amp; Insights</a></div><div class="text-center text-[11px] pb-4"><a href="{{ route('frontend.commercial_financing_disclosure') }}" class="hover:text-white transition">Commercial Financing Disclosure</a> · <a href="{{ route('frontend.compliance') }}" class="hover:text-white transition">Compliance Center</a></div></footer>
@endif
<script>window.TBF_ROUTE_MAP = {"about": @json(route('frontend.about')), "commercial-financing-disclosure": @json(route('frontend.commercial_financing_disclosure')), "compliance": @json(route('frontend.compliance')), "contact": @json(route('frontend.contact')), "estimator": @json(route('frontend.estimator')), "faq": @json(route('frontend.faq')), "offers": @json(route('frontend.offers')), "privacy": @json(route('frontend.privacy')), "state-disclosures": @json(route('frontend.state_disclosures')), "terms": @json(route('frontend.terms')), "funding-options/business-line-of-credit": @json(route('frontend.funding_options.business_line_of_credit')), "funding-options/equipment-financing": @json(route('frontend.funding_options.equipment_financing')), "funding-options/long-term-business-loans": @json(route('frontend.funding_options.long_term_business_loans')), "funding-options/merchant-cash-advance": @json(route('frontend.funding_options.merchant_cash_advance')), "funding-options/sba-loans": @json(route('frontend.funding_options.sba_loans')), "funding-options/working-capital-loan": @json(route('frontend.funding_options.working_capital_loan')), "industries/auto-gas": @json(route('frontend.industries.auto_gas')), "industries/construction": @json(route('frontend.industries.construction')), "industries/consulting": @json(route('frontend.industries.consulting')), "industries/healthcare": @json(route('frontend.industries.healthcare')), "industries/landscaping": @json(route('frontend.industries.landscaping')), "industries/restaurants": @json(route('frontend.industries.restaurants')), "industries/retail": @json(route('frontend.industries.retail')), "industries/transportation": @json(route('frontend.industries.transportation')), "blog/business-funding-documents": @json(route('frontend.blog.business_funding_documents')), "blog/cash-flow-planning": @json(route('frontend.blog.cash_flow_planning')), "blog/equipment-financing-guide": @json(route('frontend.blog.equipment_financing_guide')), "blog": @json(route('frontend.blog.index')), "blog/working-capital": @json(route('frontend.blog.working_capital'))};</script>
<script>window.TBF_BASE = '/';</script>
@stack('scripts')
</body></html>

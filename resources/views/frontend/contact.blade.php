@extends('layouts.frontend')
@section('title', 'Contact Us | Trust Bridge Funding')
@section('description', 'Contact Trust Bridge Funding\'s underwriting desk at (844) 501-8662 or funding@trustbridgefunding.com. Advisors available Mon–Fri, 8:30 AM – 7:00 PM EST.')
@section('canonical', url('contact'))
@section('content')
@php($pageFaqs = json_decode('[{"q":"Will checking my eligibility in the 60-second form affect my credit score?","a":"No. Submitting your initial pre-qualification request uses a soft credit inquiry only, which has zero impact on your personal or business FICO® score."},{"q":"How are my financing terms and pricing determined?","a":"Rather than quoting generic placeholder numbers upfront, our underwriting team evaluates your actual monthly deposit consistency, time in business, industry profile, and requested capital amount. You receive customized, transparent written offers to review with no obligation to accept."},{"q":"What are the minimum requirements to qualify?","a":"Most programs require at least 6 months of active U.S. business operations, $15,000 or more in average monthly gross deposits into a business bank account, and a personal credit score starting around 500+."},{"q":"How quickly can funds be deposited once approved?","a":"Pre-qualification decisions are commonly issued within 2 business hours. Once you select an offer and complete digital closing verification, funds can be wired to your business checking account the same day or within 24 hours."}]', true))
<script>window.TBF_FAQS = @json($pageFaqs);</script>
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn ($item) => ['@type'=>'Question','name'=>$item['q'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$item['a']]], $pageFaqs)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!}</script>

    <!-- Contact Hero -->
    <section class="hero-mesh grid-subtle relative overflow-hidden pt-10 pb-14 sm:pt-14 sm:pb-16 border-b border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl hero-animate">
          <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-500 mb-5 flex-wrap"><a href="{{ route('frontend.home') }}" class="hover:text-royal-600 transition">Home</a><i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-300"></i><span class="text-navy-950 font-semibold">Contact</span></nav>
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-blue-200/80 shadow-xs mb-6">
            <span class="w-2 h-2 rounded-full bg-royal-600"></span>
            <span class="text-[11px] sm:text-xs font-bold tracking-wide text-navy-900 uppercase">Direct Underwriting Desk</span>
          </div>
          <h1 class="font-display font-extrabold text-3xl sm:text-5xl text-navy-950 tracking-tight leading-[1.12]">
            Speak With a <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal-700 to-royal-500">Funding Specialist</span>
          </h1>
          <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed">
            Our commercial capital advisors are available Monday–Friday, 8:30 AM – 7:00 PM EST. Call, email, or send the form below and a senior specialist will respond within one business hour.
          </p>
        </div>
      </div>
    </section>
<section class="py-9 sm:py-12 bg-white border-b border-slate-100"><div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8"><div class="grid md:grid-cols-12 gap-0 overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 shadow-sm items-stretch"><div class="md:col-span-5 min-h-[220px] sm:min-h-[280px]"><img src="{{ asset('images/blog-owner-healthcare.jpg') }}" alt="Independent healthcare business owners at work" loading="lazy" class="w-full h-full min-h-[220px] sm:min-h-[280px] object-cover"></div><div class="md:col-span-7 p-6 sm:p-9 lg:p-12 flex flex-col justify-center"><span class="text-[11px] font-bold uppercase tracking-[.18em] text-royal-600">Business owners, at work</span><h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy-950 mt-3">Independent healthcare business owners at work</h2><p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl">Connect with a funding specialist to discuss your business goals and questions.</p><a href="{{ route('frontend.about') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-700">How we work <i data-lucide="arrow-right" class="w-4 h-4"></i></a></div></div></div></section>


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

    <!-- Contact Cards + Form -->
    <section id="contact-form" class="py-16 sm:py-20 bg-white">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10">
          <div class="lg:col-span-5 space-y-5 reveal-up">
            <a href="tel:8445018662" class="flex items-start gap-4 rounded-2xl border border-slate-200/90 p-5 hover:border-royal-400/60 transition">
              <span class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center shrink-0"><i data-lucide="phone" class="w-5 h-5"></i></span>
              <span class="min-w-0">
                <span class="block font-display font-bold text-sm text-navy-950">Call Us</span>
                <span class="block text-sm text-slate-600 mt-0.5">(844) 501-8662</span>
                <span class="block text-xs text-slate-400 mt-0.5">Mon–Fri, 8:30 AM – 7:00 PM EST</span>
              </span>
            </a>
            <a href="mailto:funding@trustbridgefunding.com" class="flex items-start gap-4 rounded-2xl border border-slate-200/90 p-5 hover:border-royal-400/60 transition">
              <span class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center shrink-0"><i data-lucide="mail" class="w-5 h-5"></i></span>
              <span class="min-w-0 break-words">
                <span class="block font-display font-bold text-sm text-navy-950">Email</span>
                <span class="block text-sm text-slate-600 mt-0.5">funding@trustbridgefunding.com</span>
                <span class="block text-xs text-slate-400 mt-0.5">Response within one business hour</span>
              </span>
            </a>
            <div class="flex items-start gap-4 rounded-2xl border border-slate-200/90 p-5">
              <span class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center shrink-0"><i data-lucide="clock" class="w-5 h-5"></i></span>
              <span>
                <span class="block font-display font-bold text-sm text-navy-950">Advisor Hours</span>
                <span class="block text-sm text-slate-600 mt-0.5">Monday – Friday</span>
                <span class="block text-xs text-slate-400 mt-0.5">8:30 AM – 7:00 PM EST</span>
              </span>
            </div>
            <div class="rounded-2xl bg-gradient-to-br from-navy-950 via-navy-900 to-royal-700 p-6 text-white">
              <h3 class="font-display font-bold text-base">Faster? Use the 60-Second Form</h3>
              <p class="text-xs text-blue-100 mt-2 leading-relaxed">The pre-qualification form routes your file straight to the underwriting desk — decisions in as little as 2 hours.</p>
              <a href="{{ route('frontend.home') }}#prequal-form" class="mt-4 inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white text-navy-950 hover:bg-blue-50 font-display font-bold text-xs transition">
                Launch 60-Second Form
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
              </a>
            </div>
          </div>

          <div class="lg:col-span-7 reveal-up">
            <div class="bg-white rounded-3xl border border-slate-200/95 shadow-xl shadow-navy-950/5 p-6 sm:p-8 relative overflow-hidden">
              <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-navy-900 via-royal-600 to-royal-500"></div>

              <!-- Success State -->
              <div x-show="contactSent" x-cloak class="py-10 text-center space-y-4">
                <div class="w-16 h-16 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center mx-auto">
                  <i data-lucide="check-circle-2" class="w-8 h-8"></i>
                </div>
                <h3 class="font-display font-extrabold text-xl text-navy-950">Message Received</h3>
                <p class="text-sm text-slate-500 max-w-sm mx-auto">Thanks, <span class="font-bold text-navy-950" x-text="contact.name"></span>. A senior funding advisor will reach out to <span class="font-bold text-navy-950" x-text="contact.email"></span> within one business hour.</p>
                <button type="button" x-on:click="resetContact()" class="text-xs font-bold text-royal-600 hover:underline cursor-pointer">Send another message</button>
              </div>

              <!-- Contact Form -->
              <form x-show="!contactSent" x-on:submit.prevent="submitContact($el)" class="space-y-4">
                <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy-950">Send Us a Message</h2>
                @csrf
                <x-honeypot />
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Full Name *</label>
                    <input type="text" required x-model.trim="contact.name" placeholder="Jordan Vance" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:outline-none" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Phone</label>
                    <input type="tel" x-model="contact.phone" placeholder="(555) 234-5678" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:outline-none" />
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Email *</label>
                  <input type="email" required x-model.trim="contact.email" placeholder="jordan@company.com" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:outline-none" />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">How can we help? *</label>
                  <textarea required x-model.trim="contact.message" rows="4" placeholder="Tell us about your business and the funding you're looking for..." class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-navy-950 focus:border-royal-600 focus:outline-none resize-none"></textarea>
                </div>
                @if (config('services.turnstile.site_key'))
                  <div>
                    <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light"></div>
                  </div>
                @endif
                <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-display font-bold text-sm shadow-md shadow-royal-600/20 transition flex items-center justify-center gap-2 cursor-pointer">
                  <span>Send Message</span>
                  <i data-lucide="send" class="w-4 h-4"></i>
                </button>
                <p class="text-[11px] text-slate-400 text-center flex items-center justify-center gap-1.5">
                  <i data-lucide="lock" class="w-3.5 h-3.5 text-royal-600"></i>
                  <span>256-bit SSL encrypted &bull; Your information is never sold</span>
                </p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Offices -->
    <section class="py-16 sm:py-20 bg-slate-50 border-t border-slate-200/80">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-12 reveal-up">
          <span class="text-xs font-bold uppercase tracking-widest text-royal-600">Corporate Offices</span>
          <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-navy-950 mt-2 tracking-tight">
            Visit or Call Our Teams
          </h2>
        </div>
        <div class="grid md:grid-cols-3 gap-5">
          <div class="reveal-up rounded-2xl border border-slate-200/90 bg-white p-6">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center mb-4">
              <i data-lucide="building-2" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-base text-navy-950">New York</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">270 Madison Ave, Suite 1406<br />New York, NY 10016</p>
          </div>
          <div class="reveal-up rounded-2xl border border-slate-200/90 bg-white p-6">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center mb-4">
              <i data-lucide="building-2" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-base text-navy-950">Michigan</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">25200 Telegraph Rd, Suite 350<br />Southfield, MI 48033</p>
          </div>
          <div class="reveal-up rounded-2xl border border-slate-200/90 bg-white p-6">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-royal-600 flex items-center justify-center mb-4">
              <i data-lucide="building-2" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-base text-navy-950">Arizona</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">1501 W Fountainhead Pkwy, Suite 630<br />Tempe, AZ 85282</p>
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


@endsection

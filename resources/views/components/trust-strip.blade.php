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
            <span class="text-xs font-bold text-navy-950">{{ \App\Models\Setting::value('trust_line') }}</span>
          </div>
          <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-4 sm:gap-9 text-[11px] sm:text-xs font-bold tracking-wider uppercase text-slate-400 w-full sm:w-auto">
            <span class="flex items-center gap-2"><i data-lucide="shield-check" class="w-4 h-4 text-royal-600 shrink-0"></i> {{ \App\Models\Setting::value('trust_badge_1') }}</span>
            <span class="flex items-center gap-2"><i data-lucide="award" class="w-4 h-4 text-royal-600 shrink-0"></i> {{ \App\Models\Setting::value('trust_badge_2') }}</span>
            <span class="flex items-center gap-2"><i data-lucide="building-2" class="w-4 h-4 text-royal-600 shrink-0"></i> {{ \App\Models\Setting::value('trust_badge_3') }}</span>
            <span class="flex items-center gap-2"><i data-lucide="lock" class="w-4 h-4 text-royal-600 shrink-0"></i> {{ \App\Models\Setting::value('trust_badge_4') }}</span>
          </div>
        </div>
      </div>
    </section>

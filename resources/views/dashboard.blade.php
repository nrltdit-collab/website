<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-display font-extrabold text-xl text-navy-950 leading-tight">
                    Leads &amp; Submissions
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Eligibility checks and contact messages captured by the website
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('funding-options.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-navy-950 text-xs font-bold hover:bg-slate-50 transition">
                    <i data-lucide="banknote" class="w-4 h-4"></i>
                    <span>Funding Options</span>
                </a>
                <a href="{{ route('industries.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-navy-950 text-xs font-bold hover:bg-slate-50 transition">
                    <i data-lucide="store" class="w-4 h-4"></i>
                    <span>Industries</span>
                </a>
                <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-navy-950 text-xs font-bold hover:bg-slate-50 transition">
                    <i data-lucide="newspaper" class="w-4 h-4"></i>
                    <span>Blog Posts</span>
                </a>
                <a href="{{ route('settings.edit') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-navy-950 text-white text-xs font-bold hover:bg-navy-800 transition">
                    <i data-lucide="settings" class="w-4 h-4"></i>
                    <span>Site Settings</span>
                </a>
                <a href="{{ route('frontend.home') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-navy-950 text-xs font-bold hover:bg-slate-50 transition">
                    <i data-lucide="external-link" class="w-4 h-4"></i>
                    <span>View Site</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div
        class="px-4 sm:px-6 lg:px-8 py-8"
        x-data="{
            tab: new URLSearchParams(window.location.search).has('contact_page') ? 'contact' : 'prequal',
            selected: null,
            q: '',
            rowHit(el) {
                if (!this.q.trim()) return true;
                return (el.dataset.s || '').toLowerCase().includes(this.q.trim().toLowerCase());
            }
        }"
    >
        <div class="max-w-[1400px] mx-auto space-y-6">

            <!-- Summary Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="relative overflow-hidden rounded-2xl bg-white border border-slate-200 shadow-xs p-5">
                    <div class="absolute top-0 right-0 w-24 h-24 -translate-y-8 translate-x-8 rounded-full bg-royal-50"></div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Eligibility Submissions</div>
                            <div class="mt-2 font-display font-extrabold text-3xl text-navy-950">{{ $stats['total_prequal'] }}</div>
                            <div class="text-[11px] text-slate-400 mt-1">60-second check leads</div>
                        </div>
                        <span class="w-11 h-11 rounded-xl bg-royal-600/10 text-royal-600 flex items-center justify-center shrink-0">
                            <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                        </span>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-2xl bg-white border border-slate-200 shadow-xs p-5">
                    <div class="absolute top-0 right-0 w-24 h-24 -translate-y-8 translate-x-8 rounded-full bg-blue-50"></div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Contact Messages</div>
                            <div class="mt-2 font-display font-extrabold text-3xl text-navy-950">{{ $stats['total_contacts'] }}</div>
                            <div class="text-[11px] text-slate-400 mt-1">Inbox from contact form</div>
                        </div>
                        <span class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <i data-lucide="message-square" class="w-5 h-5"></i>
                        </span>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-2xl bg-navy-950 border border-navy-800 shadow-xs p-5 text-white">
                    <div class="absolute top-0 right-0 w-24 h-24 -translate-y-8 translate-x-8 rounded-full bg-white/5"></div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-blue-300">Submitted Today</div>
                            <div class="mt-2 font-display font-extrabold text-3xl">{{ $stats['today_total'] }}</div>
                            <div class="text-[11px] text-slate-400 mt-1">Both forms combined</div>
                        </div>
                        <span class="w-11 h-11 rounded-xl bg-royal-600 text-white flex items-center justify-center shrink-0">
                            <i data-lucide="zap" class="w-5 h-5"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Tabs & Search -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="border-b border-slate-200 px-4 sm:px-6 pt-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="flex items-center gap-1">
                        <button
                            type="button"
                            x-on:click="tab = 'prequal'"
                            :class="tab === 'prequal'
                                ? 'border-royal-600 text-royal-600 bg-royal-600/5'
                                : 'border-transparent text-slate-500 hover:text-navy-950'"
                            class="pb-3 pt-1 px-3 border-b-2 text-sm font-bold transition cursor-pointer rounded-t-lg"
                        >
                            Eligibility Checks
                            <span class="ml-1.5 text-[10px] px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-500 font-bold">{{ $preQualifications->total() }}</span>
                        </button>
                        <button
                            type="button"
                            x-on:click="tab = 'contact'"
                            :class="tab === 'contact'
                                ? 'border-royal-600 text-royal-600 bg-royal-600/5'
                                : 'border-transparent text-slate-500 hover:text-navy-950'"
                            class="pb-3 pt-1 px-3 border-b-2 text-sm font-bold transition cursor-pointer rounded-t-lg"
                        >
                            Contact Messages
                            <span class="ml-1.5 text-[10px] px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-500 font-bold">{{ $contacts->total() }}</span>
                        </button>
                    </div>

                    <div class="relative pb-3 lg:pb-3.5">
                        <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                        <input
                            type="search"
                            x-model="q"
                            placeholder="Search name, business, email…"
                            class="w-full lg:w-72 rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-3 py-2.5 text-xs font-medium text-navy-950 focus:bg-white focus:border-royal-600 focus:outline-none transition"
                        />
                    </div>
                </div>

                <!-- Eligibility Check Table -->
                <div x-show="tab === 'prequal'" class="p-4 sm:p-6">
                    @if ($preQualifications->isEmpty())
                        <div class="py-14 text-center">
                            <span class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                                <i data-lucide="inbox" class="w-7 h-7"></i>
                            </span>
                            <p class="text-sm font-bold text-navy-950">No eligibility checks yet</p>
                            <p class="text-xs text-slate-500 mt-1">Submissions from the 60-second form will appear here.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto -mx-1">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-[11px] uppercase tracking-wider text-slate-400">
                                        <th class="px-3 py-3 text-left font-bold">Applicant / Business</th>
                                        <th class="px-3 py-3 text-left font-bold">Contact</th>
                                        <th class="px-3 py-3 text-left font-bold">Funding &amp; Purpose</th>
                                        <th class="px-3 py-3 text-left font-bold">Financial Profile</th>
                                        <th class="px-3 py-3 text-left font-bold">Estimate</th>
                                        <th class="px-3 py-3 text-left font-bold">Submitted</th>
                                        <th class="px-3 py-3 text-right font-bold">Details</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($preQualifications as $item)
                                        <tr
                                            class="hover:bg-slate-50/80 transition"
                                            x-show="rowHit($el)"
                                            data-s="{{ $item->full_name }} {{ $item->business_name }} {{ $item->email }} {{ $item->phone }} {{ $item->industry }}"
                                        >
                                            <td class="px-3 py-3.5 align-top">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="w-8 h-8 rounded-lg bg-navy-950 text-white text-[11px] font-bold flex items-center justify-center shrink-0">{{ strtoupper(mb_substr($item->full_name, 0, 1)) }}</span>
                                                    <div class="min-w-0">
                                                        <div class="font-bold text-navy-950 truncate">{{ $item->full_name }}</div>
                                                        <div class="text-xs text-slate-500 truncate">{{ $item->business_name }} ({{ $item->entity_type }})</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-3.5 align-top">
                                                <div class="text-navy-950 text-xs font-semibold">{{ $item->email }}</div>
                                                <div class="text-xs text-slate-500">{{ $item->phone }}</div>
                                            </td>
                                            <td class="px-3 py-3.5 align-top">
                                                <span class="inline-block px-2 py-0.5 rounded-md bg-royal-600/10 text-royal-700 text-xs font-bold">{{ $item->amount }}</span>
                                                <div class="text-xs text-slate-500 mt-1">{{ $item->purpose }}</div>
                                            </td>
                                            <td class="px-3 py-3.5 align-top text-xs text-slate-600 space-y-0.5">
                                                <div>Rev: <span class="font-bold text-navy-950">{{ $item->monthly_revenue }}</span></div>
                                                <div>Tenure: <span class="font-bold text-navy-950">{{ $item->time_in_business }}</span></div>
                                                <div>Credit: <span class="font-bold text-navy-950">{{ $item->credit_score }}</span></div>
                                                <div>Industry: <span class="font-bold text-navy-950">{{ $item->industry }}</span></div>
                                            </td>
                                            <td class="px-3 py-3.5 align-top text-xs">
                                                <div class="font-bold text-navy-950">{{ $item->estimated_range ?: '—' }}</div>
                                                <div class="text-slate-500">{{ $item->recommended_program ?: '—' }}</div>
                                            </td>
                                            <td class="px-3 py-3.5 align-top text-xs text-slate-500 whitespace-nowrap">
                                                <div class="font-semibold text-navy-950">{{ $item->created_at->format('M d, Y') }}</div>
                                                <div>{{ $item->created_at->format('h:i A') }}</div>
                                            </td>
                                            <td class="px-3 py-3.5 align-top text-right">
                                                <button
                                                    type="button"
                                                    x-on:click="selected = {{ Js::from($item) }}"
                                                    class="inline-flex items-center gap-1 text-xs font-bold text-royal-600 hover:text-royal-700 cursor-pointer"
                                                >
                                                    View
                                                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $preQualifications->appends(['contact_page' => $contacts->currentPage()])->links() }}
                        </div>
                    @endif
                </div>

                <!-- Contact Messages Table -->
                <div x-show="tab === 'contact'" x-cloak class="p-4 sm:p-6">
                    @if ($contacts->isEmpty())
                        <div class="py-14 text-center">
                            <span class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                                <i data-lucide="mail" class="w-7 h-7"></i>
                            </span>
                            <p class="text-sm font-bold text-navy-950">No contact messages yet</p>
                            <p class="text-xs text-slate-500 mt-1">Messages from the contact form will appear here.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto -mx-1">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-[11px] uppercase tracking-wider text-slate-400">
                                        <th class="px-3 py-3 text-left font-bold">Name</th>
                                        <th class="px-3 py-3 text-left font-bold">Contact</th>
                                        <th class="px-3 py-3 text-left font-bold">Message</th>
                                        <th class="px-3 py-3 text-left font-bold">Submitted</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($contacts as $msg)
                                        <tr
                                            class="hover:bg-slate-50/80 transition"
                                            x-show="rowHit($el)"
                                            data-s="{{ $msg->name }} {{ $msg->email }} {{ $msg->phone }} {{ $msg->message }}"
                                        >
                                            <td class="px-3 py-3.5 align-top whitespace-nowrap">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="w-8 h-8 rounded-lg bg-royal-600/10 text-royal-700 text-[11px] font-bold flex items-center justify-center shrink-0">{{ strtoupper(mb_substr($msg->name, 0, 1)) }}</span>
                                                    <span class="font-bold text-navy-950">{{ $msg->name }}</span>
                                                </div>
                                            </td>
                                            <td class="px-3 py-3.5 align-top">
                                                <div class="text-navy-950 text-xs font-semibold">{{ $msg->email }}</div>
                                                <div class="text-xs text-slate-500">{{ $msg->phone ?: 'N/A' }}</div>
                                            </td>
                                            <td class="px-3 py-3.5 align-top text-slate-600 max-w-md whitespace-pre-line text-xs">{{ $msg->message }}</td>
                                            <td class="px-3 py-3.5 align-top text-xs text-slate-500 whitespace-nowrap">
                                                <div class="font-semibold text-navy-950">{{ $msg->created_at->format('M d, Y') }}</div>
                                                <div>{{ $msg->created_at->format('h:i A') }}</div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $contacts->appends(['prequal_page' => $preQualifications->currentPage()])->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Detail Modal -->
        <div
            x-show="selected"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/60 backdrop-blur-sm p-4"
            x-on:click.self="selected = null"
            x-on:keydown.escape.window="selected = null"
        >
            <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden border border-slate-200" x-if="selected">
                <div class="bg-navy-950 text-white px-6 py-5 flex items-start justify-between gap-4">
                    <div>
                        <h3 class="font-display font-extrabold text-lg" x-text="selected?.business_name"></h3>
                        <p class="text-xs text-slate-300 mt-0.5" x-text="selected?.full_name + ' • ' + selected?.email"></p>
                    </div>
                    <button type="button" x-on:click="selected = null" class="text-slate-400 hover:text-white transition cursor-pointer" aria-label="Close">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <dl class="grid grid-cols-2 gap-x-4 gap-y-3.5 text-xs p-6">
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px] tracking-wider">Phone</dt>
                        <dd class="font-bold text-navy-950 mt-0.5" x-text="selected?.phone"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px] tracking-wider">Entity Type</dt>
                        <dd class="font-bold text-navy-950 mt-0.5" x-text="selected?.entity_type"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px] tracking-wider">Amount Needed</dt>
                        <dd class="font-bold text-royal-600 mt-0.5" x-text="selected?.amount"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px] tracking-wider">Purpose</dt>
                        <dd class="font-bold text-navy-950 mt-0.5" x-text="selected?.purpose"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px] tracking-wider">Monthly Revenue</dt>
                        <dd class="font-bold text-navy-950 mt-0.5" x-text="selected?.monthly_revenue"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px] tracking-wider">Time in Business</dt>
                        <dd class="font-bold text-navy-950 mt-0.5" x-text="selected?.time_in_business"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px] tracking-wider">Credit Score</dt>
                        <dd class="font-bold text-navy-950 mt-0.5" x-text="selected?.credit_score"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px] tracking-wider">Industry</dt>
                        <dd class="font-bold text-navy-950 mt-0.5" x-text="selected?.industry"></dd>
                    </div>
                    <div class="col-span-2 pt-3 border-t border-slate-100">
                        <dt class="text-slate-400 font-semibold uppercase text-[10px] tracking-wider">Estimated Range / Recommended Program</dt>
                        <dd class="font-bold text-navy-950 mt-0.5" x-text="(selected?.estimated_range || '—') + ' • ' + (selected?.recommended_program || '—')"></dd>
                    </div>
                    <div class="col-span-2" x-show="selected?.source_url">
                        <dt class="text-slate-400 font-semibold uppercase text-[10px] tracking-wider">Source URL</dt>
                        <dd class="font-medium text-slate-600 mt-0.5 break-all" x-text="selected?.source_url"></dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>

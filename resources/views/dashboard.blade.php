<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Form Submissions Dashboard') }}
            </h2>
            <span class="text-xs text-gray-500 dark:text-gray-400">
                Only authenticated users can view saved leads and messages
            </span>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ tab: new URLSearchParams(window.location.search).has('contact_page') ? 'contact' : 'prequal', selected: null }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Summary Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 px-4 sm:px-0">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xs sm:rounded-lg p-5 border border-gray-200 dark:border-gray-700">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Eligibility Submissions
                    </div>
                    <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">
                        {{ $stats['total_prequal'] }}
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xs sm:rounded-lg p-5 border border-gray-200 dark:border-gray-700">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Contact Messages
                    </div>
                    <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">
                        {{ $stats['total_contacts'] }}
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xs sm:rounded-lg p-5 border border-gray-200 dark:border-gray-700">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Submitted Today
                    </div>
                    <div class="mt-2 text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                        {{ $stats['today_total'] }}
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xs sm:rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="border-b border-gray-200 dark:border-gray-700 px-6 pt-4 flex items-center gap-6">
                    <button
                        type="button"
                        x-on:click="tab = 'prequal'"
                        :class="tab === 'prequal'
                            ? 'border-indigo-600 text-indigo-600 dark:text-indigo-400 dark:border-indigo-400'
                            : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                        class="pb-3 border-b-2 text-sm font-semibold transition cursor-pointer"
                    >
                        60-Second Eligibility Check ({{ $preQualifications->total() }})
                    </button>

                    <button
                        type="button"
                        x-on:click="tab = 'contact'"
                        :class="tab === 'contact'
                            ? 'border-indigo-600 text-indigo-600 dark:text-indigo-400 dark:border-indigo-400'
                            : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                        class="pb-3 border-b-2 text-sm font-semibold transition cursor-pointer"
                    >
                        Contact Form Messages ({{ $contacts->total() }})
                    </button>
                </div>

                <!-- Eligibility Check Table -->
                <div x-show="tab === 'prequal'" class="p-6">
                    @if ($preQualifications->isEmpty())
                        <p class="text-sm text-gray-500 dark:text-gray-400 py-8 text-center">
                            No eligibility check submissions yet.
                        </p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                                <thead class="bg-gray-50 dark:bg-gray-900/50 text-xs uppercase text-gray-500 dark:text-gray-400">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-semibold">Applicant / Business</th>
                                        <th class="px-4 py-3 text-left font-semibold">Contact</th>
                                        <th class="px-4 py-3 text-left font-semibold">Funding &amp; Purpose</th>
                                        <th class="px-4 py-3 text-left font-semibold">Financial Profile</th>
                                        <th class="px-4 py-3 text-left font-semibold">Estimate</th>
                                        <th class="px-4 py-3 text-left font-semibold">Submitted</th>
                                        <th class="px-4 py-3 text-right font-semibold">Details</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($preQualifications as $item)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/30">
                                            <td class="px-4 py-3 align-top">
                                                <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $item->full_name }}</div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $item->business_name }} ({{ $item->entity_type }})</div>
                                            </td>
                                            <td class="px-4 py-3 align-top">
                                                <div class="text-gray-900 dark:text-gray-100">{{ $item->email }}</div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $item->phone }}</div>
                                            </td>
                                            <td class="px-4 py-3 align-top">
                                                <div class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $item->amount }}</div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $item->purpose }}</div>
                                            </td>
                                            <td class="px-4 py-3 align-top text-xs text-gray-600 dark:text-gray-300 space-y-0.5">
                                                <div>Rev: <span class="font-medium">{{ $item->monthly_revenue }}</span></div>
                                                <div>Tenure: <span class="font-medium">{{ $item->time_in_business }}</span></div>
                                                <div>Credit: <span class="font-medium">{{ $item->credit_score }}</span></div>
                                                <div>Industry: <span class="font-medium">{{ $item->industry }}</span></div>
                                            </td>
                                            <td class="px-4 py-3 align-top text-xs">
                                                <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $item->estimated_range ?: '—' }}</div>
                                                <div class="text-gray-500 dark:text-gray-400">{{ $item->recommended_program ?: '—' }}</div>
                                            </td>
                                            <td class="px-4 py-3 align-top text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                                <div>{{ $item->created_at->format('M d, Y') }}</div>
                                                <div>{{ $item->created_at->format('h:i A') }}</div>
                                            </td>
                                            <td class="px-4 py-3 align-top text-right">
                                                <button
                                                    type="button"
                                                    x-on:click="selected = {{ Js::from($item) }}"
                                                    class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline cursor-pointer"
                                                >
                                                    View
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
                <div x-show="tab === 'contact'" x-cloak class="p-6">
                    @if ($contacts->isEmpty())
                        <p class="text-sm text-gray-500 dark:text-gray-400 py-8 text-center">
                            No contact messages yet.
                        </p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                                <thead class="bg-gray-50 dark:bg-gray-900/50 text-xs uppercase text-gray-500 dark:text-gray-400">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-semibold">Name</th>
                                        <th class="px-4 py-3 text-left font-semibold">Contact</th>
                                        <th class="px-4 py-3 text-left font-semibold">Message</th>
                                        <th class="px-4 py-3 text-left font-semibold">Submitted</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($contacts as $msg)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/30">
                                            <td class="px-4 py-3 align-top font-semibold text-gray-900 dark:text-gray-100 whitespace-nowrap">
                                                {{ $msg->name }}
                                            </td>
                                            <td class="px-4 py-3 align-top">
                                                <div class="text-gray-900 dark:text-gray-100">{{ $msg->email }}</div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $msg->phone ?: 'N/A' }}</div>
                                            </td>
                                            <td class="px-4 py-3 align-top text-gray-700 dark:text-gray-300 max-w-md whitespace-pre-line">
                                                {{ $msg->message }}
                                            </td>
                                            <td class="px-4 py-3 align-top text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                                <div>{{ $msg->created_at->format('M d, Y') }}</div>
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
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            x-on:click.self="selected = null"
        >
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-lg w-full p-6 space-y-4 border border-gray-200 dark:border-gray-700" x-if="selected">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100" x-text="selected?.business_name"></h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400" x-text="selected?.full_name + ' • ' + selected?.email"></p>
                    </div>
                    <button type="button" x-on:click="selected = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-sm font-bold cursor-pointer">
                        Close
                    </button>
                </div>

                <dl class="grid grid-cols-2 gap-3 text-xs border-t border-gray-200 dark:border-gray-700 pt-4">
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Phone</dt>
                        <dd class="font-semibold text-gray-900 dark:text-gray-100" x-text="selected?.phone"></dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Entity Type</dt>
                        <dd class="font-semibold text-gray-900 dark:text-gray-100" x-text="selected?.entity_type"></dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Amount Needed</dt>
                        <dd class="font-semibold text-gray-900 dark:text-gray-100" x-text="selected?.amount"></dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Purpose</dt>
                        <dd class="font-semibold text-gray-900 dark:text-gray-100" x-text="selected?.purpose"></dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Monthly Revenue</dt>
                        <dd class="font-semibold text-gray-900 dark:text-gray-100" x-text="selected?.monthly_revenue"></dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Time in Business</dt>
                        <dd class="font-semibold text-gray-900 dark:text-gray-100" x-text="selected?.time_in_business"></dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Credit Score</dt>
                        <dd class="font-semibold text-gray-900 dark:text-gray-100" x-text="selected?.credit_score"></dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Industry</dt>
                        <dd class="font-semibold text-gray-900 dark:text-gray-100" x-text="selected?.industry"></dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-gray-500 dark:text-gray-400">Estimated Range / Recommended Program</dt>
                        <dd class="font-semibold text-gray-900 dark:text-gray-100" x-text="(selected?.estimated_range || '—') + ' • ' + (selected?.recommended_program || '—')"></dd>
                    </div>
                    <div class="col-span-2" x-show="selected?.source_url">
                        <dt class="text-gray-500 dark:text-gray-400">Source URL</dt>
                        <dd class="font-medium text-gray-700 dark:text-gray-300 break-all" x-text="selected?.source_url"></dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>

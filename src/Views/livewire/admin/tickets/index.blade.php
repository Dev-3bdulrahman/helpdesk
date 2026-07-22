<div class="space-y-6">
    <!-- Top Stats / Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white dark:bg-gray-900 p-6 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm transition-all">
        <div class="space-y-1">
            <h1 class="text-2xl font-black text-gray-900 dark:text-white">{{ __('hd::hd.tickets_management') }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('hd::hd.tickets_subtitle') }}</p>
        </div>
        <div class="w-full md:w-auto flex justify-end">
            <button wire:click="create" class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-500/20 transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>{{ __('hd::hd.new_ticket') }}</span>
            </button>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-100 dark:border-gray-800 shadow-sm">
        <div>
            <label class="block text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-1">{{ __('hd::hd.search') }}</label>
            <div class="relative flex items-center">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('hd::hd.search_placeholder') }}" class="w-full ps-10 pe-4 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                <i data-lucide="search" class="absolute start-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-1">{{ __('hd::hd.filter_status') }}</label>
            <select wire:model.live="statusFilter" class="w-full px-3 py-2 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                <option value="">{{ __('hd::hd.all') }}</option>
                @foreach($statuses as $st)
                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-1">{{ __('hd::hd.filter_priority') }}</label>
            <select wire:model.live="priorityFilter" class="w-full px-3 py-2 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                <option value="">{{ __('hd::hd.all') }}</option>
                @foreach($priorities as $pr)
                    <option value="{{ $pr->id }}">{{ $pr->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-1">{{ __('hd::hd.filter_category') }}</label>
            <select wire:model.live="categoryFilter" class="w-full px-3 py-2 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                <option value="">{{ __('hd::hd.all') }}</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Tickets Table -->
    <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm transition-all">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-right">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-100 dark:border-gray-800">
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">{{ __('hd::hd.ticket_number') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">{{ __('hd::hd.subject') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">{{ __('hd::hd.customer') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">{{ __('hd::hd.agent') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">{{ __('hd::hd.priority') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">{{ __('hd::hd.status') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">{{ __('hd::hd.sla_deadline') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">{{ __('hd::hd.rating') }}</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider text-left">{{ __('hd::hd.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($tickets as $ticket)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">
                                <span class="bg-gray-100 dark:bg-gray-800 px-2.5 py-1 rounded-lg">{{ $ticket->ticket_number }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                <div>{{ $ticket->subject }}</div>
                                <div class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $ticket->category->name ?? '' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                {{ $ticket->customer->name ?? trans('hd::hd.unassigned') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                {{ $ticket->agent->name ?? trans('hd::hd.unassigned') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold" style="background-color: {{ $ticket->priority->color ?? '#E5E7EB' }}20; color: {{ $ticket->priority->color ?? '#6B7280' }}">
                                    {{ $ticket->priority->name ?? '' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold" style="background-color: {{ $ticket->status->color ?? '#E5E7EB' }}20; color: {{ $ticket->status->color ?? '#3B82F6' }}">
                                    {{ $ticket->status->name ?? '' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                @if($ticket->sla_deadline)
                                    <span class="{{ $ticket->sla_deadline->isPast() ? 'text-red-500 font-bold' : '' }}">
                                        {{ $ticket->sla_deadline->format('Y-m-d H:i') }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-500 font-bold">
                                @if($ticket->rating)
                                    <div class="flex items-center gap-1">
                                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                        <span>{{ $ticket->rating }}/5</span>
                                    </div>
                                @else
                                    <button wire:click="openRating({{ $ticket->id }})" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">
                                        {{ __('hd::hd.add_rating') }}
                                    </button>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-left">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Toggle status button (close / open) -->
                                    <button wire:click="toggleStatus({{ $ticket->id }})" 
                                            title="{{ $ticket->status->is_closed ? __('hd::hd.reopen_ticket') : __('hd::hd.close_ticket') }}"
                                            class="p-1.5 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-500 dark:text-gray-400 transition-all">
                                        <i data-lucide="{{ $ticket->status->is_closed ? 'rotate-ccw' : 'check-circle' }}" class="w-4 h-4"></i>
                                    </button>

                                    <!-- Replies & Timeline -->
                                    <button wire:click="openReplies({{ $ticket->id }})" class="p-1.5 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800 text-blue-600 dark:text-blue-400 transition-all">
                                        <i data-lucide="message-square-more" class="w-4 h-4"></i>
                                    </button>

                                    <!-- Edit -->
                                    <button wire:click="edit({{ $ticket->id }})" title="{{ __('hd::hd.edit_ticket') }}" class="p-1.5 text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-all">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>

                                    <!-- Delete -->
                                    <button onclick="confirmDelete({{ $ticket->id }})" class="p-1.5 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-red-50 dark:hover:bg-red-950/20 text-red-600 dark:text-red-400 transition-all">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                {{ __('hd::hd.no_tickets') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>

    <!-- Create / Edit Modal -->
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm transition-all">
            <div class="bg-white dark:bg-gray-900 rounded-2xl max-w-lg w-full border border-gray-100 dark:border-gray-800 shadow-2xl overflow-hidden animate__animated animate__fadeInUp animate__faster">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <h3 class="text-lg font-black text-gray-900 dark:text-white">
                        {{ $ticketId ? __('hd::hd.edit_ticket') : __('hd::hd.new_ticket') }}
                    </h3>
                    <button wire:click="$set('showCreateModal', false)" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <form wire:submit.prevent="save" class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">{{ __('hd::hd.subject') }} *</label>
                        <input type="text" wire:model="subject" class="w-full px-4 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                        @error('subject') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">{{ __('hd::hd.category') }} *</label>
                            <select wire:model="categoryId" class="w-full px-3 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                                <option value="">{{ __('hd::hd.select') }}</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('categoryId') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">{{ __('hd::hd.priority') }} *</label>
                            <select wire:model="priorityId" class="w-full px-3 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                                <option value="">{{ __('hd::hd.select') }}</option>
                                @foreach($priorities as $pr)
                                    <option value="{{ $pr->id }}">{{ $pr->name }}</option>
                                @endforeach
                            </select>
                            @error('priorityId') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">{{ __('hd::hd.customer') }}</label>
                            <select wire:model="customerId" class="w-full px-3 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                                <option value="">{{ __('hd::hd.select') }}</option>
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->id }}">{{ $cust->name }}</option>
                                @endforeach
                            </select>
                            @error('customerId') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">{{ __('hd::hd.agent') }}</label>
                            <select wire:model="userId" class="w-full px-3 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                                <option value="">{{ __('hd::hd.select') }}</option>
                                @foreach($agents as $ag)
                                    <option value="{{ $ag->id }}">{{ $ag->name }}</option>
                                @endforeach
                            </select>
                            @error('userId') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    @if($ticketId)
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">{{ __('hd::hd.status') }}</label>
                            <select wire:model="statusId" class="w-full px-3 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                                <option value="">{{ __('hd::hd.select') }}</option>
                                @foreach($statuses as $st)
                                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                                @endforeach
                            </select>
                            @error('statusId') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">{{ __('hd::hd.description') }} *</label>
                        <textarea wire:model="description" rows="4" class="w-full px-4 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"></textarea>
                        @error('description') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-2">
                        <button type="button" wire:click="$set('showCreateModal', false)" class="px-5 py-2 text-sm font-bold bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-xl transition-all">
                            {{ __('hd::hd.cancel') }}
                        </button>
                        <button type="submit" class="px-5 py-2 text-sm font-bold bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-500/20 transition-all">
                            {{ __('hd::hd.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Reply / Timeline Modal -->
    @if($showReplyModal && $selectedTicketForReply)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm transition-all">
            <div class="bg-white dark:bg-gray-900 rounded-2xl max-w-2xl w-full border border-gray-100 dark:border-gray-800 shadow-2xl overflow-hidden animate__animated animate__fadeInUp animate__faster flex flex-col max-h-[85vh]">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between flex-shrink-0">
                    <div>
                        <h3 class="text-lg font-black text-gray-900 dark:text-white flex items-center gap-2">
                            <span class="bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded text-xs">{{ $selectedTicketForReply->ticket_number }}</span>
                            <span>{{ $selectedTicketForReply->subject }}</span>
                        </h3>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">
                            {{ __('hd::hd.priority') }}: {{ $selectedTicketForReply->priority->name ?? '' }} | {{ __('hd::hd.status') }}: {{ $selectedTicketForReply->status->name ?? '' }}
                        </p>
                    </div>
                    <button wire:click="$set('showReplyModal', false)" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                
                <div class="flex-1 p-6 overflow-y-auto space-y-6 bg-gray-50 dark:bg-gray-950/40">
                    <!-- Original Description -->
                    <div class="bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-9 h-9 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">
                                {{ substr($selectedTicketForReply->customer->name ?? 'C', 0, 2) }}
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-gray-900 dark:text-white">{{ $selectedTicketForReply->customer->name ?? trans('hd::hd.guest') }}</h4>
                                <p class="text-[10px] text-gray-400 dark:text-gray-500">{{ $selectedTicketForReply->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line">{{ $selectedTicketForReply->description }}</p>
                    </div>

                    <!-- Replies Timeline -->
                    <div class="space-y-4">
                        <h4 class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">{{ __('hd::hd.replies') }}</h4>
                        @forelse($selectedTicketForReply->replies as $reply)
                            <div class="flex gap-4 {{ $reply->user_id ? 'flex-row-reverse' : '' }}">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shrink-0 {{ $reply->user_id ? 'bg-indigo-100 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400' : 'bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400' }}">
                                    {{ $reply->user_id ? substr($reply->user->name, 0, 2) : substr($reply->customer->name ?? 'C', 0, 2) }}
                                </div>
                                <div class="max-w-[75%] rounded-2xl p-4 {{ $reply->user_id ? 'bg-indigo-600 text-white rounded-tl-none' : 'bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 border border-gray-100 dark:border-gray-800 rounded-tr-none shadow-sm' }}">
                                    <div class="flex items-center justify-between gap-4 mb-1">
                                        <span class="text-xs font-bold {{ $reply->user_id ? 'text-white' : 'text-gray-900 dark:text-white' }}">
                                            {{ $reply->user_id ? $reply->user->name : ($reply->customer->name ?? trans('hd::hd.customer')) }}
                                        </span>
                                        <span class="text-[9px] {{ $reply->user_id ? 'text-indigo-200' : 'text-gray-400' }}">
                                            {{ $reply->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <p class="text-sm leading-relaxed whitespace-pre-line">{{ $reply->message }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-xs text-gray-400 py-4">{{ __('hd::hd.no_replies_yet') }}</p>
                        @endforelse
                    </div>
                </div>

                <div class="p-6 border-t border-gray-100 dark:border-gray-800 flex-shrink-0 bg-white dark:bg-gray-900 space-y-4">
                    <!-- Canned Responses Quick Actions -->
                    @if($cannedResponses->count() > 0)
                        <div class="flex flex-wrap gap-1.5 items-center">
                            <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mr-1">{{ __('hd::hd.canned_quick') }}:</span>
                            @foreach($cannedResponses as $cr)
                                <button type="button" wire:click="insertCannedResponse('{{ addslashes($cr->message) }}')" class="px-2.5 py-1 text-xs bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg transition-all font-medium">
                                    {{ $cr->shortcut }}
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <form wire:submit.prevent="submitReply" class="space-y-3">
                        <div>
                            <textarea wire:model="replyMessage" placeholder="{{ __('hd::hd.write_reply_placeholder') }}" rows="3" class="w-full px-4 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"></textarea>
                            @error('replyMessage') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" wire:click="$set('showReplyModal', false)" class="px-5 py-2 text-sm font-bold bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-xl transition-all">
                                {{ __('hd::hd.close') }}
                            </button>
                            <button type="submit" class="px-5 py-2 text-sm font-bold bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-500/20 transition-all">
                                {{ __('hd::hd.send_reply') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Rating Modal -->
    @if($showRateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm transition-all">
            <div class="bg-white dark:bg-gray-900 rounded-2xl max-w-md w-full border border-gray-100 dark:border-gray-800 shadow-2xl overflow-hidden animate__animated animate__fadeInUp animate__faster">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <h3 class="text-lg font-black text-gray-900 dark:text-white">{{ __('hd::hd.rate_ticket') }}</h3>
                    <button wire:click="$set('showRateModal', false)" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <form wire:submit.prevent="submitRating" class="p-6 space-y-4">
                    <div class="flex flex-col items-center justify-center space-y-2 py-4">
                        <label class="block text-sm font-bold text-gray-600 dark:text-gray-300">{{ __('hd::hd.select_rating') }}</label>
                        <div class="flex items-center gap-2">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" wire:click="$set('rating', {{ $i }})" class="p-1 hover:scale-110 transition-transform">
                                    <i data-lucide="star" class="w-8 h-8 {{ $i <= $rating ? 'text-yellow-500 fill-current' : 'text-gray-300 dark:text-gray-700' }}"></i>
                                </button>
                            @endfor
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">{{ __('hd::hd.feedback') }}</label>
                        <textarea wire:model="feedback" rows="3" placeholder="{{ __('hd::hd.feedback_placeholder') }}" class="w-full px-4 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"></textarea>
                    </div>

                    <div class="pt-4 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-2">
                        <button type="button" wire:click="$set('showRateModal', false)" class="px-5 py-2 text-sm font-bold bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-xl transition-all">
                            {{ __('hd::hd.cancel') }}
                        </button>
                        <button type="submit" class="px-5 py-2 text-sm font-bold bg-yellow-500 hover:bg-yellow-600 text-white rounded-xl shadow-lg shadow-yellow-500/20 transition-all">
                            {{ __('hd::hd.submit') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

<script>
    function confirmDelete(id) {
        window.dispatchEvent(new CustomEvent('swal:confirm', {
            detail: {
                title: '{{ __('hd::hd.delete_ticket_confirm') }}',
                text: '{{ __('hd::hd.delete_ticket_text') }}',
                icon: 'warning',
                confirmButtonText: '{{ __('hd::hd.delete') }}',
                cancelButtonText: '{{ __('hd::hd.cancel') }}',
                onConfirm: 'delete',
                params: [id]
            }
        }));
    }
</script>

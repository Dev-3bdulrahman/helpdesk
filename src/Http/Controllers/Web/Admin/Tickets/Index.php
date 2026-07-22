<?php

namespace Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Tickets;

use Livewire\Component;
use Livewire\WithPagination;
use Dev3bdulrahman\Helpdesk\Models\Ticket;
use Dev3bdulrahman\Helpdesk\Models\TicketCategory;
use Dev3bdulrahman\Helpdesk\Models\TicketPriority;
use Dev3bdulrahman\Helpdesk\Models\TicketStatus;
use Dev3bdulrahman\Helpdesk\Models\TicketReply;
use Dev3bdulrahman\Helpdesk\Models\CannedResponse;
use Dev3bdulrahman\Crm\Models\Customer;
use App\Models\User;
use Dev3bdulrahman\Helpdesk\Services\HelpdeskService;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithPagination;

    // Filter properties
    public $search = '';
    public $statusFilter = '';
    public $priorityFilter = '';
    public $categoryFilter = '';

    // Ticket Form Properties
    public $ticketId = null;
    public $subject = '';
    public $description = '';
    public $customerId = '';
    public $userId = ''; // Assigned agent
    public $categoryId = '';
    public $priorityId = '';
    public $statusId = '';
    
    // Reply Form Properties
    public $replyMessage = '';
    public $selectedTicketForReply = null;

    // Rating Properties
    public $rating = 5;
    public $feedback = '';

    // Modal Control Flags
    public $showCreateModal = false;
    public $showReplyModal = false;
    public $showRateModal = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'priorityFilter' => ['except' => ''],
        'categoryFilter' => ['except' => ''],
    ];

    /**
     * Validation rules with localized attributes.
     */
    protected function rules()
    {
        return [
            'subject'      => 'required|string|min:3|max:255',
            'description'  => 'required|string|min:10',
            'categoryId'   => 'required|exists:hd_categories,id',
            'priorityId'   => 'required|exists:hd_priorities,id',
            'customerId'   => 'nullable|exists:crm_customers,id',
            'userId'       => 'nullable|exists:users,id',
            'statusId'     => 'nullable|exists:hd_statuses,id',
        ];
    }

    /**
     * Localized validation attributes.
     */
    protected function validationAttributes()
    {
        return [
            'subject'     => trans('hd::hd.subject'),
            'description' => trans('hd::hd.description'),
            'categoryId'  => trans('hd::hd.category'),
            'priorityId'  => trans('hd::hd.priority'),
            'customerId'  => trans('hd::hd.customer'),
            'userId'      => trans('hd::hd.agent'),
            'statusId'    => trans('hd::hd.status'),
        ];
    }

    /**
     * Localized validation messages.
     */
    protected function messages()
    {
        return [
            'required' => trans('hd::hd.validation_required'),
            'min'      => trans('hd::hd.validation_min'),
            'max'      => trans('hd::hd.validation_max'),
            'exists'   => trans('hd::hd.validation_exists'),
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    /**
     * Load components.
     */
    public function render()
    {
        $companyId = session('active_company_id', 1);

        // Fetch scoped tickets
        $tickets = Ticket::where('company_id', $companyId)
            ->with(['category', 'priority', 'status', 'customer', 'agent'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('subject', 'like', '%' . $this->search . '%')
                      ->orWhere('ticket_number', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status_id', $this->statusFilter);
            })
            ->when($this->priorityFilter, function ($query) {
                $query->where('priority_id', $this->priorityFilter);
            })
            ->when($this->categoryFilter, function ($query) {
                $query->where('category_id', $this->categoryFilter);
            })
            ->latest()
            ->paginate(10);

        // Fetch lookup tables scoped to active company
        $categories = TicketCategory::where('company_id', $companyId)->get();
        $priorities = TicketPriority::where('company_id', $companyId)->get();
        $statuses = TicketStatus::where('company_id', $companyId)->get();
        $cannedResponses = CannedResponse::where('company_id', $companyId)->get();
        $customers = Customer::where('company_id', $companyId)->get();
        $agents = User::all(); // System-wide agents

        return view('hd::livewire.admin.tickets.index', [
            'tickets'         => $tickets,
            'categories'      => $categories,
            'priorities'      => $priorities,
            'statuses'        => $statuses,
            'cannedResponses' => $cannedResponses,
            'customers'       => $customers,
            'agents'          => $agents,
        ]);
    }

    /**
     * Show create modal.
     */
    public function create()
    {
        $this->resetValidation();
        $this->resetForm();
        $this->showCreateModal = true;
    }

    /**
     * Save or update ticket.
     */
    public function save(HelpdeskService $service)
    {
        $this->validate();

        $companyId = session('active_company_id', 1);

        $data = [
            'company_id'  => $companyId,
            'subject'     => $this->subject,
            'description' => $this->description,
            'category_id' => $this->categoryId,
            'priority_id' => $this->priorityId,
            'customer_id' => $this->customerId ?: null,
            'user_id'     => $this->userId ?: null,
            'status_id'   => $this->statusId ?: null,
        ];

        if ($this->ticketId) {
            $ticket = Ticket::findOrFail($this->ticketId);
            $ticket->update($data);
            $this->dispatch('notify', ['type' => 'success', 'message' => trans('hd::hd.ticket_updated')]);
        } else {
            $service->createTicket($data);
            $this->dispatch('notify', ['type' => 'success', 'message' => trans('hd::hd.ticket_created')]);
        }

        $this->showCreateModal = false;
        $this->resetForm();
    }

    /**
     * Edit ticket.
     */
    public function edit($id)
    {
        $this->resetValidation();
        $ticket = Ticket::findOrFail($id);

        $this->ticketId = $ticket->id;
        $this->subject = $ticket->subject;
        $this->description = $ticket->description;
        $this->categoryId = $ticket->category_id;
        $this->priorityId = $ticket->priority_id;
        $this->customerId = $ticket->customer_id;
        $this->userId = $ticket->user_id;
        $this->statusId = $ticket->status_id;

        $this->showCreateModal = true;
    }

    /**
     * Delete ticket.
     */
    public function delete($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->delete();
        $this->dispatch('notify', ['type' => 'success', 'message' => trans('hd::hd.ticket_deleted')]);
    }

    /**
     * Show timeline / replies modal.
     */
    public function openReplies($ticketId)
    {
        $this->selectedTicketForReply = Ticket::with(['replies.user', 'replies.customer', 'status', 'priority', 'category'])->findOrFail($ticketId);
        $this->replyMessage = '';
        $this->showReplyModal = true;
    }

    /**
     * Add reply from Admin agent.
     */
    public function submitReply(HelpdeskService $service)
    {
        $this->validate([
            'replyMessage' => 'required|string|min:2',
        ], [
            'replyMessage.required' => trans('hd::hd.reply_required'),
            'replyMessage.min'      => trans('hd::hd.reply_min'),
        ]);

        $service->addReply($this->selectedTicketForReply, [
            'user_id' => auth()->id(),
            'message' => $this->replyMessage,
        ]);

        $this->replyMessage = '';
        // Reload ticket replies
        $this->selectedTicketForReply->load('replies.user', 'replies.customer');
        $this->dispatch('notify', ['type' => 'success', 'message' => trans('hd::hd.reply_added')]);
    }

    /**
     * Insert canned response into reply text.
     */
    public function insertCannedResponse($message)
    {
        $this->replyMessage .= ($this->replyMessage ? "\n" : "") . $message;
    }

    /**
     * Show rating modal.
     */
    public function openRating($ticketId)
    {
        $this->ticketId = $ticketId;
        $this->rating = 5;
        $this->feedback = '';
        $this->showRateModal = true;
    }

    /**
     * Submit ticket rating.
     */
    public function submitRating(HelpdeskService $service)
    {
        $ticket = Ticket::findOrFail($this->ticketId);
        $service->rateTicket($ticket, (int) $this->rating, $this->feedback);

        $this->showRateModal = false;
        $this->dispatch('notify', ['type' => 'success', 'message' => trans('hd::hd.rating_submitted')]);
    }

    /**
     * Status toggle button (Activate/Deactivate or Toggle Close status).
     * This fulfills the requirement: "اي مكان فيه تفعيل والغاء تفعيل ان يكون هناك زر تفعيل وإلغاء تفعيل ... أقصد اي مكان به حقل الحالة"
     */
    public function toggleStatus($ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);
        $companyId = session('active_company_id', 1);

        // Fetch closed status or open status
        $closedStatus = TicketStatus::where('company_id', $companyId)->where('is_closed', true)->first();
        $openStatus = TicketStatus::where('company_id', $companyId)->where('is_closed', false)->first();

        if ($ticket->status->is_closed) {
            // Re-open ticket
            $newStatusId = $openStatus ? $openStatus->id : 1;
            $ticket->update(['status_id' => $newStatusId]);
            $this->dispatch('notify', ['type' => 'success', 'message' => trans('hd::hd.ticket_opened')]);
        } else {
            // Close ticket
            $newStatusId = $closedStatus ? $closedStatus->id : 2;
            $ticket->update(['status_id' => $newStatusId]);
            $this->dispatch('notify', ['type' => 'success', 'message' => trans('hd::hd.ticket_closed')]);
        }
    }

    /**
     * Reset form fields.
     */
    private function resetForm()
    {
        $this->ticketId = null;
        $this->subject = '';
        $this->description = '';
        $this->customerId = '';
        $this->userId = '';
        $this->categoryId = '';
        $this->priorityId = '';
        $this->statusId = '';
    }
}

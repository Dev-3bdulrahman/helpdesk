<?php

namespace Dev3bdulrahman\Helpdesk\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\HasApiResponse;
use Dev3bdulrahman\Helpdesk\Http\Requests\Api\StoreTicketApiRequest;
use Dev3bdulrahman\Helpdesk\Http\Requests\Api\UpdateTicketApiRequest;
use Dev3bdulrahman\Helpdesk\Http\Requests\Api\StoreTicketReplyApiRequest;
use Dev3bdulrahman\Helpdesk\Http\Resources\TicketResource;
use Dev3bdulrahman\Helpdesk\Models\Ticket;
use Dev3bdulrahman\Helpdesk\Services\HelpdeskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketApiController extends Controller
{
    use HasApiResponse;

    protected HelpdeskService $service;

    public function __construct(HelpdeskService $service)
    {
        $this->service = $service;
    }

    /**
     * List all tickets.
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Ticket::class);

        $companyId = $request->header('X-Company-ID', auth()->user()->company_id ?? 1);

        $tickets = Ticket::where('company_id', $companyId)
            ->with(['category', 'priority', 'status', 'customer', 'agent', 'replies.user', 'replies.customer'])
            ->latest()
            ->get();

        return $this->success(
            TicketResource::collection($tickets),
            __('hd::hd.tickets_retrieved')
        );
    }

    /**
     * Store a new ticket.
     */
    public function store(StoreTicketApiRequest $request): JsonResponse
    {
        $this->authorize('create', Ticket::class);

        $data = $request->validated();
        $data['company_id'] = $request->header('X-Company-ID', auth()->user()->company_id ?? 1);

        $ticket = $this->service->createTicket($data);

        return $this->success(
            new TicketResource($ticket->load(['category', 'priority', 'status', 'customer', 'agent', 'replies'])),
            __('hd::hd.ticket_created'),
            201
        );
    }

    /**
     * Show a single ticket.
     */
    public function show(Ticket $ticket): JsonResponse
    {
        $this->authorize('view', $ticket);

        $ticket->load(['category', 'priority', 'status', 'customer', 'agent', 'replies.user', 'replies.customer']);

        return $this->success(
            new TicketResource($ticket),
            __('hd::hd.ticket_retrieved')
        );
    }

    /**
     * Update an existing ticket.
     */
    public function update(UpdateTicketApiRequest $request, Ticket $ticket): JsonResponse
    {
        $this->authorize('update', $ticket);

        $ticket->update($request->validated());

        return $this->success(
            new TicketResource($ticket->fresh()->load(['category', 'priority', 'status', 'customer', 'agent', 'replies'])),
            __('hd::hd.ticket_updated')
        );
    }

    /**
     * Delete a ticket.
     */
    public function destroy(Ticket $ticket): JsonResponse
    {
        $this->authorize('delete', $ticket);

        $ticket->delete();

        return $this->success(null, __('hd::hd.ticket_deleted'));
    }

    /**
     * Add reply to a ticket.
     */
    public function addReply(StoreTicketReplyApiRequest $request, Ticket $ticket): JsonResponse
    {
        $this->authorize('update', $ticket);

        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $reply = $this->service->addReply($ticket, $data);

        return $this->success(
            new TicketResource($ticket->fresh()->load(['category', 'priority', 'status', 'customer', 'agent', 'replies.user', 'replies.customer'])),
            __('hd::hd.reply_added')
        );
    }
}

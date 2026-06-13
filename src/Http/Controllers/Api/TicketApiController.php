<?php

namespace Dev3bdulrahman\Helpdesk\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Dev3bdulrahman\Helpdesk\Models\Ticket;
use Dev3bdulrahman\Helpdesk\Http\Resources\TicketResource;
use Dev3bdulrahman\Helpdesk\Services\HelpdeskService;
use Illuminate\Support\Facades\Validator;

class TicketApiController extends Controller
{
    protected HelpdeskService $service;

    public function __construct(HelpdeskService $service)
    {
        $this->service = $service;
    }

    /**
     * Get list of tickets for a company.
     */
    public function index(Request $request)
    {
        $companyId = $request->header('X-Company-ID', 1);

        $tickets = Ticket::where('company_id', $companyId)
            ->with(['category', 'priority', 'status', 'customer', 'agent', 'replies.user', 'replies.customer'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data'    => TicketResource::collection($tickets),
        ]);
    }

    /**
     * Create a ticket.
     */
    public function store(Request $request)
    {
        $companyId = $request->header('X-Company-ID', 1);

        $validator = Validator::make($request->all(), [
            'subject'     => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10',
            'category_id' => 'required|exists:hd_categories,id',
            'priority_id' => 'required|exists:hd_priorities,id',
            'customer_id' => 'nullable|exists:crm_customers,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $request->only(['subject', 'description', 'category_id', 'priority_id', 'customer_id']);
        $data['company_id'] = $companyId;

        $ticket = $this->service->createTicket($data);

        return response()->json([
            'success' => true,
            'message' => trans('hd::hd.ticket_created'),
            'data'    => new TicketResource($ticket->load(['category', 'priority', 'status', 'customer', 'agent', 'replies'])),
        ], 217); // Use 217 or 201 Created
    }

    /**
     * Add reply to a ticket.
     */
    public function addReply(Request $request, $id)
    {
        $companyId = $request->header('X-Company-ID', 1);
        $ticket = Ticket::where('company_id', $companyId)->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'message'     => 'required|string|min:2',
            'customer_id' => 'nullable|exists:crm_customers,id',
            'user_id'     => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $request->only(['message', 'customer_id', 'user_id']);

        $reply = $this->service->addReply($ticket, $data);

        return response()->json([
            'success' => true,
            'message' => trans('hd::hd.reply_added'),
            'data'    => new TicketResource($ticket->load(['category', 'priority', 'status', 'customer', 'agent', 'replies.user', 'replies.customer'])),
        ]);
    }
}

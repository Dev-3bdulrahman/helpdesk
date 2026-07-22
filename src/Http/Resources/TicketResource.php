<?php

namespace Dev3bdulrahman\Helpdesk\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'ticket_number' => $this->ticket_number,
            'subject'       => $this->subject,
            'description'   => $this->description,
            'category'      => $this->category->name ?? null,
            'priority'      => $this->priority->name ?? null,
            'priority_color'=> $this->priority->color ?? null,
            'status'        => $this->status->name ?? null,
            'status_color'  => $this->status->color ?? null,
            'is_closed'     => $this->status->is_closed ?? false,
            'customer'      => $this->customer->name ?? null,
            'agent'         => $this->agent->name ?? null,
            'sla_deadline'  => $this->sla_deadline ? $this->sla_deadline->toIso8601String() : null,
            'rating'        => $this->rating,
            'feedback'      => $this->feedback,
            'created_at'    => $this->created_at->toIso8601String(),
            'replies'       => $this->replies->map(function ($reply) {
                return [
                    'id'          => $reply->id,
                    'author'      => $reply->user_id ? ($reply->user->name ?? 'Agent') : ($reply->customer->name ?? 'Customer'),
                    'is_agent'    => (bool) $reply->user_id,
                    'message'     => $reply->message,
                    'created_at'  => $reply->created_at->toIso8601String(),
                ];
            }),
        ];
    }
}

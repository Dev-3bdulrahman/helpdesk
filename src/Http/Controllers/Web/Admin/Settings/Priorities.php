<?php

namespace Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Settings;

use Dev3bdulrahman\Helpdesk\Models\TicketPriority;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

#[Layout('layouts.admin')]
class Priorities extends Component
{
    public string $search = '';
    public bool $isModalOpen = false;
    public ?int $priorityId = null;

    public string $name = '';
    public string $color = '#F59E0B';
    public int $sla_hours = 24;
    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'name'      => 'required|string|max:255',
            'color'     => 'required|string|max:20',
            'sla_hours' => 'required|integer|min:1',
            'status'    => 'required|in:active,inactive',
        ];
    }

    public function openModal(?int $id = null): void
    {
        $this->resetFields();
        if ($id) {
            $p = TicketPriority::findOrFail($id);
            $this->priorityId = $p->id;
            $this->name       = $p->name;
            $this->color      = $p->color ?? '#F59E0B';
            $this->sla_hours  = $p->sla_hours ?? 24;
            $this->status     = $p->status ?? 'active';
        }
        $this->isModalOpen = true;
    }

    public function closeModal(): void
    {
        $this->isModalOpen = false;
        $this->resetFields();
    }

    public function resetFields(): void
    {
        $this->reset(['priorityId', 'name']);
        $this->color     = '#F59E0B';
        $this->sla_hours = 24;
        $this->status    = 'active';
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->validate();
        $companyId = session('active_company_id', 1);

        $data = [
            'company_id'           => $companyId,
            'name'                 => $this->name,
            'color'                => $this->color,
            'sla_hours'            => $this->sla_hours,
            'status'               => $this->status,
            'resolve_within_hours' => $this->sla_hours,
        ];

        if ($this->priorityId) {
            TicketPriority::findOrFail($this->priorityId)->update($data);
            $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.priority_updated')]);
        } else {
            TicketPriority::create($data);
            $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.priority_created')]);
        }

        $this->closeModal();
    }

    #[On('delete')]
    public function delete($id): void
    {
        $targetId = is_array($id) ? ($id['id'] ?? null) : $id;
        if ($targetId) {
            TicketPriority::findOrFail($targetId)->delete();
            $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.priority_deleted')]);
        }
    }

    public function render()
    {
        $companyId  = session('active_company_id', 1);
        $priorities = TicketPriority::where('company_id', $companyId)
            ->where('name', 'like', '%' . $this->search . '%')
            ->withCount('tickets')
            ->orderBy('sla_hours')
            ->paginate(15);

        return view('hd::livewire.admin.settings.priorities', [
            'priorities' => $priorities,
        ])->title(__('hd::hd.priorities_settings'));
    }
}

<?php

namespace Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Settings;

use Dev3bdulrahman\Helpdesk\Models\TicketStatus;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

#[Layout('layouts.admin')]
class Statuses extends Component
{
    public string $search = '';
    public bool $isModalOpen = false;
    public ?int $statusId = null;

    public string $name = '';
    public string $color = '#6B7280';
    public bool $is_closed = false;
    public bool $is_default = false;

    protected function rules(): array
    {
        return [
            'name'       => 'required|string|max:255',
            'color'      => 'required|string|max:20',
            'is_closed'  => 'boolean',
            'is_default' => 'boolean',
        ];
    }

    public function openModal(?int $id = null): void
    {
        $this->resetFields();
        if ($id) {
            $s = TicketStatus::findOrFail($id);
            $this->statusId   = $s->id;
            $this->name       = $s->name;
            $this->color      = $s->color ?? '#6B7280';
            $this->is_closed  = (bool) $s->is_closed;
            $this->is_default = (bool) $s->is_default;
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
        $this->reset(['statusId', 'name', 'is_closed', 'is_default']);
        $this->color = '#6B7280';
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->validate();
        $companyId = session('active_company_id', 1);

        $data = [
            'company_id' => $companyId,
            'name'       => $this->name,
            'color'      => $this->color,
            'is_closed'  => $this->is_closed,
            'is_default' => $this->is_default,
        ];

        if ($this->statusId) {
            TicketStatus::findOrFail($this->statusId)->update($data);
            $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.status_updated')]);
        } else {
            TicketStatus::create($data);
            $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.status_created')]);
        }

        $this->closeModal();
    }

    #[On('delete')]
    public function delete($id): void
    {
        $targetId = is_array($id) ? ($id['id'] ?? null) : $id;
        if ($targetId) {
            TicketStatus::findOrFail($targetId)->delete();
            $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.status_deleted')]);
        }
    }

    public function render()
    {
        $companyId = session('active_company_id', 1);
        $statuses  = TicketStatus::where('company_id', $companyId)
            ->where('name', 'like', '%' . $this->search . '%')
            ->withCount('tickets')
            ->orderBy('name')
            ->paginate(15);

        return view('hd::livewire.admin.settings.statuses', [
            'statuses' => $statuses,
        ])->title(__('hd::hd.statuses_settings'));
    }
}

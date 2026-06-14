<?php

namespace Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Settings;

use Dev3bdulrahman\Helpdesk\Models\TicketCategory;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

#[Layout('layouts.admin')]
class Categories extends Component
{
    public string $search = '';
    public bool $isModalOpen = false;
    public ?int $categoryId = null;

    public string $name = '';
    public string $color = '#3B82F6';
    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'name'   => 'required|string|max:255',
            'color'  => 'required|string|max:20',
            'status' => 'required|in:active,inactive',
        ];
    }

    public function openModal(?int $id = null): void
    {
        $this->resetFields();
        if ($id) {
            $cat = TicketCategory::findOrFail($id);
            $this->categoryId = $cat->id;
            $this->name       = $cat->name;
            $this->color      = $cat->color ?? '#3B82F6';
            $this->status     = $cat->status ?? 'active';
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
        $this->reset(['categoryId', 'name']);
        $this->color  = '#3B82F6';
        $this->status = 'active';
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
            'status'     => $this->status,
        ];

        if ($this->categoryId) {
            TicketCategory::findOrFail($this->categoryId)->update($data);
            $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.category_updated')]);
        } else {
            TicketCategory::create($data);
            $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.category_created')]);
        }

        $this->closeModal();
    }

    #[On('delete')]
    public function delete($id): void
    {
        $targetId = is_array($id) ? ($id['id'] ?? null) : $id;
        if ($targetId) {
            TicketCategory::findOrFail($targetId)->delete();
            $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.category_deleted')]);
        }
    }

    public function render()
    {
        $companyId  = session('active_company_id', 1);
        $categories = TicketCategory::where('company_id', $companyId)
            ->where('name', 'like', '%' . $this->search . '%')
            ->withCount('tickets')
            ->orderBy('name')
            ->paginate(15);

        return view('hd::livewire.admin.settings.categories', [
            'categories' => $categories,
        ])->title(__('hd::hd.categories_settings'));
    }
}

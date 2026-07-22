<?php

namespace Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\CannedResponses;

use Livewire\Component;
use Livewire\WithPagination;
use Dev3bdulrahman\Helpdesk\Models\CannedResponse;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithPagination;

    public $search = '';

    // Form Properties
    public $cannedId = null;
    public $shortcut = '';
    public $title = '';
    public $message = '';

    // Modal Control Flags
    public $showModal = false;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    /**
     * Localized validation rules.
     */
    protected function rules()
    {
        return [
            'shortcut' => 'required|string|min:2|max:50|starts_with:/',
            'title'    => 'required|string|min:3|max:100',
            'message'  => 'required|string|min:3',
        ];
    }

    /**
     * Localized validation attributes.
     */
    protected function validationAttributes()
    {
        return [
            'shortcut' => trans('hd::hd.shortcut'),
            'title'    => trans('hd::hd.canned_title'),
            'message'  => trans('hd::hd.canned_message'),
        ];
    }

    /**
     * Localized validation messages.
     */
    protected function messages()
    {
        return [
            'required'    => trans('hd::hd.validation_required'),
            'min'         => trans('hd::hd.validation_min'),
            'max'         => trans('hd::hd.validation_max'),
            'starts_with' => trans('hd::hd.validation_starts_with_slash'),
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $companyId = session('active_company_id', 1);

        $responses = CannedResponse::where('company_id', $companyId)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('shortcut', 'like', '%' . $this->search . '%')
                      ->orWhere('title', 'like', '%' . $this->search . '%')
                      ->orWhere('message', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('hd::livewire.admin.canned-responses.index', [
            'responses' => $responses,
        ]);
    }

    /**
     * Show modal to create canned response.
     */
    public function create()
    {
        $this->resetValidation();
        $this->resetForm();
        $this->showModal = true;
    }

    /**
     * Save or update canned response.
     */
    public function save()
    {
        $this->validate();

        $companyId = session('active_company_id', 1);

        $data = [
            'company_id' => $companyId,
            'shortcut'   => $this->shortcut,
            'title'      => $this->title,
            'message'    => $this->message,
        ];

        if ($this->cannedId) {
            $response = CannedResponse::findOrFail($this->cannedId);
            $response->update($data);
            $this->dispatch('notify', ['type' => 'success', 'message' => trans('hd::hd.canned_updated')]);
        } else {
            CannedResponse::create($data);
            $this->dispatch('notify', ['type' => 'success', 'message' => trans('hd::hd.canned_created')]);
        }

        $this->showModal = false;
        $this->resetForm();
    }

    /**
     * Edit canned response.
     */
    public function edit($id)
    {
        $this->resetValidation();
        $response = CannedResponse::findOrFail($id);

        $this->cannedId = $response->id;
        $this->shortcut = $response->shortcut;
        $this->title = $response->title;
        $this->message = $response->message;

        $this->showModal = true;
    }

    /**
     * Delete canned response.
     */
    public function delete($id)
    {
        $response = CannedResponse::findOrFail($id);
        $response->delete();
        $this->dispatch('notify', ['type' => 'success', 'message' => trans('hd::hd.canned_deleted')]);
    }

    /**
     * Reset form fields.
     */
    private function resetForm()
    {
        $this->cannedId = null;
        $this->shortcut = '';
        $this->title = '';
        $this->message = '';
    }
}

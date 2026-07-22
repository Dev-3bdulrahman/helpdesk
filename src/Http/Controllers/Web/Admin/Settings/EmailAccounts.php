<?php

namespace Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Settings;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Dev3bdulrahman\Helpdesk\Models\EmailAccount;

class EmailAccounts extends Component
{
    public ?int $accountId = null;
    public string $email = '';
    public string $host = '';
    public int $port = 993;
    public string $encryption = 'ssl';
    public string $username = '';
    public string $password = '';
    public bool $isActive = true;

    public bool $showFormModal = false;

    protected function rules()
    {
        return [
            'email' => 'required|email|max:255',
            'host' => 'required|string|max:255',
            'port' => 'required|integer|min:1|max:65535',
            'encryption' => 'required|in:none,ssl,tls',
            'username' => 'required|string|max:255',
            'password' => $this->accountId ? 'nullable|string|min:6' : 'required|string|min:6',
            'isActive' => 'boolean',
        ];
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $companyId = session('active_company_id', 1);
        $accounts = EmailAccount::where('company_id', $companyId)->latest()->get();

        return view('hd::livewire.admin.settings.email-accounts', [
            'accounts' => $accounts,
        ])->title(__('hd::hd.email_accounts'));
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function edit(int $id): void
    {
        $account = EmailAccount::findOrFail($id);
        $this->accountId = $account->id;
        $this->email = $account->email;
        $this->host = $account->host;
        $this->port = $account->port;
        $this->encryption = $account->encryption;
        $this->username = $account->username;
        $this->password = '';
        $this->isActive = $account->is_active;
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $this->validate();

        $companyId = session('active_company_id', 1);
        $data = [
            'company_id' => $companyId,
            'email' => $this->email,
            'host' => $this->host,
            'port' => $this->port,
            'encryption' => $this->encryption,
            'username' => $this->username,
            'is_active' => $this->isActive,
        ];

        if ($this->password) {
            $data['password'] = encrypt($this->password);
        }

        if ($this->accountId) {
            $account = EmailAccount::findOrFail($this->accountId);
            $account->update($data);
            $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.email_account_updated')]);
        } else {
            EmailAccount::create($data);
            $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.email_account_created')]);
        }

        $this->showFormModal = false;
        $this->resetForm();
    }

    public function toggleActive(int $id): void
    {
        $account = EmailAccount::findOrFail($id);
        $account->update(['is_active' => !$account->is_active]);
        $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.email_account_updated')]);
    }

    public function delete(int $id): void
    {
        EmailAccount::findOrFail($id)->delete();
        $this->dispatch('notify', ['type' => 'success', 'message' => __('hd::hd.email_account_deleted')]);
    }

    private function resetForm(): void
    {
        $this->accountId = null;
        $this->email = '';
        $this->host = '';
        $this->port = 993;
        $this->encryption = 'ssl';
        $this->username = '';
        $this->password = '';
        $this->isActive = true;
    }
}

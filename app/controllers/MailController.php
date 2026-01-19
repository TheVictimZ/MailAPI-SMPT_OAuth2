<?php
/**
 * Mail Provider Controller
 */

namespace App\Controllers;

use App\Models\MailProvider;
use App\Services\GmailService;
use App\Services\OutlookService;
use App\Helpers\Validator;

class MailController extends BaseController
{
    private MailProvider $providerModel;

    public function __construct()
    {
        parent::__construct();
        $this->providerModel = new MailProvider();
    }

    /**
     * List all providers
     */
    public function index(): void
    {
        $this->requireAuth();

        $providers = $this->providerModel->getAllForUser(user_id());

        $this->render('mail/index', [
            'title' => 'Mail Providers',
            'providers' => $providers,
        ]);
    }

    /**
     * Show create form
     */
    public function create(): void
    {
        $this->requireAuth();

        $this->render('mail/create', [
            'title' => 'Add Mail Provider',
        ]);
    }

    /**
     * Store new provider (SMTP)
     */
    public function store(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $data = [
            'name' => $this->input('name'),
            'email' => $this->input('email'),
            'provider_type' => 'smtp',
            'host' => $this->input('host'),
            'port' => $this->input('port'),
            'username' => $this->input('username'),
            'password' => $this->input('password'),
            'encryption' => $this->input('encryption', 'tls'),
        ];

        $validator = new Validator($data);
        $validator
            ->required('name')
            ->required('email')->email('email')
            ->required('host')
            ->required('port')->numeric('port')
            ->required('username')
            ->required('password');

        if ($validator->fails()) {
            set_old_input($data);
            $validator->storeErrors();
            $this->redirectWith('mail/create', 'error', $validator->firstError());
            return;
        }

        // Check if email already exists
        if ($this->providerModel->emailExists(user_id(), $data['email'])) {
            set_old_input($data);
            $this->redirectWith('mail/create', 'error', 'This email is already configured.');
            return;
        }

        // Create provider
        $credentials = [
            'host' => $data['host'],
            'port' => (int)$data['port'],
            'username' => $data['username'],
            'password' => $data['password'],
            'encryption' => $data['encryption'],
        ];

        $isDefault = $this->providerModel->countForUser(user_id()) === 0;

        $id = $this->providerModel->create([
            'user_id' => user_id(),
            'provider_type' => 'smtp',
            'name' => $data['name'],
            'email' => $data['email'],
            'credentials' => $credentials,
            'is_default' => $isDefault,
            'status' => 'active',
        ]);

        if ($id) {
            log_activity('provider_added', "Added SMTP provider: {$data['email']}");
            $this->redirectWith('mail', 'success', 'Mail provider added successfully.');
        } else {
            $this->redirectWith('mail/create', 'error', 'Failed to add provider.');
        }
    }

    /**
     * Show edit form
     */
    public function edit(int $id): void
    {
        $this->requireAuth();

        $provider = $this->providerModel->find($id, user_id());
        
        if (!$provider) {
            $this->redirectWith('mail', 'error', 'Provider not found.');
            return;
        }

        $this->render('mail/edit', [
            'title' => 'Edit Provider',
            'provider' => $provider,
            'credentials' => $this->providerModel->getCredentials($provider),
        ]);
    }

    /**
     * Update provider
     */
    public function update(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $provider = $this->providerModel->find($id, user_id());
        
        if (!$provider) {
            $this->redirectWith('mail', 'error', 'Provider not found.');
            return;
        }

        $data = [
            'name' => $this->input('name'),
        ];

        // Update credentials if provider is SMTP
        if ($provider['provider_type'] === 'smtp') {
            $credentials = $this->providerModel->getCredentials($provider);
            
            $newPassword = $this->input('password');
            $credentials['host'] = $this->input('host', $credentials['host']);
            $credentials['port'] = (int)$this->input('port', $credentials['port']);
            $credentials['username'] = $this->input('username', $credentials['username']);
            $credentials['encryption'] = $this->input('encryption', $credentials['encryption']);
            
            if (!empty($newPassword)) {
                $credentials['password'] = $newPassword;
            }
            
            $data['credentials'] = $credentials;
        }

        if ($this->providerModel->update($id, user_id(), $data)) {
            log_activity('provider_updated', "Updated provider: {$provider['email']}");
            $this->redirectWith('mail', 'success', 'Provider updated successfully.');
        } else {
            $this->redirectWith('mail/edit/' . $id, 'error', 'Failed to update provider.');
        }
    }

    /**
     * Delete provider
     */
    public function delete(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $provider = $this->providerModel->find($id, user_id());
        
        if (!$provider) {
            if (is_ajax()) {
                $this->error('Provider not found', 404);
            }
            $this->redirectWith('mail', 'error', 'Provider not found.');
            return;
        }

        if ($this->providerModel->delete($id, user_id())) {
            log_activity('provider_deleted', "Deleted provider: {$provider['email']}");
            
            if (is_ajax()) {
                $this->success(null, 'Provider deleted successfully.');
            }
            $this->redirectWith('mail', 'success', 'Provider deleted successfully.');
        } else {
            if (is_ajax()) {
                $this->error('Failed to delete provider');
            }
            $this->redirectWith('mail', 'error', 'Failed to delete provider.');
        }
    }

    /**
     * Connect Gmail (OAuth)
     */
    public function connectGmail(): void
    {
        $this->requireAuth();

        if (empty(GOOGLE_CLIENT_ID)) {
            $this->redirectWith('mail', 'error', 'Google OAuth is not configured.');
            return;
        }

        $gmail = new GmailService();
        redirect($gmail->getAuthUrl());
    }

    /**
     * Connect Outlook (OAuth)
     */
    public function connectOutlook(): void
    {
        $this->requireAuth();

        if (empty(MICROSOFT_CLIENT_ID)) {
            $this->redirectWith('mail', 'error', 'Microsoft OAuth is not configured.');
            return;
        }

        $outlook = new OutlookService();
        redirect($outlook->getAuthUrl());
    }
}

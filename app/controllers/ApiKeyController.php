<?php
/**
 * API Key Controller
 */

namespace App\Controllers;

use App\Models\ApiKey;
use App\Helpers\Validator;

class ApiKeyController extends BaseController
{
    private ApiKey $apiKeyModel;

    public function __construct()
    {
        parent::__construct();
        $this->apiKeyModel = new ApiKey();
    }

    /**
     * List all API keys
     */
    public function index(): void
    {
        $this->requireAuth();

        $keys = $this->apiKeyModel->getAllForUser(user_id());

        $this->render('api/keys', [
            'title' => 'API Keys',
            'keys' => $keys,
        ]);
    }

    /**
     * Show create form
     */
    public function create(): void
    {
        $this->requireAuth();

        $this->render('api/create-key', [
            'title' => 'Create API Key',
        ]);
    }

    /**
     * Store new API key
     */
    public function store(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $data = [
            'name' => $this->input('name'),
            'rate_limit' => $this->input('rate_limit', 1000),
            'permissions' => $this->input('permissions', ['send']),
        ];

        $validator = new Validator($data);
        $validator->required('name')->max('name', 100);

        if ($validator->fails()) {
            if (is_ajax()) {
                $this->error($validator->firstError());
            }
            set_old_input($data);
            $validator->storeErrors();
            $this->redirectWith('api-keys/create', 'error', $validator->firstError());
            return;
        }

        $result = $this->apiKeyModel->generate(user_id(), $data);

        if ($result) {
            log_activity('api_key_created', "Created API key: {$data['name']}");
            
            // Store in session to display once
            $_SESSION['new_api_key'] = $result;
            
            if (is_ajax()) {
                $this->success($result, 'API key created successfully.');
            }
            $this->redirectWith('api-keys', 'success', 'API key created! Make sure to copy your secret key - it won\'t be shown again.');
        } else {
            if (is_ajax()) {
                $this->error('Failed to create API key');
            }
            $this->redirectWith('api-keys/create', 'error', 'Failed to create API key.');
        }
    }

    /**
     * Regenerate API key
     */
    public function regenerate(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $key = $this->apiKeyModel->find($id, user_id());
        
        if (!$key) {
            if (is_ajax()) {
                $this->error('API key not found', 404);
            }
            $this->redirectWith('api-keys', 'error', 'API key not found.');
            return;
        }

        $result = $this->apiKeyModel->regenerate($id, user_id());

        if ($result) {
            log_activity('api_key_regenerated', "Regenerated API key: {$key['name']}");
            
            $_SESSION['new_api_key'] = array_merge(['id' => $id], $result);
            
            if (is_ajax()) {
                $this->success($result, 'API key regenerated successfully.');
            }
            $this->redirectWith('api-keys', 'success', 'API key regenerated! Make sure to update your integrations.');
        } else {
            if (is_ajax()) {
                $this->error('Failed to regenerate API key');
            }
            $this->redirectWith('api-keys', 'error', 'Failed to regenerate API key.');
        }
    }

    /**
     * Delete API key
     */
    public function delete(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $key = $this->apiKeyModel->find($id, user_id());
        
        if (!$key) {
            if (is_ajax()) {
                $this->error('API key not found', 404);
            }
            $this->redirectWith('api-keys', 'error', 'API key not found.');
            return;
        }

        if ($this->apiKeyModel->delete($id, user_id())) {
            log_activity('api_key_deleted', "Deleted API key: {$key['name']}");
            
            if (is_ajax()) {
                $this->success(null, 'API key deleted successfully.');
            }
            $this->redirectWith('api-keys', 'success', 'API key deleted successfully.');
        } else {
            if (is_ajax()) {
                $this->error('Failed to delete API key');
            }
            $this->redirectWith('api-keys', 'error', 'Failed to delete API key.');
        }
    }
}

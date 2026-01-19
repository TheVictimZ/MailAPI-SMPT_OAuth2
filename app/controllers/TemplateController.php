<?php
/**
 * Template Controller
 */

namespace App\Controllers;

use App\Models\EmailTemplate;
use App\Helpers\Validator;

class TemplateController extends BaseController
{
    private EmailTemplate $templateModel;

    public function __construct()
    {
        parent::__construct();
        $this->templateModel = new EmailTemplate();
    }

    /**
     * List all templates
     */
    public function index(): void
    {
        $this->requireAuth();

        $templates = $this->templateModel->getAllForUser(user_id());

        $this->render('templates/index', [
            'title' => 'Email Templates',
            'templates' => $templates,
        ]);
    }

    /**
     * Show create form
     */
    public function create(): void
    {
        $this->requireAuth();

        $this->render('templates/create', [
            'title' => 'Create Template',
        ]);
    }

    /**
     * Store new template
     */
    public function store(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $data = [
            'name' => $this->input('name'),
            'subject' => $this->input('subject'),
            'body' => $this->input('body'),
            'category' => $this->input('category', 'general'),
        ];

        $validator = new Validator($data);
        $validator
            ->required('name')->max('name', 100)
            ->required('subject')->max('subject', 255)
            ->required('body');

        if ($validator->fails()) {
            set_old_input($data);
            $validator->storeErrors();
            $this->redirectWith('templates/create', 'error', $validator->firstError());
            return;
        }

        // Extract variables from body
        $variables = $this->templateModel->extractVariables($data['body']);

        $id = $this->templateModel->create([
            'user_id' => user_id(),
            'name' => $data['name'],
            'subject' => $data['subject'],
            'body' => $data['body'],
            'category' => $data['category'],
            'variables' => $variables,
        ]);

        if ($id) {
            log_activity('template_created', "Created template: {$data['name']}");
            $this->redirectWith('templates', 'success', 'Template created successfully.');
        } else {
            $this->redirectWith('templates/create', 'error', 'Failed to create template.');
        }
    }

    /**
     * Show edit form
     */
    public function edit(int $id): void
    {
        $this->requireAuth();

        $template = $this->templateModel->find($id, user_id());
        
        if (!$template) {
            $this->redirectWith('templates', 'error', 'Template not found.');
            return;
        }

        $this->render('templates/edit', [
            'title' => 'Edit Template',
            'template' => $template,
        ]);
    }

    /**
     * Update template
     */
    public function update(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $template = $this->templateModel->find($id, user_id());
        
        if (!$template) {
            $this->redirectWith('templates', 'error', 'Template not found.');
            return;
        }

        $data = [
            'name' => $this->input('name'),
            'subject' => $this->input('subject'),
            'body' => $this->input('body'),
            'category' => $this->input('category', 'general'),
            'is_active' => $this->input('is_active') === 'on',
        ];

        $validator = new Validator($data);
        $validator
            ->required('name')->max('name', 100)
            ->required('subject')->max('subject', 255)
            ->required('body');

        if ($validator->fails()) {
            set_old_input($data);
            $validator->storeErrors();
            $this->redirectWith('templates/edit/' . $id, 'error', $validator->firstError());
            return;
        }

        // Extract variables
        $data['variables'] = $this->templateModel->extractVariables($data['body']);

        if ($this->templateModel->update($id, user_id(), $data)) {
            log_activity('template_updated', "Updated template: {$data['name']}");
            $this->redirectWith('templates', 'success', 'Template updated successfully.');
        } else {
            $this->redirectWith('templates/edit/' . $id, 'error', 'Failed to update template.');
        }
    }

    /**
     * Delete template
     */
    public function delete(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $template = $this->templateModel->find($id, user_id());
        
        if (!$template) {
            if (is_ajax()) {
                $this->error('Template not found', 404);
            }
            $this->redirectWith('templates', 'error', 'Template not found.');
            return;
        }

        if ($this->templateModel->delete($id, user_id())) {
            log_activity('template_deleted', "Deleted template: {$template['name']}");
            
            if (is_ajax()) {
                $this->success(null, 'Template deleted successfully.');
            }
            $this->redirectWith('templates', 'success', 'Template deleted successfully.');
        } else {
            if (is_ajax()) {
                $this->error('Failed to delete template');
            }
            $this->redirectWith('templates', 'error', 'Failed to delete template.');
        }
    }

    /**
     * Preview template
     */
    public function preview(int $id): void
    {
        $this->requireAuth();

        $template = $this->templateModel->find($id, user_id());
        
        if (!$template) {
            $this->error('Template not found', 404);
            return;
        }

        // Sample variables for preview
        $sampleVars = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'company' => 'Acme Inc',
            'date' => date('F d, Y'),
        ];

        $html = $this->templateModel->render($template['body'], $sampleVars);

        header('Content-Type: text/html');
        echo $html;
    }
}

<?php
/**
 * Tester Controller - Mail testing page
 */

namespace App\Controllers;

use App\Models\MailProvider;
use App\Models\EmailTemplate;
use App\Services\MailService;
use App\Helpers\Validator;

class TesterController extends BaseController
{
    private MailProvider $providerModel;
    private EmailTemplate $templateModel;
    private MailService $mailService;

    public function __construct()
    {
        parent::__construct();
        $this->providerModel = new MailProvider();
        $this->templateModel = new EmailTemplate();
        $this->mailService = new MailService();
    }

    /**
     * Show tester page
     */
    public function index(): void
    {
        $this->requireAuth();

        $providers = $this->providerModel->getAllForUser(user_id());
        $templates = $this->templateModel->getActive(user_id());

        $this->render('tester/index', [
            'title' => 'Mail Tester',
            'providers' => $providers,
            'templates' => $templates,
        ]);
    }

    /**
     * Send test email
     */
    public function send(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $data = [
            'to' => $this->input('to'),
            'to_name' => $this->input('to_name'),
            'subject' => $this->input('subject'),
            'body' => $this->input('body'),
            'provider_id' => $this->input('provider_id'),
            'template_id' => $this->input('template_id'),
        ];

        $validator = new Validator($data);
        $validator
            ->required('to')->email('to')
            ->required('subject')
            ->required('body');

        if ($validator->fails()) {
            if (is_ajax()) {
                $this->error($validator->firstError(), 422, $validator->errors());
            }
            set_old_input($data);
            $validator->storeErrors();
            $this->redirectWith('tester', 'error', $validator->firstError());
            return;
        }

        // If template selected, use its subject and body
        if (!empty($data['template_id'])) {
            $template = $this->templateModel->find((int)$data['template_id'], user_id());
            if ($template) {
                $data['subject'] = $template['subject'];
                $data['body'] = $template['body'];
            }
        }

        // Process variables if provided
        $variables = $this->input('variables');
        if ($variables) {
            $vars = json_decode($variables, true) ?? [];
            $data['body'] = $this->templateModel->render($data['body'], $vars);
            $data['subject'] = $this->templateModel->render($data['subject'], $vars);
        }

        // Send test email
        $result = $this->mailService->send(user_id(), [
            'to' => $data['to'],
            'to_name' => $data['to_name'],
            'subject' => $data['subject'],
            'body' => $data['body'],
            'provider_id' => $data['provider_id'] ? (int)$data['provider_id'] : null,
            'template_id' => $data['template_id'] ? (int)$data['template_id'] : null,
            'sent_via' => 'test',
        ]);

        if ($result['success']) {
            if (is_ajax()) {
                $this->success(['message_id' => $result['message_id'] ?? null], 'Test email sent successfully!');
            }
            $this->redirectWith('tester', 'success', 'Test email sent successfully!');
        } else {
            if (is_ajax()) {
                $this->error($result['error'] ?? 'Failed to send email');
            }
            $this->redirectWith('tester', 'error', $result['error'] ?? 'Failed to send email');
        }
    }
}

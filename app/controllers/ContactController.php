<?php
/**
 * Contact Controller
 */

namespace App\Controllers;

use App\Models\Contact;
use App\Helpers\Validator;

class ContactController extends BaseController
{
    private Contact $contactModel;

    public function __construct()
    {
        parent::__construct();
        $this->contactModel = new Contact();
    }

    /**
     * List all contacts
     */
    public function index(): void
    {
        $this->requireAuth();

        $search = $this->input('q');
        
        if ($search) {
            $contacts = $this->contactModel->search(user_id(), $search);
        } else {
            $contacts = $this->contactModel->getAllForUser(user_id());
        }

        $this->render('contacts/index', [
            'title' => 'Contacts',
            'contacts' => $contacts,
            'search' => $search,
        ]);
    }

    /**
     * Show create form
     */
    public function create(): void
    {
        $this->requireAuth();

        $this->render('contacts/create', [
            'title' => 'Add Contact',
        ]);
    }

    /**
     * Store new contact
     */
    public function store(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $data = [
            'name' => $this->input('name'),
            'email' => $this->input('email'),
            'company' => $this->input('company'),
            'phone' => $this->input('phone'),
            'tags' => array_filter(array_map('trim', explode(',', $this->input('tags', '')))),
        ];

        $validator = new Validator($data);
        $validator
            ->required('name')->max('name', 100)
            ->required('email')->email('email');

        if ($validator->fails()) {
            set_old_input($data);
            $validator->storeErrors();
            $this->redirectWith('contacts/create', 'error', $validator->firstError());
            return;
        }

        // Check if email exists
        if ($this->contactModel->emailExists(user_id(), $data['email'])) {
            set_old_input($data);
            $this->redirectWith('contacts/create', 'error', 'A contact with this email already exists.');
            return;
        }

        $id = $this->contactModel->create([
            'user_id' => user_id(),
            'name' => $data['name'],
            'email' => $data['email'],
            'company' => $data['company'],
            'phone' => $data['phone'],
            'tags' => $data['tags'],
        ]);

        if ($id) {
            log_activity('contact_created', "Added contact: {$data['email']}");
            $this->redirectWith('contacts', 'success', 'Contact added successfully.');
        } else {
            $this->redirectWith('contacts/create', 'error', 'Failed to add contact.');
        }
    }

    /**
     * Show edit form
     */
    public function edit(int $id): void
    {
        $this->requireAuth();

        $contact = $this->contactModel->find($id, user_id());
        
        if (!$contact) {
            $this->redirectWith('contacts', 'error', 'Contact not found.');
            return;
        }

        // Decode tags if JSON
        if (isset($contact['tags']) && is_string($contact['tags'])) {
            $contact['tags'] = json_decode($contact['tags'], true) ?? [];
        }

        $this->render('contacts/edit', [
            'title' => 'Edit Contact',
            'contact' => $contact,
        ]);
    }

    /**
     * Update contact
     */
    public function update(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $contact = $this->contactModel->find($id, user_id());
        
        if (!$contact) {
            $this->redirectWith('contacts', 'error', 'Contact not found.');
            return;
        }

        $data = [
            'name' => $this->input('name'),
            'email' => $this->input('email'),
            'company' => $this->input('company'),
            'phone' => $this->input('phone'),
            'tags' => array_filter(array_map('trim', explode(',', $this->input('tags', '')))),
        ];

        $validator = new Validator($data);
        $validator
            ->required('name')->max('name', 100)
            ->required('email')->email('email');

        if ($validator->fails()) {
            $validator->storeErrors();
            $this->redirectWith('contacts/edit/' . $id, 'error', $validator->firstError());
            return;
        }

        // Check email uniqueness
        if ($data['email'] !== $contact['email'] && $this->contactModel->emailExists(user_id(), $data['email'], $id)) {
            $this->redirectWith('contacts/edit/' . $id, 'error', 'A contact with this email already exists.');
            return;
        }

        if ($this->contactModel->update($id, user_id(), $data)) {
            log_activity('contact_updated', "Updated contact: {$data['email']}");
            $this->redirectWith('contacts', 'success', 'Contact updated successfully.');
        } else {
            $this->redirectWith('contacts/edit/' . $id, 'error', 'Failed to update contact.');
        }
    }

    /**
     * Delete contact
     */
    public function delete(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $contact = $this->contactModel->find($id, user_id());
        
        if (!$contact) {
            if (is_ajax()) {
                $this->error('Contact not found', 404);
            }
            $this->redirectWith('contacts', 'error', 'Contact not found.');
            return;
        }

        if ($this->contactModel->delete($id, user_id())) {
            log_activity('contact_deleted', "Deleted contact: {$contact['email']}");
            
            if (is_ajax()) {
                $this->success(null, 'Contact deleted successfully.');
            }
            $this->redirectWith('contacts', 'success', 'Contact deleted successfully.');
        } else {
            if (is_ajax()) {
                $this->error('Failed to delete contact');
            }
            $this->redirectWith('contacts', 'error', 'Failed to delete contact.');
        }
    }

    /**
     * Import contacts
     */
    public function import(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $this->redirectWith('contacts', 'error', 'Please select a valid file.');
            return;
        }

        $file = $_FILES['file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($ext !== 'csv') {
            $this->redirectWith('contacts', 'error', 'Only CSV files are supported.');
            return;
        }

        $handle = fopen($file['tmp_name'], 'r');
        $header = fgetcsv($handle);
        
        $contacts = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) >= 2) {
                $contacts[] = [
                    'name' => $row[0] ?? '',
                    'email' => $row[1] ?? '',
                    'company' => $row[2] ?? null,
                    'phone' => $row[3] ?? null,
                ];
            }
        }
        fclose($handle);

        $result = $this->contactModel->import(user_id(), $contacts);

        log_activity('contacts_imported', "Imported {$result['imported']} contacts");
        $this->redirectWith('contacts', 'success', "Imported {$result['imported']} contacts. {$result['failed']} failed.");
    }

    /**
     * Export contacts
     */
    public function export(): void
    {
        $this->requireAuth();

        $contacts = $this->contactModel->getAllForUser(user_id(), 10000, 0);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="contacts_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Name', 'Email', 'Company', 'Phone']);

        foreach ($contacts as $contact) {
            fputcsv($output, [
                $contact['name'],
                $contact['email'],
                $contact['company'],
                $contact['phone'],
            ]);
        }

        fclose($output);
        exit;
    }
}

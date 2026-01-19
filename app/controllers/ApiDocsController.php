<?php
/**
 * API Documentation Controller
 */

namespace App\Controllers;

class ApiDocsController extends BaseController
{
    /**
     * Show API documentation
     */
    public function index(): void
    {
        $this->view('api/docs', [
            'title' => 'API Documentation',
        ]);
    }

    /**
     * Authentication section
     */
    public function authentication(): void
    {
        $this->redirect('docs#authentication');
    }

    /**
     * Endpoints section
     */
    public function endpoints(): void
    {
        $this->redirect('docs#endpoints');
    }
}

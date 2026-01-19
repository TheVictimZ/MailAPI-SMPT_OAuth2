<?php
/**
 * Settings Controller
 */

namespace App\Controllers;

use App\Models\User;
use App\Helpers\Validator;

class SettingsController extends BaseController
{
    private User $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }

    /**
     * Settings index - redirect to profile
     */
    public function index(): void
    {
        $this->requireAuth();
        redirect_to('settings/profile');
    }

    /**
     * Profile settings
     */
    public function profile(): void
    {
        $this->requireAuth();

        $user = user();
        $settings = $this->userModel->getSettings(user_id());

        $this->render('settings/profile', [
            'title' => 'Profile Settings',
            'user' => $user,
            'settings' => $settings,
        ]);
    }

    /**
     * Update profile
     */
    public function updateProfile(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $data = [
            'name' => $this->input('name'),
            'email' => $this->input('email'),
        ];

        $validator = new Validator($data);
        $validator
            ->required('name')->max('name', 100)
            ->required('email')->email('email');

        // Check email uniqueness
        if ($data['email'] !== user()['email']) {
            $validator->unique('email', 'users', user_id());
        }

        if ($validator->fails()) {
            $validator->storeErrors();
            $this->redirectWith('settings/profile', 'error', $validator->firstError());
            return;
        }

        if ($this->userModel->update(user_id(), $data)) {
            // Update session
            $_SESSION['user_data']['name'] = $data['name'];
            $_SESSION['user_data']['email'] = $data['email'];
            
            log_activity('profile_updated', 'Profile information updated');
            $this->redirectWith('settings/profile', 'success', 'Profile updated successfully.');
        } else {
            $this->redirectWith('settings/profile', 'error', 'Failed to update profile.');
        }
    }

    /**
     * Password settings
     */
    public function password(): void
    {
        $this->requireAuth();

        $this->render('settings/password', [
            'title' => 'Change Password',
        ]);
    }

    /**
     * Update password
     */
    public function updatePassword(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $data = [
            'current_password' => $this->input('current_password'),
            'password' => $this->input('password'),
            'password_confirmation' => $this->input('password_confirmation'),
        ];

        $validator = new Validator($data);
        $validator
            ->required('current_password')
            ->required('password')->min('password', 8)
            ->required('password_confirmation')->match('password_confirmation', 'password', 'Passwords do not match.');

        if ($validator->fails()) {
            $validator->storeErrors();
            $this->redirectWith('settings/password', 'error', $validator->firstError());
            return;
        }

        // Verify current password
        $user = $this->userModel->find(user_id());
        if (!$this->userModel->verifyPassword($data['current_password'], $user['password'])) {
            $this->redirectWith('settings/password', 'error', 'Current password is incorrect.');
            return;
        }

        if ($this->userModel->update(user_id(), ['password' => $data['password']])) {
            log_activity('password_changed', 'Password was changed');
            $this->redirectWith('settings/password', 'success', 'Password changed successfully.');
        } else {
            $this->redirectWith('settings/password', 'error', 'Failed to change password.');
        }
    }

    /**
     * Provider settings
     */
    public function providers(): void
    {
        $this->requireAuth();
        redirect_to('mail');
    }
}

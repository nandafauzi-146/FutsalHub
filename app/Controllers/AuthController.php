<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function showLogin()
    {
        return view('auth/login');
    }

    public function showRegister()
    {
        return view('auth/register');
    }

    public function register()
    {
        $rules = [
            'name'     => 'required|max_length[100]',
            'email'    => 'required|valid_email|max_length[255]|is_unique[users.email]',
            'phone'    => 'required|numeric|min_length[10]|max_length[15]',
            'password' => 'required|min_length[6]',
            'password_confirmation' => 'required|matches[password]',
        ];

        $messages = [
            'name'     => ['required' => 'Nama wajib diisi.'],
            'email'    => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email sudah terdaftar.',
            ],
            'phone'    => [
                'required'   => 'Nomor HP wajib diisi.',
                'numeric'    => 'Nomor HP harus 10-15 digit angka.',
                'min_length' => 'Nomor HP harus 10-15 digit angka.',
                'max_length' => 'Nomor HP harus 10-15 digit angka.',
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 6 karakter.',
            ],
            'password_confirmation' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password tidak cocok.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $users = new UserModel();
        $id = $users->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'phone'    => $this->request->getPost('phone'),
            'password' => $this->request->getPost('password'), // di-hash otomatis oleh UserModel
            'role'     => 'user',
        ]);

        if ($id === false) {
            return redirect()->back()->withInput()->with('errors', $users->errors());
        }

        $this->startSession($users->find($id));

        return redirect()->to('/lapangan')->with('success', 'Registrasi berhasil!');
    }

    public function login()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        $messages = [
            'email'    => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
            ],
            'password' => ['required' => 'Password wajib diisi.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())->findByEmail((string) $this->request->getPost('email'));

        // Hash bcrypt dari Laravel ($2y$...) kompatibel dengan password_verify()
        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('errors', ['email' => 'Email atau password salah.']);
        }

        $this->startSession($user);

        return redirect()
            ->to($user['role'] === 'admin' ? '/admin' : '/lapangan')
            ->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }

    private function startSession(array $user): void
    {
        $session = session();
        $session->regenerate();
        $session->set([
            'isLoggedIn' => true,
            'userId'     => (int) $user['id'],
            'name'       => $user['name'],
            'email'      => $user['email'],
            'role'       => $user['role'],
        ]);
    }
}
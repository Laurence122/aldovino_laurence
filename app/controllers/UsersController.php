<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class UsersController extends Controller {
    public function __construct()
    {
        parent::__construct();
        $this->call->library('session');
        $this->call->library('auth');
        $this->call->model('UsersModel');
        $this->call->library('pagination');
    }

    public function index($page = 1)
    {
        if (!$this->auth->is_logged_in()) {
            redirect('/auth/login');
            exit;
        }

        $logged_in_user = [
            'id' => $this->session->userdata('id'),
            'username' => $this->session->userdata('username'),
            'role' => $this->session->userdata('role')
        ];
        $data['logged_in_user'] = $logged_in_user;

        $q = '';
        if (isset($_GET['q']) && !empty($_GET['q'])) {
            $q = trim($this->io->get('q'));
        }

        $records_per_page = 10;

        $users_data = $this->UsersModel->page($q, $records_per_page, $page);

        $data['users'] = $users_data['records'];
        $total_rows = $users_data['total_rows'];

        $this->pagination->set_options([
            'first_link'     => '',
            'last_link'      => '',
            'next_link'      => 'Next',
            'prev_link'      => 'Previous',
            'page_delimiter' => '/'
        ]);
        $this->pagination->set_theme('github');
        $this->pagination->initialize($total_rows, $records_per_page, $page, 'users/index');
        $data['page'] = $this->pagination->paginate();

        $this->call->view('users/index', $data);
    }

    public function create()
    {
        if (!$this->auth->is_logged_in() || !$this->auth->has_role('admin')) {
            redirect('/auth/login');
            exit;
        }

        if ($this->io->method() === 'post') {
            $username = $this->io->post('username');
            $email = $this->io->post('email');
            $password = $this->io->post('password');
            $role = $this->io->post('role') ?: 'user';

            $data = [
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => $role,
                'created_at' => date('Y-m-d H:i:s')
            ];

            if ($this->UsersModel->insert($data)) {
                redirect('/users');
            } else {
                $data['error'] = 'Failed to create user.';
                $this->call->view('users/create', $data);
            }
        } else {
            $this->call->view('users/create');
        }
    }

    public function update($id)
    {
        if (!$this->auth->is_logged_in()) {
            redirect('/auth/login');
            exit;
        }

        $user = $this->UsersModel->get_user_by_id($id);
        if (!$user) {
            echo "User not found.";
            return;
        }

        if ($this->io->method() === 'post') {
            $username = $this->io->post('username');
            $email = $this->io->post('email');

            $update_data = [
                'username' => $username,
                'email' => $email
            ];

            if ($this->auth->has_role('admin')) {
                $role = $this->io->post('role');
                $password = $this->io->post('password');
                $update_data['role'] = $role;

                if (!empty($password)) {
                    $update_data['password'] = password_hash($password, PASSWORD_DEFAULT);
                }
            }

            if ($this->UsersModel->update($id, $update_data)) {
                redirect('/users');
            } else {
                echo 'Failed to update user.';
            }
        } else {
            $data['user'] = $user;
            $data['is_admin'] = $this->auth->has_role('admin');
            $this->call->view('users/update', $data);
        }
    }

    public function delete($id)
    {
        if (!$this->auth->is_logged_in() || !$this->auth->has_role('admin')) {
            redirect('/auth/login');
            exit;
        }

        if ($this->UsersModel->soft_delete($id)) {
            redirect('/users');
        } else {
            $data['error'] = 'Failed to delete user.';
            $this->call->view('users/index', $data);
        }
    }

    public function register()
    {
        $error = '';

        if ($this->io->method() == 'post') {
            $username = $this->io->post('username');
            $email = $this->io->post('email');
            $password = $this->io->post('password');
            $role = 'user';

            if ($this->auth->register($username, $email, $password, $role)) {
                redirect('/users');
            } else {
                $error = "Registration failed. Username or email may already exist.";
            }
        }

        $this->call->view('auth/register', ['error' => $error]);
    }

    public function login()
    {
        $error = '';

        if ($this->io->method() == 'post') {
            $username = $this->io->post('username');
            $password = $this->io->post('password');

            if ($this->auth->login($username, $password)) {
                redirect('/users');
            } else {
                $error = "Invalid username or password!";
            }
        }

        $this->call->view('auth/login', ['error' => $error]);
    }

    public function dashboard($page = 1)
    {
        if (!$this->auth->is_logged_in()) {
            redirect('/auth/login');
            exit;
        }

        $q = '';
        if (isset($_GET['q']) && !empty($_GET['q'])) {
            $q = trim($this->io->get('q'));
        }

        $records_per_page = 10;

        $users_data = $this->UsersModel->page($q, $records_per_page, $page);
        $data['users'] = $users_data['records'];
        $total_rows = $users_data['total_rows'];

        $this->pagination->set_options([
            'first_link'     => '',
            'last_link'      => '',
            'next_link'      => 'Next',
            'prev_link'      => 'Previous',
            'page_delimiter' => '/'
        ]);
        $this->pagination->set_theme('github');
        $this->pagination->initialize($total_rows, $records_per_page, $page, 'users/dashboard');
        $data['page'] = $this->pagination->paginate();

        $this->call->view('users/dashboard', $data);
    }

    public function logout()
    {
        $this->auth->logout();
        redirect('/auth/login');
    }
}

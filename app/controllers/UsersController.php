<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class UsersController extends Controller {
    public function __construct()
    {
        parent::__construct();
        $this->call->library('session');
        $this->call->library('auth', ['ci' => $this]);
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
            'page_delimiter' => '/',
            'reuse_query_string' => true
        ]);
        $this->pagination->set_theme('github');
        $this->pagination->initialize($total_rows, $records_per_page, $page, 'users/index');
        $data['page'] = $this->pagination->paginate();

        $data['auth'] = $this->auth;

        $this->call->view('users/index', $data);
    }

    public function create()
    {
        if (!$this->auth->is_logged_in() || !$this->auth->is_admin()) {
            redirect('/auth/login');
            exit;
        }

        if ($this->io->method() === 'post') {
            $username = $this->io->post('username');
            $email = $this->io->post('email');
            $password = $this->io->post('password');
            $role_in = $this->io->post('role');
            
            $role = 'user';
            if ($this->auth->is_admin()) {
                switch ($role_in) {
                    case 'admin':
                        $role = 'admin';
                        break;
                    default:
                        $role = 'user';
                }
            }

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
            $update_data = [];

            if ($this->io->post('username')) {
                $update_data['username'] = $this->io->post('username');
            }

            if ($this->io->post('email')) {
                $update_data['email'] = $this->io->post('email');
            }

            if ($this->auth->is_admin()) {
                if ($this->io->post('role')) {
                    $role_in = $this->io->post('role');
                    switch ($role_in) {
                        case 'admin':
                            $update_data['role'] = 'admin';
                            break;
                        default:
                            $update_data['role'] = 'user';
                    }
                }

                if ($this->io->post('password')) {
                    $update_data['password'] = password_hash($this->io->post('password'), PASSWORD_DEFAULT);
                }
            }

            if ($this->UsersModel->update($id, $update_data)) {
                redirect('/users');
            } else {
                echo 'Failed to update user.';
            }
        } else {
            $data['user'] = $user;
            $data['is_admin'] = $this->auth->is_admin();
            $this->call->view('users/update', $data);
        }
    }

    public function delete($id)
    {
        if (!$this->auth->is_logged_in()) {
            redirect('/auth/login');
            exit;
        }
    
        $user_to_delete = $this->UsersModel->get_user_by_id($id);
    
        if (!$user_to_delete) {
            redirect('/users');
            return;
        }
    
        $can_delete = $this->auth->is_admin() || ($this->session->userdata('id') == $id);
    
        if (!$can_delete) {
            redirect('/users');
            return;
        }
    
        $this->UsersModel->delete($id);
        redirect('/users');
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

    public function logout()
    {
        $this->auth->logout();
        redirect('/auth/login');
    }
}

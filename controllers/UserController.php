<?php
/**
 * Admin - User Management Controller
 */
class UserController
{
    public function __construct()
    {
        Auth::requireAdmin();
    }

    public function index()
    {
        $search = Validator::sanitize($_GET['search'] ?? '');
        $role = Validator::sanitize($_GET['role'] ?? '');

        $sql = "SELECT * FROM users WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)";
            $params = array_merge($params, ["%{$search}%", "%{$search}%", "%{$search}%"]);
        }
        if ($role) {
            $sql .= " AND role = ?";
            $params[] = $role;
        }

        $sql .= " ORDER BY created_at DESC";
        $users = Database::fetchAll($sql, $params);

        View::adminLayout('admin/users/index', [
            'users' => $users,
            'search' => $search,
            'role' => $role,
            'pageTitle' => 'User Management',
        ]);
    }

    public function create()
    {
        View::adminLayout('admin/users/form', ['pageTitle' => 'Add User', 'user' => null]);
    }

    public function store()
    {
        CSRF::verify();
        $data = Validator::sanitizeArray($_POST);

        $validator = new Validator($data);
        $validator->required('name', 'Name')
                  ->required('email', 'Email')
                  ->required('phone', 'Phone')
                  ->required('password', 'Password')
                  ->email('email')
                  ->minLength('password', 6, 'Password')
                  ->unique('email', 'users')
                  ->unique('phone', 'users');

        if ($validator->fails()) {
            Response::backWithError($validator->firstError());
            return;
        }

        Database::insert('users', [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'] ?? 'user',
            'address' => $data['address'] ?? '',
            'status' => 'active',
        ]);

        View::flash('success', 'User created successfully.');
        Response::redirect('admin/users');
    }

    public function edit($id)
    {
        $user = Database::fetch("SELECT * FROM users WHERE id = ?", [$id]);
        if (!$user) {
            Response::redirect('admin/users');
            return;
        }

        View::adminLayout('admin/users/form', ['pageTitle' => 'Edit User', 'user' => $user]);
    }

    public function update($id)
    {
        CSRF::verify();
        $data = Validator::sanitizeArray($_POST);

        $validator = new Validator($data);
        $validator->required('name', 'Name')
                  ->required('email', 'Email')
                  ->required('phone', 'Phone')
                  ->email('email')
                  ->unique('email', 'users', 'email', $id)
                  ->unique('phone', 'users', 'phone', $id);

        if ($validator->fails()) {
            Response::backWithError($validator->firstError());
            return;
        }

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => $data['role'] ?? 'user',
            'address' => $data['address'] ?? '',
            'status' => $data['status'] ?? 'active',
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        Database::update('users', $updateData, 'id = ?', [$id]);
        View::flash('success', 'User updated successfully.');
        Response::redirect('admin/users');
    }

    public function delete($id)
    {
        CSRF::verify();
        if ($id == Auth::id()) {
            Response::backWithError('Cannot delete your own account.');
            return;
        }

        Database::update('users', ['status' => 'inactive'], 'id = ?', [$id]);
        View::flash('success', 'User deactivated successfully.');
        Response::redirect('admin/users');
    }
}

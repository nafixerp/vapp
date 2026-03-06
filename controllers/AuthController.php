<?php
/**
 * Authentication Controller
 */
class AuthController
{
    public function loginPage()
    {
        if (Auth::check()) {
            Response::redirect(Auth::isAdmin() ? 'admin/dashboard' : 'user/dashboard');
        }
        View::render('auth/login');
    }

    public function login()
    {
        CSRF::verify();
        $email = Validator::sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $validator = new Validator($_POST);
        $validator->required('email', 'Email')->required('password', 'Password')->email('email');

        if ($validator->fails()) {
            Response::backWithError($validator->firstError());
            return;
        }

        if (Auth::attempt($email, $password)) {
            Response::redirect(Auth::isAdmin() ? 'admin/dashboard' : 'user/dashboard');
        } else {
            Response::backWithError('Invalid email or password.');
        }
    }

    public function logout()
    {
        Auth::logout();
    }
}

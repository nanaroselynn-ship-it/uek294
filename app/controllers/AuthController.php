<?php

class AuthController
{
    // show login page
    public function login()
    {
        require BASE_PATH . '/app/views/auth/login.php';
    }
// handle login request
    public function authenticate()
    {
     // checks if username and password are not empty
        if (!empty($_POST['username']) && !empty($_POST['password'])) {
            //saves user in session
            $_SESSION['user'] = $_POST['username'];
            // redirect to products page
            header('Location: ?controller=products');
            exit;
        }
         // redirect back to login on error
        header('Location: ?controller=auth&action=login&error=1');
        exit;
    }
// logout user and destroy session
    public function logout()
    {
        session_destroy();
        header('Location: ?controller=auth&action=login');
        exit;
    }
}

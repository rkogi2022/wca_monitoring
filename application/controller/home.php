<?php

/**
 * Class Home
 *
 * Please note:
 * Don't use the same name for class and method, as this might trigger an (unintended) __construct of the class.
 * This is really weird behaviour, but documented here: http://php.net/manual/en/language.oop5.decon.php
 *
 */
class Home extends Controller
{
    /**
     * PAGE: index
     * This method handles what happens when you move to http://yourproject/home/index (which is the default page btw)
     */

    public function index($programId = 'hjVPbjxcTZU')
    {
        session_start();
        if (!isset($_SESSION['user_email'])) {
            header("Location: " . URL . "login/index");
            exit;
        }

        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/home_header.php';
        require APP . 'view/home/index.php';
    }

    public function getUserProfile()
    {
        session_start();
        if (!isset($_SESSION['user_email'])) {
            echo json_encode(['error' => 'Not logged in']);
            exit;
        }
        if ($this->model === null) {
            echo "Model not loaded properly!";
            exit();
        }

        $email = $_SESSION['user_email'];
        $user = $this->model->get_user_by_email($email);

        if ($user) {
            $name = ucwords(str_replace(['.', '_', '-'], ' ', explode('@', $user->email)[0]));
            echo json_encode([
                'name' => $name,
                'email' => $user->email
            ]);
        } else {
            echo json_encode(['error' => 'User not found']);
        }
    }
    
}
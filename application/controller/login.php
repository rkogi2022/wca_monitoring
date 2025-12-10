<?php
use Google\Client as Google_Client;
use Google\Service\Oauth2;

class Login extends Controller
{
   
    public function index(){
        if (isset($_GET['error'])) {
            $invalid_credentials = '<div class="error-msg"> Invalid email or password </div>';
        }
        require APP . 'view/login/index.php';
    }

    public function loginUser() 
    {

        session_start();

        if ($this->model === null) {
            exit("Model not loaded properly!");
        }

        $staff = $this->model->getStaff($_POST["inputEmailAddress"]);

        if (!$staff || empty($staff->password)) {
            header('Location:' . URL . 'login/index?error=invalid_credentials');
            exit();
        }

        $is_correct_user = password_verify($_POST["inputPassword"], $staff->password);
        
        if ($is_correct_user) {
            $_SESSION['user_email'] = $staff->email;
            $_SESSION['user'] = ucfirst(explode('@', $staff->email)[0]);

            header('Location:' . URL . 'home/index/');
            exit();
        } else {
            header('Location:' . URL . 'login/index?error=invalid_credentials');
            exit();
        }
    }
 
    
    public function password_reset() {
        session_start();

        if (isset($_GET['error'])) {
            $invalid_credentials = '<div class="error-msg"> An error occured, please try again.</div>';
        } elseif (isset($_GET['success'])) {
            $successful_login = '<div class="success-msg"> Password reset successfully. Taking you back to login page...</div>';
            // Redirect after displaying success message.
            echo '<script>
                    setTimeout(function() {
                        window.location.href = "' . URL . 'login/index/";
                    }, 1700); 
                  </script>';

        } elseif (isset($_GET['null'])) {
            $null_result = '<div class="error-msg"> No user found with the given email address.</div>';
        }
        require APP . 'view/login/forgot_password.php';
    }

 
    public function submit_password_reset() {
        if ($this->model === null) {
            echo "Model not loaded properly!";
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['inputEmailAddress'];
            $newPassword1 = $_POST['newPassword1'];

            $hashed_password = password_hash($newPassword1, PASSWORD_DEFAULT); 
            // Call model function to reset password
            $update_query = $this->model->reset_password($email, $hashed_password);

            if ($update_query) {
                header('Location:' . URL . 'login/password_reset?success');
            } else {
                header('Location:' . URL . 'login/password_reset?null');
            }

        } else {
            // redirect the user back to the sign in page upon failed validation to try again
            header('Location:' . URL . 'login/password_reset?error=invalid_credentials');
        }

    }

    public function logout(){
        session_start();
        session_unset();
        session_destroy();
        header('Location:' . URL . 'login/index/');
    }

        public function loginWithGoogle() {
        session_start();
    
        $client = new Google_Client();
        $client->setClientId('1031515607275-bh9jups0cicpv7u81qhhfh01dr1riom3.apps.googleusercontent.com');
        $client->setClientSecret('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');
        $client->setRedirectUri('https://dhis2data.evidenceaction.org/login/googleCallback');
        $client->addScope('email');
        $client->addScope('profile');
        $client->setPrompt('select_account');
    
        $auth_url = $client->createAuthUrl();
        header('Location: ' . filter_var($auth_url, FILTER_SANITIZE_URL));
        exit();
    }
    
    public function googleCallback() {
        session_start();

        require_once __DIR__ . '/../../vendor/autoload.php';
        require_once __DIR__ . '/../config/config.php';

        if ($this->model === null) {
            echo "Model not loaded properly!";
            exit();
        }

        try {
            // Setup Google Client
            $client = new Google_Client();
            $client->setClientId('1031515607275-bh9jups0cicpv7u81qhhfh01dr1riom3.apps.googleusercontent.com');
            $client->setClientSecret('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');
            $client->setRedirectUri('https://dhis2data.evidenceaction.org/login/googleCallback');
            $client->addScope('email');
            $client->addScope('profile');

            if (!isset($_GET['code'])) {
                throw new Exception("Authorization code not found in callback.");
            }

            // Exchange auth code for access token
            $accessToken = $client->fetchAccessTokenWithAuthCode($_GET['code']);

            if (!is_array($accessToken) || isset($accessToken['error'])) {
                $errorMsg = isset($accessToken['error_description']) ? $accessToken['error_description'] : json_encode($accessToken);
                throw new Exception("Access token error: " . $errorMsg);
            }

            $client->setAccessToken($accessToken['access_token']);

            // Retrieve user info
            $oauth2 = new \Google\Service\Oauth2($client);
            $googleUser = $oauth2->userinfo->get();

            if (!isset($googleUser->email)) {
                throw new Exception("Unable to retrieve Google account email.");
            }

            $email = $googleUser->email;
            $staff = $this->model->getStaff($email);

            if ($staff) {
                $_SESSION['user_email'] = $staff->email;
                $_SESSION['role'] = $staff->role;
                $_SESSION['department'] = json_decode($staff->department, true);
                $_SESSION['position'] = $staff->position;
                $_SESSION['user'] = ucfirst(explode('@', $staff->email)[0]);

                header('Location: ' . URL . 'home/index/');
                exit();
            } else {
                header('Location: ' . URL . 'login/index?error=user_not_found');
                exit();
            }
        } catch (Exception $e) {
            error_log("Google Login Error: " . $e->getMessage());
            header('Location: ' . URL . 'login/index?error=' . urlencode($e->getMessage()));
            exit();
        }
    }

    // public function loginWithGoogle() {
    //     session_start();
    
    //     $client = new Google_Client();
    //     $client->setClientId('1008330128121-h7ii2eg6jlgk8slk3ukli93uimal6k6q.apps.googleusercontent.com');
    //     $client->setClientSecret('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');
    //     $client->setRedirectUri('http://localhost/wca_monitoring/login/googleCallback');
    //     $client->addScope('email');
    //     $client->addScope('profile');
    //     $client->setPrompt('select_account');
    
    //     $auth_url = $client->createAuthUrl();
    //     header('Location: ' . filter_var($auth_url, FILTER_SANITIZE_URL));
    //     exit();
    // }
    
    // public function googleCallback() {
    //     session_start();

    //     require_once __DIR__ . '/../../vendor/autoload.php';
    //     require_once __DIR__ . '/../config/config.php';

    //     if ($this->model === null) {
    //         echo "Model not loaded properly!";
    //         exit();
    //     }

    //     try {
    //         // Setup Google Client
    //         $client = new Google_Client();
    //         $client->setClientId('1008330128121-h7ii2eg6jlgk8slk3ukli93uimal6k6q.apps.googleusercontent.com');
    //         $client->setClientSecret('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');
    //         $client->setRedirectUri('http://localhost/wca_monitoring/login/googleCallback');
    //         $client->addScope('email');
    //         $client->addScope('profile');

    //         if (!isset($_GET['code'])) {
    //             throw new Exception("Authorization code not found in callback.");
    //         }

    //         // Exchange auth code for access token
    //         $accessToken = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    //         if (!is_array($accessToken) || isset($accessToken['error'])) {
    //             $errorMsg = isset($accessToken['error_description']) ? $accessToken['error_description'] : json_encode($accessToken);
    //             throw new Exception("Access token error: " . $errorMsg);
    //         }

    //         $client->setAccessToken($accessToken['access_token']);

    //         // Retrieve user info
    //         $oauth2 = new \Google\Service\Oauth2($client);
    //         $googleUser = $oauth2->userinfo->get();

    //         if (!isset($googleUser->email)) {
    //             throw new Exception("Unable to retrieve Google account email.");
    //         }

    //         $email = $googleUser->email;
    //         $staff = $this->model->getStaff($email);

    //         if ($staff) {
    //             $_SESSION['user_email'] = $staff->email;
    //             $_SESSION['role'] = $staff->role;
    //             $_SESSION['department'] = json_decode($staff->department, true);
    //             $_SESSION['position'] = $staff->position;
    //             $_SESSION['user'] = ucfirst(explode('@', $staff->email)[0]);

    //             header('Location: ' . URL . 'home/index/');
    //             exit();
    //         } else {
    //             header('Location: ' . URL . 'login/index?error=user_not_found');
    //             exit();
    //         }
    //     } catch (Exception $e) {
    //         error_log("Google Login Error: " . $e->getMessage());
    //         header('Location: ' . URL . 'login/index?error=' . urlencode($e->getMessage()));
    //         exit();
    //     }
    // }
   
}






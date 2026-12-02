<?php

namespace App\Controllers;

use App\Configuration;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles user login attempts. If the login form is submitted, it attempts to authenticate the user
     * with the provided credentials. Upon successful login, the user is redirected to the catalogue.
     * If authentication fails, an error message is displayed on the login page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     */
    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $message = null;
        if ($request->isPost()) {
            $username = $request->post('login') ?? $request->post('username');
            $password = $request->post('password');
            if (
                is_string($username)
                && is_string($password)
                && $this->app->getAuthenticator()->login($username, $password)
            ) {
                return $this->redirect($this->url('home.index'));
            }
            $message = 'Nesprávne prihlasovacie meno alebo heslo.';
        }

        return $this->html(compact('message'));
    }

    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $message = null;
        if ($request->isPost()) {
            $username = $request->post('username');
            $email = $request->post('email');
            $password = $request->post('password');
            $passwordConfirmation = $request->post('password_confirmation');
            $username = is_string($username) ? trim($username) : '';
            $email = is_string($email) ? trim($email) : '';

            if (
                $username === ''
                || $email === ''
                || !is_string($password)
                || !is_string($passwordConfirmation)
                || !preg_match('/^[a-zA-Z0-9._-]{3,40}$/', $username)
            ) {
                $message = 'Vyplňte platné prihlasovacie meno, e-mail a heslo.';
            } elseif (strlen($email) > 255 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                $message = 'Zadajte platnú e-mailovú adresu.';
            } elseif (strlen($password) < 8) {
                $message = 'Heslo musí mať aspoň 8 znakov.';
            } elseif ($password !== $passwordConfirmation) {
                $message = 'Heslá sa nezhodujú.';
            } elseif (
                User::getCount(
                    'username = ? OR email = ? OR username = ? OR email = ?',
                    [$username, $email, $email, $username]
                ) > 0
            ) {
                $message = 'Prihlasovacie meno alebo e-mail sa už používa.';
            } else {
                $user = new User();
                $user->username = $username;
                $user->email = $email;
                $user->password_hash = password_hash($password, PASSWORD_DEFAULT);
                $user->role = 'user';
                $user->save();

                $this->app->getAuthenticator()->login($username, $password);
                return $this->redirect($this->url('home.index'));
            }
        }

        return $this->html(compact('message'));
    }

    /**
     * Logs out the current user.
     *
     * This action terminates the user's session and redirects them to a view. It effectively clears any authentication
     * tokens or session data associated with the user.
     *
     * @return Response The redirect response after logout.
     */
    public function logout(Request $request): Response
    {
        if ($request->isPost()) {
            $this->app->getAuthenticator()->logout();
        }
        return $this->redirect($this->url('home.index'));
    }
}

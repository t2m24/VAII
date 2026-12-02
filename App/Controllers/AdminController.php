<?php

namespace App\Controllers;

use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AdminController
 *
 * This controller manages admin-related actions within the application.It extends the base controller functionality
 * provided by BaseController.
 *
 * @package App\Controllers
 */
class AdminController extends BaseController
{
    /**
     * Authorizes actions in this controller.
     *
     * Only the admin role can access the admin controller.
     *
     * @param string $action The name of the action to authorize.
     * @return bool Whether the current user can access this action.
     */
    public function authorize(Request $request, string $action): bool
    {
        $identity = $this->user->getIdentity();
        return $action === 'index' && $identity instanceof User && $identity->getRole() === 'admin';
    }

    /**
     * Displays the index page of the admin panel.
     *
     * This action requires authorization. It returns an HTML response for the admin dashboard or main page.
     *
     * @return Response Returns a response object containing the rendered HTML.
     */
    public function index(Request $request): Response
    {
        return $this->html();
    }
}

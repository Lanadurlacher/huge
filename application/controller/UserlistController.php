<?php

/**
 * Shows a read-only list of all users with their group name.
 * Derived from the admin view, but visible for every logged in user.
 */
class UserlistController extends Controller
{
    /**
     * Construct this object by extending the basic Controller class
     */
    public function __construct()
    {
        parent::__construct();

        // this entire controller should only be visible/usable by logged in users
        Auth::checkAuthentication();
    }

    /**
     * This method controls what happens when you move to /userlist or /userlist/index in your app.
     */
    public function index()
    {
        $this->View->render('userlist/index', array(
                'users' => UserModel::getPublicProfilesOfAllUsers())
        );
    }
}

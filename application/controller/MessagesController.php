<?php

class MessagesController extends Controller
{
    
    public function __construct()
    {
        parent::__construct();
    }

    
    public function index()
    {
        $this->View->render('messages/index', array(
            'users' => UserModel::getPublicProfilesOfAllUsers())
        );
    }

    public function chatForm($user_id)
    {
        if (isset($user_id)) {
            $this->View->render('messages/chatForm', array(
                'user' => UserModel::getPublicProfileOfUser($user_id))
            );
        } else {
            Redirect::home();
        }
    }
    

}

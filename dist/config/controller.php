<?php
set_include_path(realpath($_SERVER['DOCUMENT_ROOT']));
require_once 'config/functions/roles.php';
require_once 'config/functions/general.php';
require_once 'config/system.php';


class Controller {

    private $Role;
    private $System;

    protected $user;

    public function __construct($username) {
        $this->Role = new Roles();
        $this->System = new System;
        $this->user = $username;
    }

    public function dashboard() {

        if ($this->System->App->tenant === "KUDR") {
            $depart = $this->Role->{$this->user}->department;
            $subdepart  = $this->Role->{$this->user}->sub_department;

            switch($depart) {
                case 'management':
                    $dashboard =  General::getDashboard($depart."-".$subdepart);
                break;
                default:
                    $dashboard =  General::getDashboard($subdepart);
                break;

            }
            return $dashboard;
        } elseif ($this->System->App->tenant === "KUTT") {
            $depart = $this->Role->{$this->user}->department;
            $subdepart  = $this->Role->{$this->user}->sub_department;

            switch($depart) {
                case 'management':
                    $dashboard =  General::getDashboard($depart."-".$subdepart);
                break;
                default:
                    $dashboard =  General::getDashboard($subdepart);
                break;

            }
            return $dashboard;
        }
    }

    public function modals() {
        $modals = [General::getModal("pin-projects"), General::getModal("add-notes")];

        if($this->System->App->tenant === "KUP") {
            if($this->Role->{$this->user}->sub_department == "registration") {
                $modals[] = General::getModal("add-letter-in");
            }
        }
        return $modals;
    }

    public function buttons() {
        $buttons = [General::getButton("add-notes")];
        if($this->System->App->tenant === "KUP") {
            switch($this->Role->{$this->user}->sub_department){
                case 'registration':
                    $buttons[] = General::getButton("add-letters");
                break;
            }
        }
        return $buttons;
    }

    public function sidebar() {
        $department = $this->Role->{$this->user}->department;
        $sub = $this->Role->{$this->user}->sub_department;
        $sidebar = [];

        switch($department) {
            case 'management':
                switch ($sub) {
                    case 'finance':
                        $sidebar = (object) [
                            'primary' => '',
                            'secondary' => ''
                        ];
                    break;

                    case 'operation':
                        $sidebar = (object) [
                        ];
                    break;
                }
            break;
            case 'finance' :
                $sidebar = (object) [
                ];
                break;
            case 'geospatial':
                switch ($sub) {
                    case 'charting':
                        $sidebar = (object) [
                        ];
                    break;
                    case 'translation':
                        $sidebar = (object) [
                        ];
                    break;
                }
            break;
            default:
                break;
        }
    }

    public function pageTitle() {
        return General::pageTitle();
    }

    public function mainBreadcrumb() {
        return General::mainBreadcrumb();
    }

    public function subBreadcrumb() {
        return General::subBreadcrumb();
    }
}
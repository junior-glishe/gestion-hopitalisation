<?php
class AccueilController extends Controller
{
    public function index(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect($_SESSION['user']['role'] . '/dashboard');
        }

        $this->render('accueil/landing', [], false);
    }
}

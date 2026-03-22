<?php
// app/controllers/DashboardController.php

class DashboardController
{
    private RequestModel $reqModel;

    public function __construct()
    {
        requireLogin();
        $this->reqModel = new RequestModel();
    }

    public function index(): void
    {
        $isAdmin  = isAdmin();
        $userId   = (int) $_SESSION['user_id'];

        $stats   = $this->reqModel->stats($isAdmin, $userId);
        $latest  = $this->reqModel->latest(6, $isAdmin, $userId);

        render('dashboard/index', compact('stats', 'latest', 'isAdmin'));
    }
}

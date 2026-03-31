<?php
// app/Controllers/DashboardController.php

class DashboardController
{
    public function index(): void
    {
        Auth::requireLogin();

        $bookModel     = new BookModel();
        $userModel     = new UserModel();
        $reviewModel   = new ReviewModel();
        $sessionModel  = new SessionModel();
        $progressModel = new ProgressModel();

        $recentBooks    = $bookModel->getRecent(6);
        $upcomingSess   = $sessionModel->getUpcoming(3);
        $myProgress     = $progressModel->getByUser(Auth::id());
        $totalBooks     = $bookModel->count();
        $totalMembers   = $userModel->count();
        $totalReviews   = $reviewModel->count();
        $totalSessions  = $sessionModel->count();

        include ROOT_PATH . 'app/Views/dashboard/index.php';
    }
}

<?php

namespace App\Controllers;

use App\Models\Proposal;
use App\Helpers\Csrf;

class ProposalController {
    private $proposalModel;

    public function __construct() {
        $this->proposalModel = new Proposal();
    }

    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'freelancer') {
                die("Unauthorized");
            }

            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                die("CSRF Token Invalid");
            }

            $data = [
                'project_id' => $_POST['project_id'],
                'freelancer_id' => $_SESSION['user_id'],
                'bid_amount' => (int)$_POST['bid_amount'],
                'cover_letter' => strip_tags($_POST['cover_letter'])
            ];

            if ($this->proposalModel->create($data)) {
                $_SESSION['success'] = "تم إرسال عرضك بنجاح!";
                header('Location: /projects/' . $data['project_id']);
                exit;
            }
        }
    }
}

<?php
namespace App\Controllers\User;
use App\Controllers\BaseController;
use App\Models\ItemModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $itemModel = new ItemModel();
        $data['items'] = $itemModel->orderBy('id', 'DESC')->findAll();
        return view('user/dashboard', $data);
    }
}
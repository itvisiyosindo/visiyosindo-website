<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AfterSalesPage;
use Illuminate\View\View;

class AfterSalesController extends Controller
{
    public function index(): View
    {
        $config = AfterSalesPage::getConfig();
        $waNumber = AfterSalesPage::whatsappNumber($config['contact_whatsapp'] ?? '+62 896-3098-5976');

        return view('pages.after-sales', compact('config', 'waNumber'));
    }
}

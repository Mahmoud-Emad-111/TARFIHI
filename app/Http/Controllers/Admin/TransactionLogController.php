<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionLogController extends Controller
{
    public function index()
    {
        $page_title = __('All Logs');
        $transactionLogs = Transaction::with('plan')->orderBy('id', 'desc')->get();
        return view('admin.sections.Transaction.index', compact('page_title', 'transactionLogs'));
    }

    public function pending()
    {
        $page_title = __('Pending Logs');
        $transactionLogs = Transaction::with('plan')->where('status', 2)->orderBy('id', 'desc')->get();
        return view('admin.sections.Transaction.index', compact('page_title', 'transactionLogs'));
    }

    public function active()
    {
        $page_title = __('Active Logs');
        $transactionLogs = Transaction::with('plan')->where('status', 1)->orderBy('id', 'desc')->get();
        return view('admin.sections.Transaction.index', compact('page_title', 'transactionLogs'));
    }

    public function cancel()
    {
        $page_title = __('Cancelled Logs');
        $transactionLogs = Transaction::with('plan')->where('status', 3)->orderBy('id', 'desc')->get();
        return view('admin.sections.Transaction.index', compact('page_title', 'transactionLogs'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard page
     */
    public function index()
    {
        return view('dashboard.index');
    }

    /**
     * Get sales data for DataTable
     */
    public function getSalesData()
    {
        $sales = \App\Models\SaleData::orderBy('date', 'desc')->get();
        return response()->json($sales);
    }
}

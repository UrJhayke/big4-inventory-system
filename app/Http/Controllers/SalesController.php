<?php

namespace App\Http\Controllers;

use App\Models\Sale; // Siguraduhin na na-import mo 'yung Sale model
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index()
    {
        // Kunin lahat ng sales records
        $sales = Sale::all(); 
        
        // I-return 'yung view
        return view('sales.index', compact('sales'));
    }

    // Pwede mo na ring i-add 'yung iba para hindi na mag-error sa future:
    public function create()
    {
        return view('sales.create');
    }
}
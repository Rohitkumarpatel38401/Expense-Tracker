<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Budget;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        $userId = auth()->id();

        // Selected month or current month
        $month = $request->month ?? date('m');
        $year = date('Y');

        // Budget of selected month
        $budget = Budget::where('user_id',$userId)
                ->where('month',$month)
                ->where('year',$year)
                ->value('amount') ?? 0;

        // Expenses of selected month
        $expenses = Expense::where('user_id',$userId)
                ->whereMonth('date',$month)
                ->whereYear('date',$year)
                ->sum('amount');

        // Remaining
        $remaining = $budget - $expenses;

        // Recent expenses
        $recentExpenses = Expense::with('category')
                        ->where('user_id',$userId)
                        ->latest()
                        ->take(5)
                        ->get();

        // Category wise expenses
        $categoryExpenses = Expense::select(
                'categories.name',
                DB::raw('SUM(expenses.amount) as total')
            )
            ->join('categories','expenses.category_id','=','categories.id')
            ->where('expenses.user_id',$userId)
            ->whereMonth('expenses.date',$month)
            ->whereYear('expenses.date',$year)
            ->groupBy('categories.name')
            ->get();

        // Budget history
        $budgets = Budget::where('user_id',$userId)
                ->orderBy('year','desc')
                ->orderBy('month','desc')
                ->get();

        return view('dashboard',compact(
            'budget',
            'expenses',
            'remaining',
            'recentExpenses',
            'categoryExpenses',
            'budgets',
            'month'
        ));

    }
}
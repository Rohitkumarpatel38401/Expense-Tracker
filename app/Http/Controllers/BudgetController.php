<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Budget;
use App\Models\Expense;

class BudgetController extends Controller
{

    /**
     * Show Create Budget Page
     */
    public function create()
    {
        return view('budgets.create');
    }


    /**
     * Budget List Page
     */
    public function index()
    {
        $budgets = Budget::where('user_id', auth()->id())
                    ->orderBy('year', 'desc')
                    ->orderBy('month', 'desc')
                    ->get();

        foreach ($budgets as $b) {

            $expenses = Expense::where('user_id', auth()->id())
                        ->whereMonth('date', $b->month)
                        ->whereYear('date', $b->year)
                        ->sum('amount');

            $b->expenses  = $expenses;
            $b->remaining = $b->amount - $expenses;
        }

        return view('budgets.index', compact('budgets'));
    }


    /**
     * Store Budget
     */
    public function store(Request $request)
    {

        $request->validate(
            [
                'month'  => 'required|integer|min:1|max:12',
                'year'   => 'required|integer|min:2020|max:2100',
                'amount' => 'required|numeric|min:0'
            ],
            [
                'month.required'  => 'Please select a month.',
                'year.required'   => 'Year is required.',
                'amount.required' => 'Budget amount is required.',
                'amount.numeric'  => 'Budget must be a number.'
            ]
        );


        try {

            Budget::updateOrCreate(

                [
                    'user_id' => auth()->id(),
                    'month'   => $request->month,
                    'year'    => $request->year
                ],

                [
                    'amount'  => $request->amount
                ]

            );


            return redirect()
                    ->route('dashboard', ['month' => $request->month])
                    ->with('success', 'Budget saved successfully.');

        } 
        catch (\Exception $e) {

            return back()
                    ->withInput()
                    ->with('error', 'Something went wrong. Please try again.');

        }

    }

}
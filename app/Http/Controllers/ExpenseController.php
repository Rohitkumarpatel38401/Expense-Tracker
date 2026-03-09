<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Category;

class ExpenseController extends Controller
{

    // Expense List
    public function index()
    {
        $expenses = Expense::with('category')
                    ->where('user_id', auth()->id())
                    ->latest()
                    ->get();

        return view('expenses.index', compact('expenses'));
    }


    // Create Expense Page
    public function create()
    {
        $categories = Category::all();

        return view('expenses.create', compact('categories'));
    }


    public function store(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric',
        'category_id' => 'required',
        'date' => 'required|date'
    ]);

    $userId = auth()->id();

    $month = date('m', strtotime($request->date));
    $year = date('Y', strtotime($request->date));

    // Budget check
    $budget = \App\Models\Budget::where('user_id',$userId)
            ->where('month',$month)
            ->where('year',$year)
            ->value('amount');

    if(!$budget)
    {
        return back()->with('error','No budget set for this month.');
    }

    // Current expenses
    $totalExpenses = Expense::where('user_id',$userId)
                    ->whereMonth('date',$month)
                    ->whereYear('date',$year)
                    ->sum('amount');

    $remaining = $budget - $totalExpenses;

    // Remaining budget check
    if($request->amount > $remaining)
    {
        return back()->with('error','Expense exceeds remaining budget.');
    }

    // Save expense
    Expense::create([
        'user_id'=>$userId,
        'category_id'=>$request->category_id,
        'amount'=>$request->amount,
        'note'=>$request->note,
        'date'=>$request->date
    ]);

    return redirect()->route('expenses.index')
            ->with('success','Expense Added Successfully');
}


    // Edit Expense Page
    public function edit($id)
    {
        $expense = Expense::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        $categories = Category::all();

        return view('expenses.edit', compact('expense', 'categories'));
    }


    // Update Expense
    public function update(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'category_id' => 'required',
            'date' => 'required|date'
        ]);

        $expense = Expense::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        $expense->update([
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'note' => $request->note,
            'date' => $request->date
        ]);

        return redirect()->route('expenses.index')
                ->with('success', 'Expense Updated Successfully');
    }


    // Delete Expense
    public function destroy($id)
    {
        Expense::where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();

        return redirect()->back()
                ->with('success', 'Expense Deleted Successfully');
    }

}
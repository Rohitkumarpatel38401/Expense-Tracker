<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Budget;
use App\Models\Expense;

class BudgetController extends Controller
{

public function create()
{
return view('budgets.create');
}



public function index()
{
    $budgets = Budget::where('user_id',auth()->id())
            ->orderBy('year','desc')
            ->orderBy('month','desc')
            ->get();

    foreach($budgets as $b)
    {
        $expenses = Expense::where('user_id',auth()->id())
                    ->whereMonth('date',$b->month)
                    ->whereYear('date',$b->year)
                    ->sum('amount');

        $b->expenses = $expenses;
        $b->remaining = $b->amount - $expenses;
    }

    return view('budgets.index',compact('budgets'));
}

public function store(Request $request)
{

$request->validate([
'month'=>'required',
'year'=>'required',
'amount'=>'required|numeric'
]);

Budget::updateOrCreate(

[
'user_id'=>auth()->id(),
'month'=>$request->month,
'year'=>$request->year
],

[
'amount'=>$request->amount
]

);

return redirect()->route('dashboard');

}
}
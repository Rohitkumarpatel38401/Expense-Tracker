<x-app-layout>

<div class="py-6">

<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

<!-- Header + Month Filter -->

<div class="flex justify-between items-center mb-6">

<h2 class="text-xl font-semibold">
Dashboard
</h2>

<form method="GET" action="{{ route('dashboard') }}">

<select name="month" onchange="this.form.submit()" class="border rounded p-2">

@for($m = 1; $m <= 12; $m++)

<option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
{{ date('F', mktime(0,0,0,$m,1)) }}
</option>

@endfor

</select>

</form>

</div>


<!-- Budget Cards -->

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

<!-- Total Budget -->

<div class="bg-white shadow rounded-lg p-6">

<h3 class="text-gray-500 text-sm">
Total Budget ({{ date('F', mktime(0,0,0,$month,1)) }})
</h3>

@if($budget > 0)

<p class="text-2xl font-bold text-blue-600 mt-2">
₹ {{ $budget }}
</p>

@else

<p class="text-sm text-gray-500 mt-2">
No budget set for this month
</p>

<a href="{{ route('budgets.create',['month'=>$month]) }}"
class="inline-block mt-3 bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">

Set Budget

</a>

@endif

</div>


<!-- Total Expenses -->

<div class="bg-white shadow rounded-lg p-6">

<h3 class="text-gray-500 text-sm">
Total Expenses
</h3>

<p class="text-2xl font-bold text-red-600 mt-2">
₹ {{ $expenses }}
</p>

</div>


<!-- Remaining Budget -->

<div class="bg-white shadow rounded-lg p-6">

<h3 class="text-gray-500 text-sm">
Remaining Budget
</h3>

<p class="text-2xl font-bold {{ $remaining < 0 ? 'text-red-600' : 'text-green-600' }} mt-2">
₹ {{ $remaining }}
</p>

</div>

</div>


<!-- Progress + Chart -->

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">


<!-- Budget Progress -->

<div class="bg-white shadow rounded-lg p-6">

<h3 class="text-lg font-semibold mb-3">
Budget Usage
</h3>

@if($budget > 0)

@php
$percent = ($expenses / $budget) * 100;
$color = $percent > 100 ? 'bg-red-500' : 'bg-green-500';
@endphp

<div class="w-full bg-gray-200 rounded h-5">

<div class="{{ $color }} text-xs text-white text-center h-5 rounded"
style="width: {{ min($percent,100) }}%">

{{ round($percent) }}%

</div>

</div>

<p class="text-sm text-gray-600 mt-2">
Spent ₹{{ $expenses }} out of ₹{{ $budget }}
</p>

@else

<div class="text-gray-500 text-sm">
No budget available for this month.
</div>

@endif

</div>


<!-- Category Chart -->

<div class="bg-white shadow rounded-lg p-6">

<h3 class="text-lg font-semibold mb-4 text-center">
Expenses by Category
</h3>

@if($categoryExpenses->count() > 0)

<div class="grid grid-cols-2 gap-6 items-center">

<!-- Category List -->
@php
$colors = ['#3B82F6','#EF4444','#22C55E','#F59E0B','#8B5CF6'];
@endphp
<div>

<ul class="space-y-3">

@foreach($categoryExpenses as $index => $cat)

<li class="flex justify-between items-center border-b pb-2">

<div class="flex items-center gap-2">

<span class="w-3 h-3 rounded-full"
style="background-color: {{ $colors[$index % count($colors)] }}"></span>

<span>{{ $cat->name }}</span>

</div>

<span>₹ {{ $cat->total }}</span>

</li>

@endforeach

</ul>

</div>


<!-- Chart -->

<div class="flex justify-center">

<div style="width:200px;height:200px">
<canvas id="expenseChart"></canvas>
</div>

</div>

</div>

@else

<div class="text-center text-gray-500 py-8">

<p class="mb-3">
No expense data for this month
</p>

<a href="{{ route('expenses.create') }}"
class="bg-blue-600 text-white px-4 py-2 rounded">

Add Expense

</a>

</div>

@endif

</div>

</div>


<!-- Recent Expenses -->

<div class="bg-white shadow rounded-lg mt-6">

<div class="p-4 border-b flex justify-between items-center">

<h2 class="text-lg font-semibold">
Recent Expenses
</h2>

<a href="{{ route('expenses.create') }}"
class="bg-blue-600 text-white px-4 py-2 rounded">

Add Expense

</a>

</div>


<table class="w-full text-left">

<thead class="bg-gray-100">

<tr>

<th class="p-3">Date</th>
<th class="p-3">Category</th>
<th class="p-3">Amount</th>
<th class="p-3">Note</th>

</tr>

</thead>

<tbody>

@forelse($recentExpenses as $expense)

<tr class="border-b">

<td class="p-3">{{ $expense->date }}</td>

<td class="p-3">{{ $expense->category->name }}</td>

<td class="p-3">₹ {{ $expense->amount }}</td>

<td class="p-3">{{ $expense->note }}</td>

</tr>

@empty

<tr>

<td colspan="4" class="p-6 text-center text-gray-500">

No expenses yet for this month

<br><br>

<a href="{{ route('expenses.create') }}"
class="bg-blue-600 text-white px-4 py-2 rounded">

Add Your First Expense

</a>

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>


<!-- Chart JS -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@if($categoryExpenses->count() > 0)

<script>

const ctx = document.getElementById('expenseChart');

new Chart(ctx, {

type: 'doughnut',

data: {

labels: {!! json_encode($categoryExpenses->pluck('name')) !!},

datasets: [{

data: {!! json_encode($categoryExpenses->pluck('total')) !!},

backgroundColor: [
'#3B82F6',
'#EF4444',
'#22C55E',
'#F59E0B',
'#8B5CF6'
]

}]

},

options:{
responsive:true,
maintainAspectRatio:false,
plugins:{
legend:{display:false}
}
}

});

</script>

@endif

</x-app-layout>
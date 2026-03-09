<x-app-layout>

    <div class="py-6">

        <div class="max-w-6xl mx-auto">

            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-500 mb-4">

                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">
                    Dashboard
                </a>

                <span class="mx-2">/</span>

                <span class="text-gray-700 font-medium">
                    Budgets
                </span>

            </nav>


            <!-- Header -->
            <div class="flex justify-between mb-4">

                <h2 class="text-xl font-semibold">
                    Budgets
                </h2>

                <a href="{{ route('budgets.create') }}"
                   class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">

                    Set Budget

                </a>

            </div>


            <!-- Success Message -->
            @if(session('success'))

                <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">

                    {{ session('success') }}

                </div>

            @endif


            <!-- Budget Table -->
            <div class="bg-white shadow rounded">

                <table class="w-full text-left">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="p-3">Month</th>

                            <th class="p-3">Year</th>

                            <th class="p-3">Budget</th>

                            <th class="p-3">Expenses</th>

                            <th class="p-3">Remaining</th>

                            <th class="p-3">Action</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($budgets as $b)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-3">
                                    {{ date('F', mktime(0,0,0,$b->month,1)) }}
                                </td>

                                <td class="p-3">
                                    {{ $b->year }}
                                </td>

                                <td class="p-3 font-semibold">
                                    ₹ {{ $b->amount }}
                                </td>

                                <td class="p-3">
                                    ₹ {{ $b->expenses ?? 0 }}
                                </td>

                                <td class="p-3 font-semibold 
                                    {{ ($b->remaining ?? 0) < 0 ? 'text-red-600' : 'text-green-600' }}">

                                    ₹ {{ $b->remaining ?? ($b->amount) }}

                                </td>

                                <td class="p-3">

                                    <a href="{{ route('dashboard',['month'=>$b->month]) }}"
                                       class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">

                                        View Dashboard

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="p-4 text-center text-gray-500">

                                    No Budget Found

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>
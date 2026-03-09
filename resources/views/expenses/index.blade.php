<x-app-layout>

    <div class="py-6">

        <div class="max-w-6xl mx-auto">

            <!-- Header -->
            <div class="flex justify-between mb-4">

                <h2 class="text-xl font-semibold">
                    Expenses
                </h2>

                <a href="{{ route('expenses.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">

                    Add Expense

                </a>

            </div>


            <!-- Table -->
            <div class="bg-white shadow rounded">

                <table class="w-full text-left">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="p-3">Date</th>
                            <th class="p-3">Category</th>
                            <th class="p-3">Amount</th>
                            <th class="p-3">Note</th>
                            <th class="p-3">Action</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($expenses as $expense)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-3">
                                    {{ $expense->date }}
                                </td>

                                <td class="p-3">
                                    {{ $expense->category->name }}
                                </td>

                                <td class="p-3 font-semibold">
                                    ₹ {{ $expense->amount }}
                                </td>

                                <td class="p-3">
                                    {{ $expense->note }}
                                </td>


                                <!-- Actions -->
                                <td class="p-3 flex gap-2">

                                    <!-- Edit -->
                                    <a href="{{ route('expenses.edit', $expense->id) }}"
                                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">

                                        Edit

                                    </a>


                                    <!-- Delete -->
                                    <form method="POST"
                                          action="{{ route('expenses.destroy', $expense->id) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this expense?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">

                                            Delete

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="p-4 text-center text-gray-500">

                                    No Expenses Found

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>
<x-app-layout>

    <div class="py-6">

        <div class="max-w-xl mx-auto">

            <div class="bg-white shadow rounded-lg p-6">

                <h2 class="text-xl font-semibold mb-6">
                    Edit Expense
                </h2>


                <!-- Validation Errors -->

                @if ($errors->any())

                    <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">

                        <ul>

                            @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <form method="POST"
                      action="{{ route('expenses.update',$expense->id) }}">

                    @csrf
                    @method('PUT')


                    <!-- Category -->

                    <div class="mb-4">

                        <label class="block text-sm font-medium mb-1">
                            Category
                        </label>

                        <select name="category_id"
                                class="w-full border rounded p-2">

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}"
                                    {{ $expense->category_id == $category->id ? 'selected' : '' }}>

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- Amount -->

                    <div class="mb-4">

                        <label class="block text-sm font-medium mb-1">
                            Amount
                        </label>

                        <input type="number"
                               name="amount"
                               value="{{ $expense->amount }}"
                               class="w-full border rounded p-2">

                    </div>


                    <!-- Date -->

                    <div class="mb-4">

                        <label class="block text-sm font-medium mb-1">
                            Date
                        </label>

                        <input type="date"
                               name="date"
                               value="{{ $expense->date }}"
                               class="w-full border rounded p-2">

                    </div>


                    <!-- Note -->

                    <div class="mb-4">

                        <label class="block text-sm font-medium mb-1">
                            Note
                        </label>

                        <textarea name="note"
                                  class="w-full border rounded p-2"
                                  rows="3">{{ $expense->note }}</textarea>

                    </div>


                    <!-- Buttons -->

                    <div class="flex justify-end gap-3">

                        <a href="{{ route('expenses.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">

                            Cancel

                        </a>

                        <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">

                            Update Expense

                        </button>

                    </div>


                </form>

            </div>

        </div>

    </div>

</x-app-layout>
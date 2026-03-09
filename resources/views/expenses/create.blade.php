<x-app-layout>

    <div class="py-6">

        <!-- Breadcrumb -->
        <div class="px-6">

            <nav class="text-sm text-gray-500 mb-4">

                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">
                    Dashboard
                </a>

                <span class="mx-2">/</span>

                <a href="{{ route('expenses.index') }}" class="hover:text-blue-600">
                    Expenses
                </a>

                <span class="mx-2">/</span>

                <span class="text-gray-700 font-medium">
                    Add Expense
                </span>

            </nav>

        </div>


        <div class="max-w-xl mx-auto">

            <div class="bg-white p-6 shadow rounded-lg">

                <h2 class="text-xl font-semibold mb-6">
                    Add Expense
                </h2>


                <!-- Success Message -->

                @if(session('success'))

                    <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">

                        {{ session('success') }}

                    </div>

                @endif


                <!-- Budget Error -->

                @if(session('error'))

                    <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">

                        {{ session('error') }}

                    </div>

                @endif


                <!-- Validation Errors -->

                @if ($errors->any())

                    <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">

                        <ul class="list-disc pl-5">

                            @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <form method="POST" action="{{ route('expenses.store') }}">

                    @csrf


                    <!-- Amount -->

                    <div class="mb-4">

                        <label class="block text-sm font-medium mb-1">
                            Amount
                        </label>

                        <input
                            type="number"
                            name="amount"
                            value="{{ old('amount') }}"
                            required
                            class="w-full border rounded p-2 focus:ring focus:ring-blue-200"
                        >

                    </div>


                    <!-- Category -->

                    <div class="mb-4">

                        <label class="block text-sm font-medium mb-1">
                            Category
                        </label>

                        <select
                            name="category_id"
                            required
                            class="w-full border rounded p-2 focus:ring focus:ring-blue-200"
                        >

                            <option value="">
                                Select Category
                            </option>

                            @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                                >

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- Date -->

                    <div class="mb-4">

                        <label class="block text-sm font-medium mb-1">
                            Date
                        </label>

                        <input
                            type="date"
                            name="date"
                            value="{{ old('date', date('Y-m-d')) }}"
                            required
                            class="w-full border rounded p-2 focus:ring focus:ring-blue-200"
                        >

                    </div>


                    <!-- Note -->

                    <div class="mb-4">

                        <label class="block text-sm font-medium mb-1">
                            Note
                        </label>

                        <textarea
                            name="note"
                            rows="3"
                            class="w-full border rounded p-2 focus:ring focus:ring-blue-200"
                        >{{ old('note') }}</textarea>

                    </div>


                    <!-- Buttons -->

                    <div class="flex justify-end gap-3">

                        <a
                            href="{{ route('expenses.index') }}"
                            class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
                        >
                            Save Expense
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>
<x-app-layout>

    <div class="py-6">

        <div class="max-w-xl mx-auto">

            <!-- Breadcrumb -->

            <nav class="text-sm text-gray-500 mb-4">

                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">
                    Dashboard
                </a>

                <span class="mx-2">/</span>

                <a href="{{ route('budgets.index') }}" class="hover:text-blue-600">
                    Budgets
                </a>

                <span class="mx-2">/</span>

                <span class="text-gray-700 font-medium">
                    Set Budget
                </span>

            </nav>


            <div class="bg-white shadow-lg rounded-lg p-6">

                <h2 class="text-2xl font-bold mb-6 text-gray-700">
                    Set Monthly Budget
                </h2>


                <!-- Success Message -->

                @if(session('success'))

                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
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


                <form method="POST" action="{{ route('budgets.store') }}">

                    @csrf


                    <!-- Month -->

                    <div class="mb-4">

                        <label class="block text-sm font-medium text-gray-600 mb-1">
                            Month
                        </label>

                        <select name="month"
                                class="w-full border rounded p-2 focus:ring focus:ring-green-200">

                            @for($m=1;$m<=12;$m++)

                                <option value="{{ $m }}"
                                    {{ (old('month', request('month')) == $m) ? 'selected' : '' }}>

                                    {{ date('F', mktime(0,0,0,$m,1)) }}

                                </option>

                            @endfor

                        </select>

                    </div>


                    <!-- Year -->

                    <div class="mb-4">

                        <label class="block text-sm font-medium text-gray-600 mb-1">
                            Year
                        </label>

                        <input
                            type="number"
                            name="year"
                            value="{{ old('year', date('Y')) }}"
                            class="w-full border rounded p-2 focus:ring focus:ring-green-200"
                        >

                    </div>


                    <!-- Budget Amount -->

                    <div class="mb-6">

                        <label class="block text-sm font-medium text-gray-600 mb-1">
                            Budget Amount
                        </label>

                        <input
                            type="number"
                            name="amount"
                            value="{{ old('amount') }}"
                            placeholder="Enter budget amount"
                            class="w-full border rounded p-2 focus:ring focus:ring-green-200"
                        >

                    </div>


                    <!-- Buttons -->

                    <div class="flex justify-end gap-3">

                        <a href="{{ route('budgets.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">

                            Cancel

                        </a>

                        <button
                            type="submit"
                            class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">

                            Save Budget

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>
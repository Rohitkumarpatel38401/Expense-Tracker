<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Expense Tracker') }}</title>


    <!-- Fonts -->

    <link rel="preconnect" href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />


    <!-- Vite -->

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>



<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">


    <!-- Navbar -->

    <header class="w-full bg-white shadow">

        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <h1 class="text-xl font-bold">
                Expense Tracker
            </h1>


            @if (Route::has('login'))

                <nav class="flex items-center gap-4">

                    @auth

                        <a href="{{ url('/dashboard') }}"
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">

                            Dashboard

                        </a>

                    @else

                        <a href="{{ route('login') }}"
                           class="text-gray-700 hover:text-blue-600">

                            Login

                        </a>


                        @if (Route::has('register'))

                            <a href="{{ route('register') }}"
                               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">

                                Register

                            </a>

                        @endif

                    @endauth

                </nav>

            @endif

        </div>

    </header>



    <!-- Hero Section -->

    <section class="flex-grow flex items-center justify-center">

        <div class="max-w-3xl text-center px-6">

            <h2 class="text-4xl font-bold mb-4">

                Manage Your Expenses Easily

            </h2>


            <p class="text-gray-600 mb-8">

                Track your daily expenses, manage your monthly budget,
                and analyze spending patterns with simple charts.

            </p>



            <div class="flex justify-center gap-4">

                @auth

                    <a href="{{ url('/dashboard') }}"
                       class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">

                        Go to Dashboard

                    </a>

                @else

                    <a href="{{ route('login') }}"
                       class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">

                        Login

                    </a>


                    @if (Route::has('register'))

                        <a href="{{ route('register') }}"
                           class="border border-gray-400 px-6 py-3 rounded hover:bg-gray-100">

                            Create Account

                        </a>

                    @endif

                @endauth

            </div>

        </div>

    </section>



    <!-- Features Section -->

    <section class="bg-white py-12">

        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-center px-6">


            <!-- Feature 1 -->

            <div class="p-6 shadow rounded">

                <h3 class="text-lg font-semibold mb-2">

                    Budget Management

                </h3>

                <p class="text-gray-600 text-sm">

                    Set monthly budgets and track remaining balance easily.

                </p>

            </div>



            <!-- Feature 2 -->

            <div class="p-6 shadow rounded">

                <h3 class="text-lg font-semibold mb-2">

                    Expense Tracking

                </h3>

                <p class="text-gray-600 text-sm">

                    Add and manage daily expenses with categories.

                </p>

            </div>



            <!-- Feature 3 -->

            <div class="p-6 shadow rounded">

                <h3 class="text-lg font-semibold mb-2">

                    Visual Analytics

                </h3>

                <p class="text-gray-600 text-sm">

                    View category-wise expense charts and spending insights.

                </p>

            </div>


        </div>

    </section>



    <!-- Footer -->

    <footer class="text-center py-6 text-sm text-gray-500">

        © {{ date('Y') }} Expense Tracker. Built with Laravel.

    </footer>


</body>

</html>
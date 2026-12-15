
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | TESDA NIR</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @font-face {
            font-family: 'Frutiger';
            src: url('{{ asset("fonts/Frutiger.ttf") }}') format('truetype');
            font-weight: 400;
        }

        @font-face {
            font-family: 'Frutiger';
            src: url('{{ asset("fonts/Frutiger_bold.ttf") }}') format('truetype');
            font-weight: 700;
        }

        body {
            font-family: 'Frutiger', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-5">

    <div class="w-full max-w-md">

        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">

            <div class="bg-[#0B2A5B] px-8 py-8 text-center">

                <img
                    src="{{ asset('images/TESDA Logo official.png') }}"
                    alt="TESDA Logo"
                    class="w-20 h-20 object-contain mx-auto mb-4"
                >

                <h1 class="text-white text-2xl font-bold">
                    TESDA NIR
                </h1>

                <p class="text-blue-200 text-sm mt-1">
                    Task, Calendar and Attendance Management System
                </p>

            </div>

            <div class="p-8">

                <h2 class="text-2xl font-bold text-slate-800">
                    Welcome Back
                </h2>

                <p class="text-slate-500 text-sm mt-1 mb-7">
                    Sign in using your registered personnel account.
                </p>

                @if ($errors->any())
                    <div class="mb-5 rounded-lg bg-red-50 border border-red-200 p-3">
                        @foreach ($errors->all() as $error)
                            <p class="text-sm text-red-700">
                                {{ $error }}
                            </p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    <div class="mb-5">
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Enter your email address"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                    <div class="mb-5">
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#0041A5] focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                    <div class="flex items-center justify-between mb-7">
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="rounded border-slate-300 text-[#0041A5] focus:ring-[#0041A5]"
                            >
                            Remember me
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-[#0041A5] hover:bg-[#0B2A5B] text-white font-bold py-3 rounded-lg transition duration-200"
                    >
                        Sign In
                    </button>

                </form>

            </div>
        </div>

        <p class="text-center text-xs text-slate-500 mt-6">
            TESDA Negros Island Region · Internal Personnel System
        </p>

    </div>

</body>
</html>

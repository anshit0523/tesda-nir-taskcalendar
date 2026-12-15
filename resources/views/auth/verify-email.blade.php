
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email | TESDA NIR</title>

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

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-8">
            <img
                src="{{ asset('images/TESDA Logo official.png') }}"
                alt="TESDA Logo"
                class="h-20 mx-auto mb-4"
            >

            <h1 class="text-2xl font-bold text-[#0B2A5B]">
                Verify Your Email Address
            </h1>

            <p class="text-slate-500 mt-2">
                TESDA NIR Task, Calendar and Attendance Management System
            </p>
        </div>

        @if (session('warning'))
            <div class="mb-5 rounded-lg bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800">
                {{ session('warning') }}
            </div>
        @endif

        @if (session('success'))
            <div class="mb-5 rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="text-center mb-7">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-blue-50 text-[#0041A5]">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="32" height="32" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="m3 7 9 6 9-6"/>
                </svg>
            </div>

            <p class="text-slate-700 leading-relaxed">
                We have sent a verification link to your registered email address.
                Please open your inbox and click the link to verify your account.
            </p>

            <p class="text-sm text-slate-500 mt-3">
                If you cannot find the email, check your Spam folder.
            </p>
        </div>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button
                type="submit"
                class="w-full rounded-lg bg-[#0041A5] hover:bg-[#0B2A5B] text-white font-semibold py-3 transition"
            >
                Resend Verification Email
            </button>
        </form>

        <div class="mt-6 text-center">
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="text-sm text-slate-500 hover:text-[#0041A5] font-medium"
                >
                    Sign out
                </button>
            </form>
        </div>

        <div class="border-t border-slate-200 mt-7 pt-5 text-center">
            <p class="text-xs text-slate-400">
                TESDA Negros Island Region | Official Personnel System
            </p>
        </div>

    </div>

</body>
</html>

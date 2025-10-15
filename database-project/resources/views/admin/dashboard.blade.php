<x-app-layout>
    <div class="max-w-7xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-xl shadow-md">
        <h1 class="text-3xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">
            🛠 Admin Dashboard
        </h1>
        <p class="text-gray-700 dark:text-gray-300">
            Welcome, {{ Auth::user()->name }}! You are logged in as <strong>{{ Auth::user()->role }}</strong>.
        </p>
    </div>
</x-app-layout>

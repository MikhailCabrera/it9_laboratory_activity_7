@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-semibold">Dashboard</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Welcome, {{ auth()->user()->name }}!</span>
                    <a href="/profile" class="text-blue-500 hover:text-blue-700">Profile</a>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button 
                            type="submit" 
                            class="bg-red-500 text-white py-1 px-3 rounded-md hover:bg-red-600"
                        >
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-bold mb-4">User Information</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold mb-2">Personal Details</h3>
                            <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
                            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                            <p><strong>Registered:</strong> {{ auth()->user()->created_at->format('M d, Y') }}</p>
                        </div>
                        
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold mb-2">Account Status</h3>
                            <p class="text-green-600">✓ Active</p>
                            <p class="text-gray-600">You are successfully logged in and authenticated.</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-lg font-semibold mb-2">Quick Actions</h3>
                        <div class="flex space-x-4">
                            <a href="/profile" class="bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600">
                                Edit Profile
                            </a>
                            <button class="bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600">
                                Settings
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
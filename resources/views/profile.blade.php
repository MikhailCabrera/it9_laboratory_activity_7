@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-semibold">Profile</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/dashboard" class="text-blue-500 hover:text-blue-700">Dashboard</a>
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

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-bold mb-6">User Profile</h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-20 h-20 bg-blue-500 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold">{{ auth()->user()->name }}</h3>
                                <p class="text-gray-600">{{ auth()->user()->email }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="font-semibold mb-2">Account Information</h4>
                                <div class="space-y-2">
                                    <p><strong>User ID:</strong> #{{ auth()->user()->id }}</p>
                                    <p><strong>Email Verified:</strong> 
                                        <span class="text-green-600">Verified</span>
                                    </p>
                                    <p><strong>Member since:</strong> {{ auth()->user()->created_at->format('F d, Y') }}</p>
                                    <p><strong>Last updated:</strong> {{ auth()->user()->updated_at->format('F d, Y') }}</p>
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="font-semibold mb-2">Session Information</h4>
                                <div class="space-y-2">
                                    <p><strong>Current Session:</strong> Active</p>
                                    <p><strong>IP Address:</strong> {{ request()->ip() }}</p>
                                    <p><strong>Browser:</strong> {{ request()->header('User-Agent') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
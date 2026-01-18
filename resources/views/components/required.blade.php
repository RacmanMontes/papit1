{{-- resources/views/verification/required.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="text-center mb-8">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100 mb-4">
                <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Verification Required</h2>
            <p class="text-gray-600">You need to verify your account to access this feature.</p>
        </div>
        
        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-8">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">Why verification is required?</h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Ensures trust and safety in our community</li>
                            <li>Prevents fraudulent job postings and applications</li>
                            <li>Builds credibility for both employers and job seekers</li>
                            <li>Required by regulatory compliance</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="grid md:grid-cols-3 gap-6 mb-8">
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">1</div>
                <h3 class="font-medium text-gray-900 mb-2">Submit Documents</h3>
                <p class="text-sm text-gray-600">Upload your government-issued ID and a selfie</p>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">2</div>
                <h3 class="font-medium text-gray-900 mb-2">Review Process</h3>
                <p class="text-sm text-gray-600">Our team verifies your documents within 24-48 hours</p>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">3</div>
                <h3 class="font-medium text-gray-900 mb-2">Get Verified</h3>
                <p class="text-sm text-gray-600">Start posting jobs or applying immediately</p>
            </div>
        </div>
        
        <div class="text-center">
            <a href="{{ route('verification.request') }}" 
               class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Start Verification Process
            </a>
            <a href="{{ url()->previous() }}" 
               class="ml-3 inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Go Back
            </a>
        </div>
    </div>
</div>
@endsection
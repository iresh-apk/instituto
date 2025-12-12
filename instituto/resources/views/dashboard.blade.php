<x-layouts.layout>
    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ __('messages.dashboard') }}</h1>
        <p class="text-gray-600 mb-8">{{ __('messages.welcome_title') }}, {{ Auth::user()->name }}!</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <x-dashboard-card 
                :title="__('messages.student_management')" 
                :description="__('messages.student_management_desc')"
                :route="route('alumnos.index')"
                :buttonText="__('messages.view_students')">
                <x-slot name="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                    </svg>
                </x-slot>
            </x-dashboard-card>
        </div>
    </div>
</x-layouts.layout>

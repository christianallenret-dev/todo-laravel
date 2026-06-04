<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Edit To-Do Item</title>
        
        <!-- Google Fonts (Outfit) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Styles -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
            <script>
                tailwind.config = {
                    darkMode: 'media',
                    theme: {
                        extend: {
                            fontFamily: {
                                sans: ['Outfit', 'sans-serif'],
                            }
                        }
                    }
                }
            </script>
        @endif

        <style>
            body {
                font-family: 'Outfit', sans-serif;
            }
            .glass {
                background: rgba(255, 255, 255, 0.7);
                backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.4);
            }
            .dark .glass {
                background: rgba(18, 18, 18, 0.6);
                backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.05);
            }
        </style>
    </head>
    <body class="bg-radial from-slate-50 to-slate-100 dark:from-[#0b0f19] dark:to-[#02040a] text-slate-800 dark:text-slate-100 min-h-screen py-10 px-4 transition-colors duration-300">
        <div class="max-w-xl mx-auto">
            
            <!-- Back button & Breadcrumb -->
            <div class="mb-6">
                <a href="{{ route('todos.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors text-sm font-semibold cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Workspace
                </a>
            </div>

            <!-- Edit Form Card -->
            <div class="glass p-6 rounded-3xl shadow-xl space-y-6">
                <div class="border-b border-slate-100 dark:border-slate-800/80 pb-4">
                    <h1 class="text-xl font-bold">Edit Task</h1>
                    <p class="text-slate-400 text-xs mt-0.5">Modify task description, status, and deadlines</p>
                </div>

                <form action="{{ route('todos.update', $todo) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Title</label>
                        <input type="text" name="title" id="title" required value="{{ old('title', $todo->title) }}"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 focus:border-blue-500 focus:ring-3 focus:ring-blue-100 dark:focus:ring-blue-950/30 focus:outline-none transition-all text-sm">
                        @error('title')
                            <p class="text-xs text-rose-500 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="priority" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Priority</label>
                            <select name="priority" id="priority" class="w-full px-3 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 focus:border-blue-500 focus:outline-none transition-all text-sm">
                                <option value="normal" {{ old('priority', $todo->priority) == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="medium" {{ old('priority', $todo->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('priority', $todo->priority) == 'high' ? 'selected' : '' }}>High</option>
                            </select>
                        </div>

                        <div>
                            <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Status</label>
                            <select name="status" id="status" class="w-full px-3 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 focus:border-blue-500 focus:outline-none transition-all text-sm">
                                <option value="pending" {{ old('status', $todo->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ old('status', $todo->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="due_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Due Date</label>
                        <input type="date" name="due_date" id="due_date" 
                               value="{{ old('due_date', $todo->due_date ? date('Y-m-d', $todo->due_date) : '') }}"
                               class="w-full px-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 focus:border-blue-500 focus:outline-none transition-all text-sm">
                        @error('due_date')
                            <p class="text-xs text-rose-500 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3 pt-2">
                        <a href="{{ route('todos.index') }}" class="flex-1 py-3 border border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-900/50 text-slate-700 dark:text-slate-300 font-semibold rounded-xl transition-all text-sm text-center cursor-pointer">
                            Cancel
                        </a>
                        <button type="submit" class="flex-1 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-md shadow-blue-500/20 hover:shadow-lg transition-all text-sm flex items-center justify-center gap-2 cursor-pointer">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </body>
</html>

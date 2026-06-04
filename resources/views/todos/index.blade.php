<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Modern To-Do Dashboard</title>
        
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
        <div class="max-w-4xl mx-auto">
            
            <!-- Header -->
            <header class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-sky-400 dark:to-indigo-400 bg-clip-text text-transparent">
                        To-Do Workspace
                    </h1>
                    <p class="text-slate-500 dark:text-slate-400 mt-1">Manage your professional and personal daily tasks.</p>
                </div>
                <div class="glass px-4 py-2 rounded-2xl shadow-sm flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        {{ $todos->where('status', 'pending')->count() }} Pending Tasks
                    </span>
                </div>
            </header>

            <!-- Success Alert -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 rounded-2xl flex items-center gap-3 shadow-xs animate-fade-in">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Create Form (Left/Top) -->
                <div class="lg:col-span-5 glass p-6 rounded-3xl shadow-xl space-y-6">
                    <div class="border-b border-slate-100 dark:border-slate-800/80 pb-4">
                        <h2 class="text-lg font-bold">New Task</h2>
                        <p class="text-slate-400 text-xs mt-0.5">Add a new to-do to your workspace</p>
                    </div>

                    <form action="{{ route('todos.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="status" value="pending">
                        
                        <div>
                            <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Title</label>
                            <input type="text" name="title" id="title" required placeholder="What needs to be done?"
                                   value="{{ old('title') }}"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 focus:border-blue-500 focus:ring-3 focus:ring-blue-100 dark:focus:ring-blue-950/30 focus:outline-none transition-all placeholder:text-slate-400 text-sm">
                            @error('title')
                                <p class="text-xs text-rose-500 mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="priority" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Priority</label>
                                <select name="priority" id="priority" class="w-full px-3 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 focus:border-blue-500 focus:outline-none transition-all text-sm">
                                    <option value="normal" {{ old('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                </select>
                            </div>

                            <div>
                                <label for="due_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Due Date</label>
                                <input type="date" name="due_date" id="due_date" 
                                       value="{{ old('due_date') }}"
                                       class="w-full px-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 focus:border-blue-500 focus:outline-none transition-all text-sm">
                                @error('due_date')
                                    <p class="text-xs text-rose-500 mt-1.5 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-md shadow-blue-500/20 hover:shadow-lg transition-all text-sm flex items-center justify-center gap-2 cursor-pointer mt-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Add Task
                        </button>
                    </form>
                </div>

                <!-- Task List (Right/Bottom) -->
                <div class="lg:col-span-7 space-y-4">
                    @if($todos->isEmpty())
                        <div class="glass p-8 rounded-3xl text-center shadow-xs border border-dashed dark:border-slate-800/80">
                            <div class="w-12 h-12 rounded-full bg-blue-50 dark:bg-blue-950/20 text-blue-500 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold">No tasks found</h3>
                            <p class="text-slate-400 text-xs mt-1">Get started by creating your very first task!</p>
                        </div>
                    @else
                        @foreach($todos as $todo)
                            <div class="glass p-5 rounded-3xl shadow-sm hover:shadow-md transition-all flex items-center justify-between gap-4 group {{ $todo->status == 'completed' ? 'opacity-70' : '' }}">
                                <div class="flex items-center gap-4 flex-1">
                                    
                                    <!-- Quick toggle complete -->
                                    <form action="{{ route('todos.update', $todo) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="title" value="{{ $todo->title }}">
                                        <input type="hidden" name="priority" value="{{ $todo->priority }}">
                                        <input type="hidden" name="due_date" value="{{ $todo->due_date ? date('Y-m-d', $todo->due_date) : '' }}">
                                        
                                        @if($todo->status == 'completed')
                                            <input type="hidden" name="status" value="pending">
                                            <button type="submit" class="w-6 h-6 rounded-full border border-emerald-500 bg-emerald-500 text-white flex items-center justify-center hover:bg-emerald-600 transition-all cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </button>
                                        @else
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="w-6 h-6 rounded-full border border-slate-300 dark:border-slate-700 hover:border-blue-500 hover:bg-blue-500/10 transition-all cursor-pointer"></button>
                                        @endif
                                    </form>

                                    <!-- Title and Due Date -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-sm text-gray-800 font-semibold truncate {{ $todo->status == 'completed' ? 'line-through text-slate-400 dark:text-slate-500' : '' }}">
                                            {{ $todo->title }}
                                        </h3>
                                        <div class="flex items-center gap-3 mt-1.5 flex-wrap">
                                            <!-- Priority badge -->
                                            @if($todo->priority == 'high')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-rose-50 border border-rose-200 text-rose-600 dark:bg-rose-950/20 dark:border-rose-800 dark:text-rose-400">
                                                    High
                                                </span>
                                            @elseif($todo->priority == 'medium')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-amber-50 border border-amber-200 text-amber-600 dark:bg-amber-950/20 dark:border-amber-800 dark:text-amber-400">
                                                    Medium
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-slate-50 border border-slate-200 text-slate-600 dark:bg-slate-900/50 dark:border-slate-800 dark:text-slate-400">
                                                    Normal
                                                </span>
                                            @endif

                                            <!-- Due date -->
                                            @if($todo->due_date)
                                                <span class="inline-flex items-center gap-1 text-xs text-slate-400 dark:text-slate-500">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path>
                                                    </svg>
                                                    {{ date('M d, Y', $todo->due_date) }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-200">
                                    <!-- Edit Link -->
                                    <a href="{{ route('todos.edit', $todo) }}" class="w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-800/80 hover:bg-slate-100 dark:hover:bg-slate-900 flex items-center justify-center transition-all text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer" title="Edit Task">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this task?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-800/80 hover:bg-rose-50 dark:hover:bg-rose-950/20 flex items-center justify-center transition-all text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 cursor-pointer" title="Delete Task">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

            </div>
        </div>
    </body>
</html>

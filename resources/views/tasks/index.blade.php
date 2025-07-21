@extends('layouts.app')

@section('content')
<form action="{{ route('tasks.create') }}" method="GET">
    <button type="submit" class="inline-block bg-red-500 hover:bg-red-600 text-pink-500 font-semibold py-2 px-4 rounded mb-6 shadow-md transition duration-300 ease-in-out drop-shadow-md">
        ➕ Create New Task
    </button>
</form>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-indigo-700 mb-6">📋 Your Pending Tasks</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pending Tasks --}}
    <div class="overflow-x-auto bg-white rounded-lg shadow-lg mb-10">
        <table class="min-w-full table-auto border-collapse">
            <thead class="bg-gradient-to-r from-blue-500 to-purple-500 text-white">
                <tr>
                    <th class="px-6 py-3 border-b border-gray-200 text-left text-sm uppercase tracking-wider text-red-600">Title</th>
                    <th class="px-6 py-3 border-b border-gray-200 text-left text-sm uppercase tracking-wider text-blue-600">Description</th>
                    <th class="px-6 py-3 border-b border-gray-200 text-left text-sm uppercase tracking-wider text-green-600">Due Date</th>
                    <th class="px-6 py-3 border-b border-gray-200 text-left text-sm uppercase tracking-wider text-purple-600">Status</th>
                    <th class="px-6 py-3 border-b border-gray-200 text-left text-sm uppercase tracking-wider text-yellow-600">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($pendingTasks as $task)
                    <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                        <td class="px-6 py-4 whitespace-nowrap">{{ $task->title }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ $task->description }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $task->due_date ?? '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="text-sm rounded px-2 py-1 border bg-white">
                                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>✅ Completed</option>
                                </select>
                                <!-- Hidden fields -->
                                <input type="hidden" name="title" value="{{ $task->title }}">
                                <input type="hidden" name="description" value="{{ $task->description }}">
                                <input type="hidden" name="due_date" value="{{ $task->due_date }}">
                                <input type="hidden" name="is_done" value="{{ $task->is_done }}">
                            </form>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap space-x-2">
                            <a href="{{ route('tasks.edit', $task) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">✏ Edit</a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold" onclick="return confirm('Are you sure?')">🗑 Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-400">No pending tasks.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Completed Tasks --}}
    <h1 class="text-2xl font-bold text-green-700 mb-4 mt-10">✅ Completed Tasks</h1>
    <div class="overflow-x-auto bg-white rounded-lg shadow-lg mb-10">
        <table class="min-w-full table-auto border-collapse">
            <thead class="bg-gradient-to-r from-green-400 to-green-600 text-white">
                <tr>
                    <th class="px-6 py-3 border-b border-gray-200 text-left text-sm uppercase tracking-wider">Title</th>
                    <th class="px-6 py-3 border-b border-gray-200 text-left text-sm uppercase tracking-wider">Description</th>
                    <th class="px-6 py-3 border-b border-gray-200 text-left text-sm uppercase tracking-wider">Due Date</th>
                    <th class="px-6 py-3 border-b border-gray-200 text-left text-sm uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($completedTasks as $task)
                    <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                        <td class="px-6 py-4 whitespace-nowrap">{{ $task->title }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $task->description }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $task->due_date ?? '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap space-x-2">
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold" onclick="return confirm('Delete this completed task?')">🗑 Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-400">No completed tasks.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

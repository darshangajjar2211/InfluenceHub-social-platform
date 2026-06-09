@extends('admin.layouts.app')
@section('title', 'InfluenceHub - Testimonial Management')
@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="flex justify-between items-center bg-white p-5 rounded-xl border border-slate-200 custom-shadow">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Testimonials</h2>
            <p class="text-sm text-slate-500 mt-1">Manage user testimonials shown on the homepage.</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}" class="bg-primary hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-lg shadow-sm transition flex items-center gap-2">
            <i data-feather="plus" class="w-4 h-4"></i> Add Testimonial
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-600 p-4 rounded-lg mb-4 text-sm font-medium border border-emerald-100">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-medium tracking-wide">
                    <tr>
                        <th class="px-6 py-4 font-medium">Avatar</th>
                        <th class="px-6 py-4 font-medium">Name</th>
                        <th class="px-6 py-4 font-medium">Role</th>
                        <th class="px-6 py-4 font-medium">Content</th>
                        <th class="px-6 py-4 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($testimonials as $testimonial)
                    <tr class="hover:bg-slate-50/70 transition-colors group">
                        <td class="px-6 py-4">
                            @if($testimonial->avatar)
                                <img src="{{ asset('storage/' . $testimonial->avatar) }}" class="w-10 h-10 rounded-full object-cover">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($testimonial->name) }}&background=e0e7ff&color=4f46e5" class="w-10 h-10 rounded-full object-cover">
                            @endif
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-900">{{ $testimonial->name }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $testimonial->role }}</td>
                        <td class="px-6 py-4 text-slate-500 truncate max-w-xs">{{ Str::limit($testimonial->content, 50) }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}" class="text-indigo-600 hover:text-indigo-800 p-2"><i data-feather="edit-2" class="w-4 h-4"></i></a>
                                <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 p-2" onclick="return confirm('Are you sure?')"><i data-feather="trash-2" class="w-4 h-4"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

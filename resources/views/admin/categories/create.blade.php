@extends('admin.layouts.app')
@section('title', 'InfluenceHub - Add Category')
@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="bg-white p-6 rounded-xl border border-slate-200 custom-shadow">
        <h2 class="text-xl font-bold text-slate-900 tracking-tight mb-6">Add New Category</h2>

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Icon Class (FontAwesome)</label>
                    <input type="text" name="icon" placeholder="fa-solid fa-shirt" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                    <p class="text-xs text-slate-500 mt-1">e.g., fa-solid fa-shirt, fa-solid fa-laptop</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Background Color Class</label>
                        <input type="text" name="bg_color" placeholder="bg-indigo-50" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Text Color Class</label>
                        <input type="text" name="text_color" placeholder="text-indigo-500" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                    </div>
                </div>
                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 border border-slate-200 text-slate-600 font-medium rounded-lg hover:bg-slate-50 transition">Cancel</a>
                    <button type="submit" class="btn-primary px-5 py-2.5 rounded-lg font-medium text-white bg-primary hover:bg-indigo-700 shadow-sm">Save Category</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

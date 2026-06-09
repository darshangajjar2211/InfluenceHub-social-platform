@extends('admin.layouts.app')
@section('title', 'InfluenceHub - Edit Testimonial')
@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="bg-white p-6 rounded-xl border border-slate-200 custom-shadow">
        <h2 class="text-xl font-bold text-slate-900 tracking-tight mb-6">Edit Testimonial</h2>

        <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
                        <input type="text" name="name" value="{{ $testimonial->name }}" required class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Role / Subtitle</label>
                        <input type="text" name="role" value="{{ $testimonial->role }}" required class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Content (Quote)</label>
                    <textarea name="content" rows="4" required class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none">{{ $testimonial->content }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Avatar Image (Optional)</label>
                        @if($testimonial->avatar)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $testimonial->avatar) }}" class="w-12 h-12 rounded-full object-cover">
                            </div>
                        @endif
                        <input type="file" name="avatar" accept="image/*" class="w-full px-4 py-2 border border-slate-200 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Quote Color Class</label>
                        <input type="text" name="quote_color" value="{{ $testimonial->quote_color }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                    </div>
                </div>
                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('admin.testimonials.index') }}" class="px-5 py-2.5 border border-slate-200 text-slate-600 font-medium rounded-lg hover:bg-slate-50 transition">Cancel</a>
                    <button type="submit" class="btn-primary px-5 py-2.5 rounded-lg font-medium text-white bg-primary hover:bg-indigo-700 shadow-sm">Update Testimonial</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

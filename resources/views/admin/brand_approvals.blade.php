@extends('admin.layouts.app')
@section('title', 'InfluenceHub - Brand Approvals')
@section('content')
<div class="max-w-7xl mx-auto space-y-6">

<div class="flex justify-between items-center bg-white p-5 rounded-xl border border-slate-200 custom-shadow">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 tracking-tight">Pending Brand Approvals</h2>
                        <p class="text-sm text-slate-500 mt-1">Review new brands requesting to join the marketplace.</p>
                    </div>
                    <div class="text-sm border border-slate-200 bg-slate-50 rounded-lg px-4 py-2 font-medium text-slate-600 flex items-center gap-2 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-orange-400"></span> {{ $pendingBrands->total() }} Pending Reviews
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    @forelse($pendingBrands as $brand)
                    <div class="bg-white card-radius border border-slate-200 custom-shadow hover-lift p-6 flex flex-col relative overflow-hidden group">
                        <!-- Top Badges -->
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider border border-indigo-100">{{ $brand->industry ?? 'General' }}</span>
                            <span class="text-slate-400 text-xs flex items-center gap-1"><i data-feather="clock" class="w-3 h-3"></i> {{ $brand->created_at->diffForHumans() }}</span>
                        </div>
                        
                        <div class="flex flex-col items-center text-center">
                            <div class="relative mb-4">
                                <img src="{{ $brand->logo ? asset('storage/' . $brand->logo) : 'https://ui-avatars.com/api/?name='.urlencode($brand->company_name) }}" class="w-20 h-20 rounded-full object-cover border-2 border-white custom-shadow">
                                <div class="absolute -bottom-1 -right-1 bg-white p-1 rounded-full custom-shadow">
                                    <i data-feather="briefcase" class="w-4 h-4 text-indigo-500"></i>
                                </div>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 tracking-tight">{{ $brand->company_name }}</h3>
                            <p class="text-sm text-slate-500">{{ $brand->user->email }}</p>
                        </div>
                        
                        <div class="bg-slate-50 rounded-xl p-4 mt-6 mb-6 flex justify-between items-center border border-slate-100">
                            <div class="text-center w-full">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Website</p>
                                @if($brand->website)
                                    <a href="{{ $brand->website }}" target="_blank" class="text-indigo-600 hover:underline text-sm font-medium">{{ parse_url($brand->website, PHP_URL_HOST) ?? $brand->website }}</a>
                                @else
                                    <span class="text-slate-400 italic text-sm">Not Provided</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex gap-3 mt-auto">
                            <form action="{{ route('admin.brand-approvals.reject', $brand->id) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" onclick="return confirm('Are you sure you want to reject this brand?')" class="w-full bg-white border border-slate-200 hover:border-rose-200 hover:bg-rose-50 text-rose-500 py-2.5 rounded-xl font-medium transition shadow-sm flex items-center justify-center gap-2 text-sm">
                                    <i data-feather="x" class="w-4 h-4"></i> Reject
                                </button>
                            </form>
                            <form action="{{ route('admin.brand-approvals.approve', $brand->id) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 border border-emerald-600 text-white py-2.5 rounded-xl font-medium transition shadow-sm shadow-emerald-500/20 flex items-center justify-center gap-2 text-sm">
                                    <i data-feather="check" class="w-4 h-4"></i> Approve
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-12 text-center text-slate-500">
                        <i data-feather="check-circle" class="w-12 h-12 mx-auto text-emerald-400 mb-4 opacity-50"></i>
                        <p class="text-lg font-medium">All caught up!</p>
                        <p class="text-sm mt-1">There are no pending brand approvals at the moment.</p>
                    </div>
                    @endforelse

                </div>
                
                @if($pendingBrands->hasPages())
                <div class="mt-6">
                    {{ $pendingBrands->links() }}
                </div>
                @endif

            </div>

</div>
@endsection

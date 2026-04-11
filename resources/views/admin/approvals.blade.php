@extends('admin.layouts.app')
@section('title', 'InfluenceHub - Approvals')
@section('content')
<div class="max-w-7xl mx-auto space-y-6">

<div class="flex justify-between items-center bg-white p-5 rounded-xl border border-slate-200 custom-shadow">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 tracking-tight">Pending Approvals</h2>
                        <p class="text-sm text-slate-500 mt-1">Review new influencers requesting to join the marketplace.</p>
                    </div>
                    <div class="text-sm border border-slate-200 bg-slate-50 rounded-lg px-4 py-2 font-medium text-slate-600 flex items-center gap-2 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-orange-400"></span> 12 Pending Reviews
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    <!-- Card 1 -->
                    <div class="bg-white card-radius border border-slate-200 custom-shadow hover-lift p-6 flex flex-col relative overflow-hidden group">
                        <!-- Top Badges -->
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider border border-indigo-100">Fashion</span>
                            <span class="text-slate-400 text-xs flex items-center gap-1"><i data-feather="clock" class="w-3 h-3"></i> 2h ago</span>
                        </div>
                        
                        <div class="flex flex-col items-center text-center">
                            <div class="relative mb-4">
                                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=120&h=120" class="w-20 h-20 rounded-full object-cover border-2 border-white custom-shadow">
                                <div class="absolute -bottom-1 -right-1 bg-white p-1 rounded-full custom-shadow">
                                    <i data-feather="instagram" class="w-4 h-4 text-pink-500"></i>
                                </div>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 tracking-tight">Sophia Martinez</h3>
                            <p class="text-sm text-slate-500">@sophiastyles</p>
                        </div>
                        
                        <div class="bg-slate-50 rounded-xl p-4 mt-6 mb-6 flex justify-between items-center border border-slate-100">
                            <div class="text-center">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Followers</p>
                                <p class="text-lg font-bold text-slate-800">340K</p>
                            </div>
                            <div class="w-px h-8 bg-slate-200"></div>
                            <div class="text-center">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Platform</p>
                                <div class="flex items-center justify-center gap-2 mt-1">
                                    <i data-feather="instagram" class="w-4 h-4 text-slate-700"></i>
                                    <span class="text-xs font-medium text-slate-800">IG</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex gap-3 mt-auto">
                            <button class="flex-1 bg-white border border-slate-200 hover:border-rose-200 hover:bg-rose-50 text-rose-500 py-2.5 rounded-xl font-medium transition shadow-sm flex items-center justify-center gap-2 text-sm">
                                <i data-feather="x" class="w-4 h-4"></i> Reject
                            </button>
                            <button class="flex-1 bg-emerald-500 hover:bg-emerald-600 border border-emerald-600 text-white py-2.5 rounded-xl font-medium transition shadow-sm shadow-emerald-500/20 flex items-center justify-center gap-2 text-sm">
                                <i data-feather="check" class="w-4 h-4"></i> Approve
                            </button>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white card-radius border border-slate-200 custom-shadow hover-lift p-6 flex flex-col relative overflow-hidden group">
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-blue-50 text-blue-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider border border-blue-100">Tech</span>
                            <span class="text-slate-400 text-xs flex items-center gap-1"><i data-feather="clock" class="w-3 h-3"></i> 5h ago</span>
                        </div>
                        
                        <div class="flex flex-col items-center text-center">
                            <div class="relative mb-4">
                                <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&q=80&w=120&h=120" class="w-20 h-20 rounded-full object-cover border-2 border-white custom-shadow">
                                <div class="absolute -bottom-1 -right-1 bg-white p-1 rounded-full custom-shadow">
                                    <i data-feather="youtube" class="w-4 h-4 text-red-500"></i>
                                </div>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 tracking-tight">David Ross</h3>
                            <p class="text-sm text-slate-500">@davidtech</p>
                        </div>
                        
                        <div class="bg-slate-50 rounded-xl p-4 mt-6 mb-6 flex justify-between items-center border border-slate-100">
                            <div class="text-center">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Subscribers</p>
                                <p class="text-lg font-bold text-slate-800">1.2M</p>
                            </div>
                            <div class="w-px h-8 bg-slate-200"></div>
                            <div class="text-center">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Platform</p>
                                <div class="flex items-center justify-center gap-2 mt-1">
                                    <i data-feather="youtube" class="w-4 h-4 text-slate-700"></i>
                                    <span class="text-xs font-medium text-slate-800">YT</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex gap-3 mt-auto">
                            <button class="flex-1 bg-white border border-slate-200 hover:border-rose-200 hover:bg-rose-50 text-rose-500 py-2.5 rounded-xl font-medium transition shadow-sm flex items-center justify-center gap-2 text-sm">
                                <i data-feather="x" class="w-4 h-4"></i> Reject
                            </button>
                            <button class="flex-1 bg-emerald-500 hover:bg-emerald-600 border border-emerald-600 text-white py-2.5 rounded-xl font-medium transition shadow-sm shadow-emerald-500/20 flex items-center justify-center gap-2 text-sm">
                                <i data-feather="check" class="w-4 h-4"></i> Approve
                            </button>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white card-radius border border-slate-200 custom-shadow hover-lift p-6 flex flex-col relative overflow-hidden group">
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider border border-emerald-100">Fitness</span>
                            <span class="text-slate-400 text-xs flex items-center gap-1"><i data-feather="clock" class="w-3 h-3"></i> 8h ago</span>
                        </div>
                        
                        <div class="flex flex-col items-center text-center">
                            <div class="relative mb-4">
                                <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&q=80&w=120&h=120" class="w-20 h-20 rounded-full object-cover border-2 border-white custom-shadow">
                                <div class="absolute -bottom-1 -right-1 bg-white p-1 rounded-full custom-shadow">
                                    <i data-feather="instagram" class="w-4 h-4 text-pink-500"></i>
                                </div>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 tracking-tight">Jessica Wong</h3>
                            <p class="text-sm text-slate-500">@fitwithjess</p>
                        </div>
                        
                        <div class="bg-slate-50 rounded-xl p-4 mt-6 mb-6 flex justify-between items-center border border-slate-100">
                            <div class="text-center">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Followers</p>
                                <p class="text-lg font-bold text-slate-800">890K</p>
                            </div>
                            <div class="w-px h-8 bg-slate-200"></div>
                            <div class="text-center">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Platform</p>
                                <div class="flex items-center justify-center gap-2 mt-1">
                                    <i data-feather="instagram" class="w-4 h-4 text-slate-700"></i>
                                    <span class="text-xs font-medium text-slate-800">IG</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex gap-3 mt-auto">
                            <button class="flex-1 bg-white border border-slate-200 hover:border-rose-200 hover:bg-rose-50 text-rose-500 py-2.5 rounded-xl font-medium transition shadow-sm flex items-center justify-center gap-2 text-sm">
                                <i data-feather="x" class="w-4 h-4"></i> Reject
                            </button>
                            <button class="flex-1 bg-emerald-500 hover:bg-emerald-600 border border-emerald-600 text-white py-2.5 rounded-xl font-medium transition shadow-sm shadow-emerald-500/20 flex items-center justify-center gap-2 text-sm">
                                <i data-feather="check" class="w-4 h-4"></i> Approve
                            </button>
                        </div>
                    </div>

                </div>

            </div>

</div>
    </main>
@endsection


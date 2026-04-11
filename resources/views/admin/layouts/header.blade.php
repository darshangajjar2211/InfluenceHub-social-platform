<!-- Header -->
<header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8 sticky top-0 z-10 glass-header">
    <div class="flex items-center bg-slate-100 rounded-lg px-3 py-2 w-96 border border-transparent focus-within:bg-white focus-within:border-primary/30 focus-within:ring-4 focus-within:ring-primary/10 transition">
        <i data-feather="search" class="w-4 h-4 text-slate-400"></i>
        <input type="text" placeholder="Search influencers, brands, campaigns..." class="bg-transparent border-none focus:outline-none focus:ring-0 text-sm w-full ml-2 text-slate-700 placeholder-slate-400">
    </div>
    


       <script src="https://code.jquery.com/jquery-3.5.1.js"></script>

<!--
2 Include these two files 
-->
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">

<!--
3 Call this single function 
-->
<script>
	$(document).ready(function() 
	{
		$('#table').DataTable();
	} );
</script>
     








    <div class="flex items-center gap-5">
        <button class="relative text-slate-400 hover:text-primary transition">
            <i data-feather="bell" class="w-5 h-5"></i>
            <span class="absolute top-0 right-0 w-2 h-2 bg-pink-500 rounded-full border-2 border-white"></span>
        </button>
        <div class="h-8 w-px bg-slate-200"></div>
        <div class="flex items-center gap-3 cursor-pointer group">
            <div class="w-9 h-9 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold font-poppins text-sm border border-primary/20 group-hover:bg-primary group-hover:text-white transition shadow-sm">
                AD
            </div>
            <div class="hidden md:block">
                <p class="text-sm font-semibold text-slate-700 group-hover:text-primary transition leading-none">Admin</p>
                <p class="text-xs text-slate-500 mt-1">Super User</p>
            </div>
            <i data-feather="chevron-down" class="w-4 h-4 text-slate-400 group-hover:text-primary transition hidden md:block"></i>
        </div>
    </div>
</header>

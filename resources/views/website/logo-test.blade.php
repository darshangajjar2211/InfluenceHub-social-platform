<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logo Options Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Poppins', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="p-10">

    <div class="max-w-6xl mx-auto space-y-12">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-slate-800">InfluenceHub Logo Options</h1>
            <p class="text-slate-500 mt-2">Here are the different logo options you requested, displayed in a simulated navbar layout.</p>
        </div>

        <!-- Option 1 -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <h2 class="text-sm uppercase font-bold text-slate-400 mb-6 tracking-wider">Option 1: The Startup Hub (Light Theme)</h2>
            <div class="bg-white border border-slate-100 h-24 flex items-center px-8 rounded-xl w-full">
                <!-- Simulation of Nav Brand -->
                <img src="{{ asset('images/premium-1-light.png') }}" class="h-16 w-auto object-contain" alt="Option 1">
            </div>
        </div>

        <!-- Option 2 -->
        <div class="bg-slate-900 rounded-2xl shadow-lg border border-slate-800 p-8">
            <h2 class="text-sm uppercase font-bold text-slate-500 mb-6 tracking-wider">Option 2: The Digital Wave (Dark Theme)</h2>
            <div class="bg-slate-900 border border-slate-800 h-24 flex items-center px-8 rounded-xl w-full">
                <!-- Simulation of Nav Brand -->
                <img src="{{ asset('images/premium-2-dark.png') }}" class="h-16 w-auto object-contain" alt="Option 2">
            </div>
        </div>

        <!-- Option 3 (Icon with HTML Text) -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <h2 class="text-sm uppercase font-bold text-slate-400 mb-6 tracking-wider">Option 3: The Minimalist Monogram (Icon + HTML Text) - CURRENT LIVE</h2>
            <div class="bg-white border border-slate-100 h-24 flex items-center px-8 rounded-xl w-full overflow-hidden">
                <!-- Simulation of Nav Brand -->
                <div class="flex items-center gap-2.5 md:gap-3 group">
                    <img src="{{ asset('images/premium-3-icon.png') }}" alt="Icon" class="w-12 h-12 rounded-xl shadow-[0_0_15px_rgba(79,70,229,0.3)] transform transition-transform duration-300 group-hover:scale-110 object-cover">
                    <span class="font-poppins font-extrabold text-3xl tracking-tight text-slate-800">Influence<span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-500">Hub</span></span>
                </div>
            </div>
        </div>

        <!-- Option 4 -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <h2 class="text-sm uppercase font-bold text-slate-400 mb-6 tracking-wider">Option 4: The Flat Geometric (Solid Blue)</h2>
            <div class="bg-white border border-slate-100 h-24 flex items-center px-8 rounded-xl w-full">
                <!-- Simulation of Nav Brand -->
                <img src="{{ asset('images/premium-4-flat.png') }}" class="h-16 w-auto object-contain" alt="Option 4">
            </div>
        </div>

    </div>

</body>
</html>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-cyan-400 leading-tight bg-slate-900 p-3 rounded border-b-2 border-cyan-500 shadow-lg">
            {{ __('SNACK MANAGEMENT SYSTEMS') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-black min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-cyan-900/50 border border-cyan-400 text-cyan-100 rounded shadow-[0_0_15px_rgba(0,243,255,0.2)] flex items-center">
                    <span class="mr-2">✔</span> {{ session('success') }}
                </div>
            @endif

            <div class="bg-slate-900 overflow-hidden shadow-2xl sm:rounded-lg border border-slate-700 mb-8">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4 uppercase tracking-widest text-cyan-300 border-b border-slate-800 pb-2 flex items-center">
                        <span class="mr-2">▶</span> Register New Entry
                    </h3>
                    
                    <form action="{{ route('snacks.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-xs uppercase font-bold text-slate-400 mb-1">Snack Name</label>
                                <input type="text" name="name" required 
                                       class="w-full bg-slate-800 border-slate-600 text-white focus:border-cyan-400 focus:ring-cyan-400 rounded p-2 placeholder-slate-500"
                                       placeholder="Enter name...">
                            </div>
                            <div>
                                <label class="block text-xs uppercase font-bold text-slate-400 mb-1">Price (PHP)</label>
                                <input type="number" name="price" step="0.01" required 
                                       class="w-full bg-slate-800 border-slate-600 text-white focus:border-cyan-400 focus:ring-cyan-400 rounded p-2 placeholder-slate-500"
                                       placeholder="0.00">
                            </div>
                            <div>
                                <label class="block text-xs uppercase font-bold text-slate-400 mb-1">Snack Image</label>
                                <input type="file" name="image" 
                                       class="w-full text-xs text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-slate-700 file:text-white hover:file:bg-cyan-700 transition-all cursor-pointer">
                            </div>
                        </div>
                        <div class="flex justify-end pt-2">
                            <button type="submit" class="px-8 py-2 bg-cyan-600 hover:bg-cyan-500 text-black font-black rounded shadow-[0_0_20px_rgba(0,243,255,0.3)] transition-all uppercase italic tracking-tighter">
                                [ EXECUTE_SAVE ]
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-slate-900 overflow-hidden shadow-2xl sm:rounded-lg border border-slate-700">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4 uppercase text-cyan-400 tracking-tighter flex items-center">
                        <span class="mr-2">▼</span> Inventory Database
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-700 text-cyan-500 text-sm">
                                    <th class="p-4 uppercase font-black">Preview</th>
                                    <th class="p-4 uppercase font-black">Name</th>
                                    <th class="p-4 uppercase font-black">Price</th>
                                    <th class="p-4 uppercase font-black text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                @foreach($snacks as $snack)
                                <tr class="hover:bg-slate-800/50 transition-colors">
                                    <td class="p-4">
                                        @if($snack->image)
                                            <img src="{{ asset('images/' . $snack->image) }}" class="w-16 h-16 object-cover border border-cyan-500 shadow-sm">
                                        @else
                                            <div class="w-20 h-20 bg-slate-800 flex items-center justify-center text-[10px] text-slate-500 border border-dashed border-slate-600 rounded uppercase">No Image</div>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        <div class="font-bold text-white text-lg tracking-tight">{{ $snack->name }}</div>
                                        <div class="text-[10px] text-slate-500 font-mono">ID: {{ $snack->id }}</div>
                                    </td>
                                    <td class="p-4">
                                        <span class="bg-slate-800 text-yellow-400 px-3 py-1 rounded border border-yellow-900/50 font-mono font-bold">
                                            ₱{{ number_format($snack->price, 2) }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <form action="{{ route('snacks.destroy', $snack->id) }}" method="POST" onsubmit="return confirm('CRITICAL: Permanent deletion?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-white hover:bg-red-600 px-4 py-1 rounded transition-all text-xs font-bold uppercase border border-red-900 shadow-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($snacks->isEmpty())
                        <div class="py-20 text-center">
                            <p class="text-slate-600 italic font-mono animate-pulse uppercase tracking-widest text-sm">
                                [ SYSTEM_IDLE: NO_RECORDS_FOUND ]
                            </p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
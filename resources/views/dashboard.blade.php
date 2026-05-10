<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dashboard — Inventory</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .bg-overlay::before {
      content: "";
      position: absolute; inset: 0;
      background: linear-gradient(180deg, rgba(36,36,36,0.55), rgba(37,36,36,0.75));
      z-index: 0;
    }
  </style>
</head>

<body class="min-h-screen">
  <main class="relative min-h-screen bg-fixed bg-cover bg-center bg-no-repeat bg-overlay"
        style="background-image:url('{{ asset('images/BatStateU-1.png') }}');">

    <!-- HEADER -->
    <header class="relative z-10 px-6 md:px-10 py-5 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <img src="{{ asset('images/bsu-logo.png') }}"
             class="w-14 h-14 rounded-full bg-white/90 p-1" />
        <div>
          <div class="text-white font-extrabold leading-tight">Inventory System</div>
          <div class="text-white/70 text-sm">Research Management Services</div>
        </div>
      </div>
      <a href="{{ url('/') }}"
         class="px-6 py-2 rounded-full bg-orange-600 text-white font-bold hover:bg-orange-500 transition inline-flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4 mr-2">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7" />
        </svg>
        LOGOUT
      </a>
    </header>

    <!-- TOP TAB BAR -->
    <div class="relative z-10 px-6 md:px-10">
      <div class="inline-flex gap-2 bg-white/10 border border-white/15 rounded-2xl p-2 backdrop-blur-md">
        <a href="{{ url('/dashboard') }}"
           class="px-6 py-2 rounded-xl font-bold transition
           {{ request()->is('dashboard') ? 'bg-orange-600 text-white' : 'text-white/90 hover:bg-white/10' }}">
          Dashboard
        </a>
        <a href="{{ url('/items') }}"
           class="px-6 py-2 rounded-xl font-bold transition
           {{ request()->is('items') ? 'bg-orange-600 text-white' : 'text-white/90 hover:bg-white/10' }}">
          Item Management
        </a>
      </div>
    </div>

    <!-- OFFICE + CATEGORY FILTER -->
    <div class="relative z-10 px-6 md:px-10 mt-4">
      @php
        $currentOffice   = $office ?? request('office', 'All');
        $currentCategory = request('category', '');
      @endphp
      <form method="GET" action="{{ url('/dashboard') }}"
            class="inline-flex flex-wrap items-center gap-3 bg-white/10 border border-white/15 rounded-2xl p-3 backdrop-blur-md">
        <label class="text-sm font-semibold text-white/90">Office</label>
        <select name="office" onchange="this.form.submit()" class="px-3 py-2 rounded-lg bg-white text-slate-700 text-sm">
          <option value="All"  {{ $currentOffice==='All'  ? 'selected':'' }}>All Offices</option>
          <option value="RMS"  {{ $currentOffice==='RMS'  ? 'selected':'' }}>RMS</option>
          <option value="RPM"  {{ $currentOffice==='RPM'  ? 'selected':'' }}>RPM</option>
          <option value="KTTM" {{ $currentOffice==='KTTM' ? 'selected':'' }}>KTTM</option>
          <option value="RIA"  {{ $currentOffice==='RIA'  ? 'selected':'' }}>RIA</option>
        </select>

        <label class="text-sm font-semibold text-white/90 ml-2">Category</label>
        <select name="category" onchange="this.form.submit()" class="px-3 py-2 rounded-lg bg-white text-slate-700 text-sm">
          <option value=""                                        {{ $currentCategory===''                                        ? 'selected':'' }}>All Categories</option>
          <option value="SE- Office Equipment"                   {{ $currentCategory==='SE- Office Equipment'                   ? 'selected':'' }}>SE- Office Equipment</option>
          <option value="PPE- Furniture And Fixtures"            {{ $currentCategory==='PPE- Furniture And Fixtures'            ? 'selected':'' }}>PPE- Furniture And Fixtures</option>
          <option value="SP - Furniture And Fixtures"            {{ $currentCategory==='SP - Furniture And Fixtures'            ? 'selected':'' }}>SP - Furniture And Fixtures</option>
          <option value="PPE-ICT Equipment"                      {{ $currentCategory==='PPE-ICT Equipment'                      ? 'selected':'' }}>PPE-ICT Equipment</option>
          <option value="SP-ICT Equipment"                       {{ $currentCategory==='SP-ICT Equipment'                       ? 'selected':'' }}>SP-ICT Equipment</option>
          <option value="SP- Other Equipment"                    {{ $currentCategory==='SP- Other Equipment'                    ? 'selected':'' }}>SP- Other Equipment</option>
          <option value="PPE Office Equipment"                   {{ $currentCategory==='PPE Office Equipment'                   ? 'selected':'' }}>PPE Office Equipment</option>
          <option value="Sp- Technical And Scientific Equipment" {{ $currentCategory==='Sp- Technical And Scientific Equipment' ? 'selected':'' }}>Sp- Technical And Scientific Equipment</option>
          <option value="SE- Book"                               {{ $currentCategory==='SE- Book'                               ? 'selected':'' }}>SE- Book</option>
        </select>
      </form>
    </div>

    <!-- CONTENT -->
    <section class="relative z-10 px-6 md:px-10 pb-10 mt-4 space-y-4">

      <!-- KPI ROW — separate boxes, single row -->
      <div class="flex gap-3 w-full">

        <div class="flex-1 rounded-xl bg-white/70 shadow px-3 py-2 flex items-center gap-2 min-w-0">
          <span class="w-2.5 h-2.5 rounded-full bg-slate-400 shrink-0"></span>
          <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wide whitespace-nowrap">Total</span>
          <span class="text-base font-extrabold text-slate-800 ml-auto">{{ number_format($total) }}</span>
        </div>

        <div class="flex-1 rounded-xl bg-white/70 shadow px-3 py-2 flex items-center gap-2 min-w-0">
          <span class="w-2.5 h-2.5 rounded-full bg-green-500 shrink-0"></span>
          <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wide whitespace-nowrap">Good</span>
          <span class="text-base font-extrabold text-green-700 ml-auto">{{ number_format($good) }}</span>
        </div>

        <div class="flex-1 rounded-xl bg-white/70 shadow px-3 py-2 flex items-center gap-2 min-w-0">
          <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
          <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wide whitespace-nowrap">Serviceable</span>
          <span class="text-base font-extrabold text-emerald-700 ml-auto">{{ number_format($serviceable ?? 0) }}</span>
        </div>

        <div class="flex-1 rounded-xl bg-white/70 shadow px-3 py-2 flex items-center gap-2 min-w-0">
          <span class="w-2.5 h-2.5 rounded-full bg-yellow-400 shrink-0"></span>
          <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wide whitespace-nowrap">Defective</span>
          <span class="text-base font-extrabold text-yellow-700 ml-auto">{{ number_format($defective ?? 0) }}</span>
        </div>

        <div class="flex-1 rounded-xl bg-white/70 shadow px-3 py-2 flex items-center gap-2 min-w-0">
          <span class="w-2.5 h-2.5 rounded-full bg-red-500 shrink-0"></span>
          <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wide whitespace-nowrap">Unserviceable</span>
          <span class="text-base font-extrabold text-red-700 ml-auto">{{ number_format($unserviceable ?? 0) }}</span>
        </div>

        <div class="flex-1 rounded-xl bg-white/70 shadow px-3 py-2 flex items-center gap-2 min-w-0">
          <span class="w-2.5 h-2.5 rounded-full bg-blue-500 shrink-0"></span>
          <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wide whitespace-nowrap">Borrowed</span>
          <span class="text-base font-extrabold text-blue-700 ml-auto">{{ number_format($borrowed ?? 0) }}</span>
        </div>

      </div>

      <!-- TABLE CARD -->
      <div class="bg-white/70 rounded-2xl shadow-xl overflow-hidden">
        <div class="flex items-center justify-between bg-orange-600 text-white px-4 py-3">
          <div class="font-extrabold">Recent Updates</div>
          <div class="text-orange-100 text-xs">{{ $recent->count() }} item(s)</div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="text-left text-slate-600 border-b border-slate-200 bg-white/40">
                <th class="py-2 px-4">Article / Item</th>
                <th class="py-2 px-4">Qty</th>
                <th class="py-2 px-4">Location</th>
                <th class="py-2 px-4">Condition</th>
                <th class="py-2 px-4">Updated</th>
              </tr>
            </thead>
            <tbody class="text-slate-800 divide-y divide-slate-200">
              @forelse($recent as $item)
                <tr class="hover:bg-white/50 transition">

                  <td class="py-2 px-4 font-semibold">{{ $item->article ?? '—' }}</td>

                  <td class="py-2 px-4">{{ $item->units->count() }}</td>

                  <td class="py-2 px-4">
                    @php
                      $locations = $item->units->pluck('location')->filter()->unique()->values()->toArray();
                    @endphp
                    {{ implode(', ', $locations) ?: ($item->location ?? '—') }}
                  </td>

                  <td class="py-2 px-4">
                    @php
                      $condColors = [
                        'Good'          => 'bg-green-100 text-green-700',
                        'Serviceable'   => 'bg-emerald-100 text-emerald-700',
                        'Defective'     => 'bg-yellow-100 text-yellow-700',
                        'Unserviceable' => 'bg-red-100 text-red-700',
                        'Borrowed'      => 'bg-blue-100 text-blue-700',
                      ];
                      $conds = $item->units->groupBy('condition');
                    @endphp
                    <div class="flex flex-wrap gap-1">
                      @foreach($conds as $condKey => $group)
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $condColors[$condKey] ?? 'bg-slate-100 text-slate-700' }}">
                          {{ $condKey }}: {{ $group->count() }}
                        </span>
                      @endforeach
                    </div>
                  </td>

                  <td class="py-2 px-4 text-slate-500 text-xs whitespace-nowrap">
                    @php
                      // Prefer item updated_at, fall back to created_at, then unit max updated_at
                      $ts = $item->updated_at
                           ?? $item->created_at
                           ?? ($item->units->max('updated_at')
                              ? \Carbon\Carbon::parse($item->units->max('updated_at'))
                              : null);
                    @endphp
                    @if($ts)
                      <span title="{{ \Carbon\Carbon::parse($ts)->format('Y-m-d H:i') }}">
                        {{ \Carbon\Carbon::parse($ts)->diffForHumans() }}
                      </span>
                    @else
                      <span class="text-slate-300">—</span>
                    @endif
                  </td>

                </tr>
              @empty
                <tr>
                  <td colspan="5" class="py-8 text-center text-slate-500">
                    <div class="text-3xl mb-2">📦</div>
                    No recent updates
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

    </section>
  </main>
</body>
</html>
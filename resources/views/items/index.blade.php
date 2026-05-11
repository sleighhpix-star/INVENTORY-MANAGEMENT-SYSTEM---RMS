<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Item Management</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    .bg-overlay::before {
      content: "";
      position: absolute; inset: 0;
      background: linear-gradient(180deg, rgba(36,36,36,0.55), rgba(37,36,36,0.75));
      z-index: 0;
    }
    .modal { transition: opacity 0.25s ease; }
    .modal.hidden { opacity: 0; pointer-events: none; }
    .modal:not(.hidden) { opacity: 1; }
    .modalBox { transition: transform 0.25s ease, opacity 0.25s ease; }
    .modal.hidden .modalBox { transform: scale(0.92) translateY(20px); opacity: 0; }
    .modal:not(.hidden) .modalBox { transform: scale(1) translateY(0); opacity: 1; }
    .modal-scroll::-webkit-scrollbar { width: 5px; }
    .modal-scroll::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 9999px; }
    .modal-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }

    /* Photo modal image styles */
    #photoModalImg {
      display: block;
      max-width: 100%;
      max-height: 85vh;
      border-radius: 0.75rem;
      box-shadow: 0 25px 50px -12px rgba(0,0,0,0.8);
      object-fit: contain;
    }
    #photoModalSpinner {
      width: 48px; height: 48px;
      border: 4px solid rgba(255,255,255,0.2);
      border-top-color: #fff;
      border-radius: 50%;
      animation: spin 0.7s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
  </style>
</head>

<body class="min-h-screen">
<main class="relative min-h-screen bg-fixed bg-cover bg-center bg-no-repeat bg-overlay"
  style="background-image:url('{{ asset('images/BatStateU-1.png') }}');">

  <!-- TOP BAR -->
  <header class="relative z-10 px-6 md:px-10 py-5 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <img src="{{ asset('images/bsu-logo.png') }}"
           class="w-14 h-14 rounded-full bg-white/90 p-1" alt="BSU Logo" />
      <div>
        <div class="text-white font-extrabold leading-tight">Inventory System</div>
        <div class="text-white/70 text-sm">Research Management Services</div>
      </div>
    </div>
    <a href="{{ url('/') }}"
       class="inline-flex items-center px-6 py-2 rounded-full bg-orange-600 text-white font-bold hover:bg-orange-500 transition">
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
                {{ request()->is('items') || request()->is('items/archived') ? 'bg-orange-600 text-white' : 'text-white/90 hover:bg-white/10' }}">
        Item Management
      </a>
    </div>
  </div>

  <!-- CONTENT -->
  <section class="relative z-10 px-6 md:px-10 pb-10 mt-6 space-y-5">

    @php
      $categoryExtraColumns = [
        'SE- Office Equipment' => [],
        'PPE- Furniture And Fixtures' => [
          ['label' => 'Serial No. / Model No.', 'field' => 'serial_model', 'combined' => ['serial_number', 'model_number']],
        ],
        'SP - Furniture And Fixtures' => [],
        'PPE-ICT Equipment' => [
          ['label' => 'Serial No. / Model No. / Bar Code No.', 'field' => 'serial_model', 'combined' => ['serial_number', 'model_number', 'bar_code_number']],
        ],
        'SP-ICT Equipment' => [],
        'SP- Other Equipment' => [
          ['label' => 'Serial No. / Model No.', 'field' => 'serial_model', 'combined' => ['serial_number', 'model_number']],
        ],
        'PPE Office Equipment' => [
          ['label' => 'Serial No. / Model No.', 'field' => 'serial_model', 'combined' => ['serial_number', 'model_number']],
        ],
        'Sp- Technical And Scientific Equipment' => [
          ['label' => 'Serial No. / Model No.', 'field' => 'serial_model', 'combined' => ['serial_number', 'model_number']],
        ],
        'SE- Book' => [
          ['label' => 'Author',        'field' => 'author'],
          ['label' => 'Bar Code No.',  'field' => 'bar_code_number'],
        ],
      ];

      $allCategories       = array_keys($categoryExtraColumns);
      $selectedCategory    = request('category', '');
      $hasCategorySelected = $selectedCategory !== '';
      $extraColumns        = $hasCategorySelected ? ($categoryExtraColumns[$selectedCategory] ?? []) : [];
      $totalColCount       = 16 + count($extraColumns);
    @endphp

    <!-- CATEGORY SELECTOR -->
    <div class="bg-white/70 rounded-2xl shadow p-4">
      <p class="text-sm font-bold text-slate-600 mb-3">📂 Select a Category to view its inventory</p>
      <div class="flex flex-wrap gap-2">
        @foreach($allCategories as $catOption)
          @php
            $isActive  = $selectedCategory === $catOption;
            $routeName = request()->routeIs('items.archived') ? 'items.archived' : 'items.index';
            $params    = array_filter([
              'category' => $catOption,
              'office'   => request('office', ''),
              'q'        => request('q', ''),
            ]);
            $hasExtras = count($categoryExtraColumns[$catOption] ?? []) > 0;
          @endphp
          <a href="{{ route($routeName, $params) }}"
             class="px-3 py-1.5 rounded-xl text-xs font-bold border transition
                    {{ $isActive
                        ? 'bg-orange-600 text-white border-orange-600 shadow'
                        : 'bg-white text-slate-700 border-slate-200 hover:border-orange-400 hover:text-orange-600' }}">
            {{ $catOption }}
            @if($hasExtras)<span class="ml-0.5 opacity-60 text-[10px]">★</span>@endif
          </a>
        @endforeach
      </div>

      @if($hasCategorySelected)
      <form id="filterForm" method="GET"
            action="{{ request()->routeIs('items.archived') ? route('items.archived') : route('items.index') }}"
            class="mt-4 pt-4 border-t border-slate-200 flex flex-col md:flex-row gap-2 items-end">
        <input type="hidden" name="category" value="{{ $selectedCategory }}" />

        <div>
          <label class="text-xs font-semibold text-slate-600">Office</label>
          <select id="filterOffice" name="office" class="mt-1 border rounded-lg px-3 py-2 bg-white text-sm">
            @php $off = request('office','All'); @endphp
            <option value="All"  {{ $off==='All'  ? 'selected':'' }}>All Offices</option>
            <option value="RMS"  {{ $off==='RMS'  ? 'selected':'' }}>RMS</option>
            <option value="RPM"  {{ $off==='RPM'  ? 'selected':'' }}>RPM</option>
            <option value="KTTM" {{ $off==='KTTM' ? 'selected':'' }}>KTTM</option>
            <option value="RIA"  {{ $off==='RIA'  ? 'selected':'' }}>RIA</option>
          </select>
        </div>

        <div>
          <label class="text-xs font-semibold text-slate-600">Search</label>
          <input id="filterSearch" name="q" value="{{ request('q','') }}"
                 class="mt-1 border rounded-lg px-3 py-2 bg-white text-sm"
                 placeholder="Item, property no, location..."
                 autocomplete="off" />
        </div>

        <a href="{{ route(request()->routeIs('items.archived') ? 'items.archived' : 'items.index', ['category' => $selectedCategory]) }}"
           class="px-4 py-2 rounded-lg bg-white border text-slate-700 font-bold hover:bg-slate-50 transition text-sm">
          Reset
        </a>
      </form>
      @endif
    </div>

    <!-- TABLE -->
    <div class="bg-white/70 rounded-2xl shadow overflow-hidden">

      <div class="px-4 py-3 border-b flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="inline-flex gap-2 bg-white/10 border border-slate-200/60 rounded-2xl p-2">
          <a href="{{ route('items.index', array_filter(['category'=>$selectedCategory,'office'=>request('office',''),'q'=>request('q','')])) }}"
             class="px-5 py-2 rounded-xl font-bold transition
             {{ request()->routeIs('items.index') ? 'bg-orange-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
            Inventory Items
          </a>
          <a href="{{ route('items.archived', array_filter(['category'=>$selectedCategory,'office'=>request('office',''),'q'=>request('q','')])) }}"
             class="px-5 py-2 rounded-xl font-bold transition
             {{ request()->routeIs('items.archived') ? 'bg-orange-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
            Archived Items
          </a>
        </div>

        <div class="flex items-center gap-3">
          @if($hasCategorySelected)
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-bold border border-orange-200">
              📂 {{ $selectedCategory }}
            </span>
            @if(!request()->routeIs('items.archived'))
            <button type="button" onclick="openAddModal()"
                    class="px-4 py-1.5 rounded-lg bg-orange-600 text-white font-bold hover:bg-orange-500 transition text-sm inline-flex items-center">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4 mr-1">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
              Add Item
            </button>
            @endif
            <span class="text-sm text-slate-600">{{ $items->count() }} item(s)</span>
          @endif
        </div>
      </div>

      @if(!$hasCategorySelected)
        <div class="py-20 text-center text-slate-500">
          <div class="text-5xl mb-4">📂</div>
          <div class="font-bold text-lg text-slate-700">Select a Category above to get started</div>
          <div class="text-sm mt-1 text-slate-500">Each category has its own set of columns.</div>
          <div class="text-xs mt-3 text-slate-400">★ = category has special extra columns</div>
        </div>

      @else
        <div class="overflow-x-auto">
          <table class="w-full text-sm table-auto whitespace-normal">
            <thead class="bg-orange-600 text-white">
              <tr>
                <th class="p-3 text-left">Article / Item</th>
                <th class="p-3 text-left">Description</th>
                @foreach($extraColumns as $col)
                  <th class="p-3 text-left">{{ $col['label'] }}</th>
                @endforeach
                <th class="p-3 text-left">Old #</th>
                <th class="p-3 text-left">New #</th>
                <th class="p-3 text-left">Unit</th>
                <th class="p-3 text-left">Value</th>
                <th class="p-3 text-left">Card</th>
                <th class="p-3 text-left">Phys</th>
                <th class="p-3 text-left">Office</th>
                <th class="p-3 text-left">Location</th>
                <th class="p-3 text-left">Condition</th>
                <th class="p-3 text-left">Remarks</th>
                <th class="p-3 text-left">Borrow / Return</th>
                <th class="p-3 text-left">Photo</th>
                <th class="p-3 text-left">Actions</th>
              </tr>
            </thead>

            <tbody class="divide-y text-slate-900">
              @forelse($items as $item)
              <tr class="hover:bg-white/50 transition">
                <td class="p-3 font-semibold break-words">{{ $item->article }}</td>
                <td class="p-3 break-words">{{ $item->description }}</td>

                @foreach($extraColumns as $col)
                  <td class="p-3 break-words">
                    @if(isset($col['combined']))
                      @php $parts = array_filter(array_map(fn($f) => $item->$f ?? null, $col['combined'])); @endphp
                      {{ count($parts) ? implode(' / ', $parts) : 'N/A' }}
                    @else
                      {{ $item->{$col['field']} ?? 'N/A' }}
                    @endif
                  </td>
                @endforeach

                <td class="p-3">{{ $item->old_number ?? 'N/A' }}</td>
                <td class="p-3">{{ $item->new_number ?? 'N/A' }}</td>
                <td class="p-3">{{ $item->unit ?? 'N/A' }}</td>
                <td class="p-3">
                  @if($item->value === null || $item->value === '')
                    N/A
                  @else
                    ₱{{ number_format((float)$item->value, 2) }}
                  @endif
                </td>
                <td class="p-3">{{ $item->card !== null && $item->card !== '' ? $item->card : 'N/A' }}</td>
                <td class="p-3">{{ $item->physical !== null && $item->physical !== '' ? $item->physical : 'N/A' }}</td>
                <td class="p-3">{{ $item->office ?? 'N/A' }}</td>
                <td class="p-3 break-words">
                  @if($item->units->isEmpty())
                    {{ $item->location ?? 'N/A' }}
                  @else
                    @php
                      $locGroups = $item->units
                        ->groupBy(fn($u) => $u->location ?: 'Unknown')
                        ->map(fn($g) => $g->count());
                    @endphp
                    <div class="flex flex-col gap-1">
                      @foreach($locGroups as $loc => $cnt)
                        <span class="text-xs">
                          <span class="font-semibold">{{ $loc }}</span>
                          @if($cnt > 1)<span class="text-slate-900"> – {{ $cnt }}</span>@endif
                        </span>
                      @endforeach
                    </div>
                  @endif
                </td>

                <td class="p-3">
                  @php
                    $condColors = [
                      'Good'          => 'bg-green-100 text-green-700',
                      'Serviceable'   => 'bg-emerald-100 text-emerald-700',
                      'Defective'     => 'bg-yellow-100 text-yellow-700',
                      'Unserviceable' => 'bg-red-100 text-red-700',
                      'Borrowed'      => 'bg-blue-100 text-blue-700',
                    ];
                    $unitGroups = $item->units->groupBy('condition');
                  @endphp
                  @if($item->units->isEmpty())
                    <span class="px-2 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-400">No units</span>
                  @else
                    <div class="flex flex-col gap-1">
                      @foreach($unitGroups as $condKey => $group)
                        <span class="px-2 py-1 rounded-full text-xs font-bold {{ $condColors[$condKey] ?? 'bg-slate-100 text-slate-700' }}">
                          {{ $condKey }}: {{ $group->count() }}
                        </span>
                      @endforeach
                    </div>
                  @endif
                </td>

                <td class="p-3 break-words">{{ $item->remarks ?? 'N/A' }}</td>

                <td class="p-3 text-sm text-slate-700">
                  <div><span class="font-semibold">Borrowed:</span>
                    {{ $item->borrowed_at ? $item->borrowed_at->format('Y-m-d') : 'N/A' }}
                  </div>
                  <div class="mt-1"><span class="font-semibold">Returned:</span>
                    {{ $item->returned_at ? $item->returned_at->format('Y-m-d') : 'N/A' }}
                  </div>
                </td>

                <!-- PHOTO CELL -->
                <td class="p-3 align-top">
                  @if($item->photo)
                    <img src="{{ asset('storage/' . $item->photo) }}"
                         class="w-full h-16 object-cover rounded-lg border border-slate-200 cursor-pointer hover:opacity-80 transition"
                         alt="Photo"
                         loading="lazy"
                         onerror="this.onclick=null;this.style.cursor='default';this.outerHTML='<div class=&quot;w-full h-16 rounded-lg bg-slate-200/70 flex items-center justify-center text-xs text-slate-600&quot;>No photo</div>'"
                         onclick="openPhotoModal('{{ asset('storage/' . $item->photo) }}')"/>
                  @else
                    <div class="w-full h-16 rounded-lg bg-slate-200/70 flex items-center justify-center text-xs text-slate-600">
                      No photo
                    </div>
                  @endif
                </td>

                <td class="p-3 align-top">
                  <div class="flex flex-col gap-2">
                    <button type="button"
                            class="w-full text-center px-3 py-1.5 rounded-lg bg-blue-100 text-blue-800 font-bold hover:bg-blue-200 transition"
                            onclick='openEditModal(@json($item->load("units")))'>
                      Edit
                    </button>
                    <button type="button"
                            class="w-full text-center px-3 py-1.5 rounded-lg bg-slate-100 text-slate-800 font-bold hover:bg-slate-200 transition"
                            onclick='openHistoryModal(@json($item->borrowHistories ?? []), @json($item->article))'>
                      History
                    </button>

                    @if(request()->routeIs('items.archived'))
                      <form action="{{ route('items.restore', $item->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full px-3 py-1.5 rounded-lg bg-emerald-100 text-emerald-800 font-bold hover:bg-emerald-200 transition"
                                onclick="return confirm('Restore this item?')">
                          Restore
                        </button>
                      </form>
                    @else
                      <form action="{{ route('items.archive', $item->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full px-3 py-1.5 rounded-lg bg-red-100 text-red-800 font-bold hover:bg-red-200 transition"
                                onclick="return confirm('Archive this item?')">
                          Archive
                        </button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
              @empty
                <tr>
                  <td colspan="{{ $totalColCount }}" class="p-8 text-center text-slate-500">
                    <div class="text-4xl mb-2">📦</div>
                    <div class="font-semibold">No items found for this category.</div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      @endif

    </div>
  </section>
</main>


<!-- ===================== ADD MODAL ===================== -->
<div id="addModal" class="modal hidden fixed inset-0 z-50 flex items-center justify-center p-4"
     style="background:rgba(0,0,0,0.6); backdrop-filter:blur(4px);">
  <div class="modalBox bg-white rounded-2xl shadow-2xl w-full max-w-2xl flex flex-col" style="max-height:90vh;">
    <div class="flex items-center justify-between px-6 py-4 border-b bg-orange-600 rounded-t-2xl">
      <div>
        <h2 class="text-white font-extrabold text-lg">Add New Item</h2>
        <p class="text-orange-100 text-xs mt-0.5">Fill in the details then Save</p>
      </div>
      <button type="button" onclick="closeAddModal()" class="text-white/80 hover:text-white text-3xl font-bold leading-none">&times;</button>
    </div>
    <div class="modal-scroll overflow-y-auto flex-1 px-6 py-5">
      <form id="addItemForm" action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('items.partials.form-fields', ['mode' => 'add', 'preselectedCategory' => $selectedCategory])
      </form>
    </div>
    <div class="px-6 py-4 border-t bg-slate-50 rounded-b-2xl flex justify-end gap-3">
      <button type="button" onclick="closeAddModal()" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-100">Cancel</button>
      <button type="button" onclick="document.getElementById('addItemForm').submit()"
              class="px-6 py-2 rounded-lg bg-orange-600 text-white font-bold hover:bg-orange-500">
        💾 Save Item
      </button>
    </div>
  </div>
</div>

<!-- ===================== EDIT MODAL ===================== -->
<div id="editModal" class="modal hidden fixed inset-0 z-50 flex items-center justify-center p-4"
     style="background:rgba(0,0,0,0.6); backdrop-filter:blur(4px);">
  <div class="modalBox bg-white rounded-2xl shadow-2xl w-full max-w-2xl flex flex-col" style="max-height:90vh;">
    <div class="flex items-center justify-between px-6 py-4 border-b bg-orange-600 rounded-t-2xl">
      <div>
        <h2 class="text-white font-extrabold text-lg">Edit Item</h2>
        <p class="text-orange-100 text-xs mt-0.5">Update fields then Save</p>
      </div>
      <button type="button" onclick="closeEditModal()" class="text-white/80 hover:text-white text-3xl font-bold leading-none">&times;</button>
    </div>
    <div class="modal-scroll overflow-y-auto flex-1 px-6 py-5">
      <form id="editItemForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('items.partials.form-fields', ['mode' => 'edit', 'preselectedCategory' => $selectedCategory])
      </form>
    </div>
    <div class="px-6 py-4 border-t bg-slate-50 rounded-b-2xl flex justify-end gap-3">
      <button type="button" onclick="closeEditModal()" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-100">Cancel</button>
      <button type="button" onclick="document.getElementById('editItemForm').submit()"
              class="px-6 py-2 rounded-lg bg-orange-600 text-white font-bold hover:bg-orange-500">
        💾 Save Changes
      </button>
    </div>
  </div>
</div>

<!-- ===================== HISTORY MODAL ===================== -->
<div id="historyModal" class="modal hidden fixed inset-0 z-50 flex items-center justify-center p-4"
     style="background:rgba(0,0,0,0.6); backdrop-filter:blur(4px);">
  <div class="modalBox bg-white rounded-2xl shadow-2xl w-full max-w-2xl flex flex-col" style="max-height:90vh;">
    <div class="flex items-center justify-between px-6 py-4 border-b bg-orange-600 rounded-t-2xl">
      <div>
        <h2 id="historyTitle" class="text-white font-extrabold text-lg">Borrow History</h2>
        <p class="text-orange-100 text-xs mt-0.5">Recent borrow/return records</p>
      </div>
      <button type="button" onclick="closeHistoryModal()" class="text-white/80 hover:text-white text-3xl font-bold leading-none">&times;</button>
    </div>
    <div class="modal-scroll overflow-y-auto flex-1 px-6 py-5">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-slate-600 border-b border-slate-200">
            <th class="py-2 pr-3">Borrowed At</th>
            <th class="py-2 pr-3">Returned At</th>
            <th class="py-2 pr-3">Notes</th>
          </tr>
        </thead>
        <tbody id="historyBody" class="text-slate-800"></tbody>
      </table>
    </div>
    <div class="px-6 py-4 border-t bg-slate-50 rounded-b-2xl flex justify-end">
      <button type="button" onclick="closeHistoryModal()" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-100">Close</button>
    </div>
  </div>
</div>

<!-- ===================== PHOTO MODAL (FIXED) ===================== -->
<div id="photoModal" class="modal hidden fixed inset-0 z-50 flex items-center justify-center p-4"
     style="background:rgba(0,0,0,0.85); backdrop-filter:blur(6px);">
  <div class="relative flex items-center justify-center" style="max-width:90vw; max-height:90vh;">

    <!-- Close button -->
    <button onclick="closePhotoModal()"
            class="absolute -top-4 -right-4 w-9 h-9 rounded-full bg-white text-slate-800 font-bold text-xl flex items-center justify-center shadow-lg hover:bg-slate-100 z-20 leading-none">
      &times;
    </button>

    <!-- Spinner shown while loading -->
    <div id="photoModalSpinner" class="hidden absolute inset-0 flex items-center justify-center z-10">
      <div style="width:48px;height:48px;border:4px solid rgba(255,255,255,0.25);border-top-color:#fff;border-radius:50%;animation:spin 0.7s linear infinite;"></div>
    </div>

    <!-- Error message -->
    <div id="photoModalError" class="hidden text-white text-center px-6 py-10">
      <div class="text-5xl mb-3">🖼️</div>
      <div class="font-bold text-lg">Image could not be loaded</div>
      <div class="text-white/60 text-sm mt-1">The file may have been moved or deleted.</div>
    </div>

    <!-- The actual image -->
    <img id="photoModalImg" src="" alt=""
         class="hidden rounded-xl shadow-2xl object-contain"
         style="max-width:85vw; max-height:85vh;" />
  </div>
</div>


<!-- ===================== JAVASCRIPT ===================== -->
<script>
  /* ─────────────────────────────────────────────
   * AUTO-SUBMIT FILTER
   * ───────────────────────────────────────────── */
  (function () {
    var form   = document.getElementById('filterForm');
    var office = document.getElementById('filterOffice');
    var search = document.getElementById('filterSearch');
    if (!form) return;

    if (office) {
      office.addEventListener('change', function () { form.submit(); });
    }

    if (search) {
      var debounceTimer;
      search.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () { form.submit(); }, 400);
      });
    }
  })();

  /* ─────────────────────────────────────────────
   * Helper: set a field value by suffixed ID
   * ───────────────────────────────────────────── */
  function setField(mode, fieldName, val) {
    var el = document.getElementById('f_' + fieldName + '_' + mode);
    if (el) el.value = (val !== null && val !== undefined) ? val : '';
  }

  /* ─────────────────────────────────────────────
   * ADD MODAL
   * ───────────────────────────────────────────── */
  function openAddModal() {
    var fields = ['article','description','author','serial_number','model_number',
                  'bar_code_number','old_number','new_number','unit','value','card',
                  'physical','location','remarks','borrowed_at','returned_at','history_note'];

    fields.forEach(function(f) { setField('add', f, ''); });

    var offEl = document.getElementById('f_office_add');
    if (offEl) offEl.selectedIndex = 0;

    if (window.reinitAddUnits) window.reinitAddUnits(0, []);

    var catEl = document.getElementById('f_category_add');
    if (catEl) catEl.dispatchEvent(new Event('change'));

    document.getElementById('addModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
    document.body.style.overflow = '';
  }

  /* ─────────────────────────────────────────────
   * EDIT MODAL
   * ───────────────────────────────────────────── */
  function openEditModal(item) {
    var form = document.getElementById('editItemForm');
    form.action = '/items/' + item.id;

    setField('edit', 'article',         item.article);
    setField('edit', 'description',     item.description);
    setField('edit', 'author',          item.author);
    setField('edit', 'serial_number',   item.serial_number);
    setField('edit', 'model_number',    item.model_number);
    setField('edit', 'bar_code_number', item.bar_code_number);
    setField('edit', 'old_number',      item.old_number);
    setField('edit', 'new_number',      item.new_number);
    setField('edit', 'unit',            item.unit);
    setField('edit', 'value',           item.value);
    setField('edit', 'card',            item.card);
    setField('edit', 'location',        item.location);
    setField('edit', 'remarks',         item.remarks);
    setField('edit', 'category',        item.category);

    var offEl = document.getElementById('f_office_edit');
    if (offEl) offEl.value = item.office || '';

    var bEl = document.getElementById('f_borrowed_at_edit');
    var rEl = document.getElementById('f_returned_at_edit');
    if (bEl) bEl.value = item.borrowed_at ? String(item.borrowed_at).slice(0, 10) : '';
    if (rEl) rEl.value = item.returned_at ? String(item.returned_at).slice(0, 10) : '';

    setField('edit', 'history_note',
      (item.borrowHistories && item.borrowHistories.length)
        ? (item.borrowHistories[0].notes || '')
        : ''
    );

    var catEl = document.getElementById('f_category_edit');
    if (catEl) catEl.dispatchEvent(new Event('change'));

    var unitData = [];
    if (Array.isArray(item.units)) {
      unitData = item.units.map(function(u) {
        return {
          condition: (u.condition || '').trim(),
          location:  (u.location  || '').trim()
        };
      });
    }

    if (window.reinitEditUnits) {
      window.reinitEditUnits(parseInt(item.physical) || 0, unitData);
    }

    /* ── Photo preview & remove-checkbox reset ── */
    var photoWrap    = document.getElementById('current-photo-wrap-edit');
    var photoPreview = document.getElementById('current-photo-preview-edit');
    var removeCb     = document.getElementById('remove_photo_edit');
    var uploadWrap   = document.getElementById('photo-upload-wrap-edit');
    var fileInput    = document.getElementById('photo_input_edit');

    if (removeCb)  { removeCb.checked = false; }
    if (uploadWrap){ uploadWrap.classList.remove('hidden'); }
    if (fileInput) { fileInput.value = ''; }

    if (item.photo && photoWrap && photoPreview) {
      photoPreview.src = '/storage/' + item.photo;
      photoWrap.classList.remove('hidden');
    } else if (photoWrap) {
      photoWrap.classList.add('hidden');
    }

    document.getElementById('editModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.body.style.overflow = '';
  }

  /* ─────────────────────────────────────────────
   * HISTORY MODAL
   * ───────────────────────────────────────────── */
  function openHistoryModal(histories, title) {
    document.getElementById('historyTitle').textContent = 'Borrow History — ' + (title || '');
    var body = document.getElementById('historyBody');
    body.innerHTML = '';
    if (!histories || !histories.length) {
      body.innerHTML = '<tr><td colspan="3" class="py-4 text-center text-slate-500">No history</td></tr>';
    } else {
      histories.forEach(function(h) {
        var br = h.borrowed_at ? String(h.borrowed_at).slice(0, 10) : 'N/A';
        var re = h.returned_at ? String(h.returned_at).slice(0, 10) : 'N/A';
        body.innerHTML += '<tr class="border-b border-slate-200">'
          + '<td class="py-2 pr-3">' + br + '</td>'
          + '<td class="py-2 pr-3">' + re + '</td>'
          + '<td class="py-2 pr-3">' + (h.notes || '') + '</td>'
          + '</tr>';
      });
    }
    document.getElementById('historyModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeHistoryModal() {
    document.getElementById('historyModal').classList.add('hidden');
    document.body.style.overflow = '';
  }

  /* ─────────────────────────────────────────────
   * PHOTO MODAL — FIXED
   * ───────────────────────────────────────────── */
  function openPhotoModal(src) {
    if (!src) return;

    var modal   = document.getElementById('photoModal');
    var img     = document.getElementById('photoModalImg');
    var spinner = document.getElementById('photoModalSpinner');
    var errBox  = document.getElementById('photoModalError');

    // Reset state
    img.classList.add('hidden');
    errBox.classList.add('hidden');
    spinner.classList.remove('hidden');
    img.src = '';

    // Show modal immediately with spinner
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    // Set up load / error handlers BEFORE setting src
    img.onload = function () {
      spinner.classList.add('hidden');
      img.classList.remove('hidden');
    };

    img.onerror = function () {
      spinner.classList.add('hidden');
      errBox.classList.remove('hidden');
    };

    // Trigger the load
    img.src = src;
  }

  function closePhotoModal() {
    var modal   = document.getElementById('photoModal');
    var img     = document.getElementById('photoModalImg');
    var spinner = document.getElementById('photoModalSpinner');
    var errBox  = document.getElementById('photoModalError');

    modal.classList.add('hidden');
    document.body.style.overflow = '';

    // Reset everything after close
    img.onload  = null;
    img.onerror = null;
    img.src     = '';
    img.classList.add('hidden');
    spinner.classList.add('hidden');
    errBox.classList.add('hidden');
  }

  /* Click backdrop to close photo modal */
  document.getElementById('photoModal').addEventListener('click', function(e) {
    if (e.target === this) closePhotoModal();
  });

  /* ─────────────────────────────────────────────
   * SINGLE KEYBOARD CLOSE HANDLER (all modals)
   * ───────────────────────────────────────────── */
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeAddModal();
      closeEditModal();
      closeHistoryModal();
      closePhotoModal();
    }
  });

  /* ─────────────────────────────────────────────
   * RE-OPEN MODAL ON VALIDATION ERROR
   * ───────────────────────────────────────────── */
  document.addEventListener('DOMContentLoaded', function() {
    @if($errors->any())
      var editId = {!! json_encode(session('edit') ?? request('edit') ?? old('id') ?? '') !!};
      var mode   = editId ? 'edit' : 'add';
      var fields = {
        article:         {!! json_encode(old('article','')) !!},
        description:     {!! json_encode(old('description','')) !!},
        author:          {!! json_encode(old('author','')) !!},
        serial_number:   {!! json_encode(old('serial_number','')) !!},
        model_number:    {!! json_encode(old('model_number','')) !!},
        bar_code_number: {!! json_encode(old('bar_code_number','')) !!},
        category:        {!! json_encode(old('category','')) !!},
        old_number:      {!! json_encode(old('old_number','')) !!},
        new_number:      {!! json_encode(old('new_number','')) !!},
        unit:            {!! json_encode(old('unit','')) !!},
        value:           {!! json_encode(old('value','')) !!},
        card:            {!! json_encode(old('card','')) !!},
        physical:        {!! json_encode(old('physical','')) !!},
        office:          {!! json_encode(old('office','')) !!},
        location:        {!! json_encode(old('location','')) !!},
        remarks:         {!! json_encode(old('remarks','')) !!},
      };

      var formId  = editId ? 'editItemForm' : 'addItemForm';
      var modalId = editId ? 'editModal'    : 'addModal';
      var form    = document.getElementById(formId);

      if (form) {
        if (editId) form.action = '/items/' + editId;
        Object.keys(fields).forEach(function(key) {
          setField(mode, key, fields[key]);
        });
        var catEl = document.getElementById('f_category_' + mode);
        if (catEl) catEl.dispatchEvent(new Event('change'));
      }

      var modal = document.getElementById(modalId);
      if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
      }
    @endif
  });
</script>

<!-- ===================== FLASH TOAST ===================== -->
<div id="flashToast" aria-live="polite" class="fixed bottom-6 right-6 z-50 hidden">
  <div id="flashToastBox" class="px-4 py-3 rounded shadow-lg text-white">
    <span id="flashToastMsg"></span>
  </div>
</div>
<script>
  (function() {
    var msg  = {!! json_encode(session('success') ?? session('info') ?? session('error') ?? '') !!};
    var type = {!! json_encode(session('success') ? 'success' : (session('info') ? 'info' : (session('error') ? 'error' : ''))) !!};
    if (!msg) return;
    var colors = { success: '#16a34a', info: '#2563eb', error: '#dc2626' };
    document.getElementById('flashToastMsg').textContent = msg;
    document.getElementById('flashToastBox').style.backgroundColor = colors[type] || '#64748b';
    document.getElementById('flashToast').classList.remove('hidden');
    setTimeout(function() { document.getElementById('flashToast').classList.add('hidden'); }, 3500);
  })();
</script>

</body>
</html>
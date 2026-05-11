{{--
  Partial: items/partials/form-fields.blade.php
  Variables:
    $mode                = 'add' | 'edit'
    $preselectedCategory = string (passed from index, may be empty)
--}}
@php
  $preselectedCategory = $preselectedCategory ?? '';

  $categoryFieldMap = [
    'SE- Office Equipment'                   => [],
    'PPE- Furniture And Fixtures'            => ['serial_number'],
    'SP - Furniture And Fixtures'            => [],
    'PPE-ICT Equipment'                      => ['serial_number'],
    'SP-ICT Equipment'                       => [],
    'SP- Other Equipment'                    => ['serial_number'],
    'PPE Office Equipment'                   => ['serial_number'],
    'Sp- Technical And Scientific Equipment' => ['serial_number'],
    'SE- Book'                               => ['author', 'serial_number'],
  ];

  $activeFields = $preselectedCategory !== ''
    ? ($categoryFieldMap[$preselectedCategory] ?? [])
    : [];
@endphp

{{-- ── Validation error summary ── --}}
@if($errors->any())
  <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200">
    <p class="text-sm font-bold text-red-700 mb-1">Please fix the following errors:</p>
    <ul class="list-disc list-inside space-y-0.5">
      @foreach($errors->all() as $error)
        <li class="text-xs text-red-600">{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

{{-- Article --}}
<div class="mb-4">
  <label class="block text-sm font-semibold text-slate-700 mb-1">
    Article / Item <span class="text-red-500">*</span>
  </label>
  <input type="text" id="f_article_{{ $mode }}" name="article"
         value="{{ old('article') }}"
         class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400
                {{ $errors->has('article') ? 'border-red-400 bg-red-50' : '' }}"
         placeholder="e.g. Laptop, Chair, Book title..." required />
  @error('article')
    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
  @enderror
</div>

{{-- Category --}}
<div class="mb-4">
  <label class="block text-sm font-semibold text-slate-700 mb-1">Category</label>
  @if($preselectedCategory !== '')
    <div class="flex items-center gap-2">
      <span class="px-3 py-2 rounded-lg bg-orange-50 border border-orange-200 text-orange-700 font-bold text-sm">
        📂 {{ $preselectedCategory }}
      </span>
      <span class="text-xs text-slate-400">(locked to current category view)</span>
    </div>
    <input type="hidden" id="f_category_{{ $mode }}" name="category" value="{{ $preselectedCategory }}" />
  @else
    <select id="f_category_{{ $mode }}" name="category"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400
                   {{ $errors->has('category') ? 'border-red-400 bg-red-50' : '' }}">
      <option value="">— Select Category —</option>
      <option value="SE- Office Equipment">SE- Office Equipment</option>
      <option value="PPE- Furniture And Fixtures">PPE- Furniture And Fixtures</option>
      <option value="SP - Furniture And Fixtures">SP - Furniture And Fixtures</option>
      <option value="PPE-ICT Equipment">PPE-ICT Equipment</option>
      <option value="SP-ICT Equipment">SP-ICT Equipment</option>
      <option value="SP- Other Equipment">SP- Other Equipment</option>
      <option value="PPE Office Equipment">PPE Office Equipment</option>
      <option value="Sp- Technical And Scientific Equipment">Sp- Technical And Scientific Equipment</option>
      <option value="SE- Book">SE- Book</option>
    </select>
    @error('category')
      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
  @endif
</div>

{{-- Author --}}
<div id="wrap_author_{{ $mode }}" class="mb-4 {{ in_array('author', $activeFields) ? '' : 'hidden' }}">
  <label class="block text-sm font-semibold text-slate-700 mb-1">Author</label>
  <input type="text" id="f_author_{{ $mode }}" name="author"
         value="{{ old('author') }}"
         class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400
                {{ $errors->has('author') ? 'border-red-400 bg-red-50' : '' }}"
         placeholder="e.g. Juan Dela Cruz" />
  @error('author')
    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
  @enderror
</div>

{{-- Serial / Model / Bar Code --}}
<div id="wrap_serial_number_{{ $mode }}" class="mb-4 {{ in_array('serial_number', $activeFields) ? '' : 'hidden' }}">
  <label class="block text-sm font-semibold text-slate-700 mb-1">Serial No. / Model No. / Bar Code No.</label>
  <input type="text" id="f_serial_number_{{ $mode }}" name="serial_number"
         value="{{ old('serial_number') }}"
         class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400
                {{ $errors->has('serial_number') ? 'border-red-400 bg-red-50' : '' }}"
         placeholder="e.g. SN-123456 / ModelXYZ / BC-789012" />
  @error('serial_number')
    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
  @enderror
</div>

{{-- Description --}}
<div class="mb-4">
  <label class="block text-sm font-semibold text-slate-700 mb-1">
    Description <span class="text-red-500">*</span>
  </label>
  <input type="text" id="f_description_{{ $mode }}" name="description"
         value="{{ old('description') }}"
         class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400
                {{ $errors->has('description') ? 'border-red-400 bg-red-50' : '' }}"
         placeholder="Brief description of the item" required />
  @error('description')
    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
  @enderror
</div>

{{-- Old # and New # --}}
<div class="grid grid-cols-2 gap-3 mb-4">
  <div>
    <label class="block text-sm font-semibold text-slate-700 mb-1">Old Property #</label>
    <input type="text" id="f_old_number_{{ $mode }}" name="old_number"
           value="{{ old('old_number') }}"
           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400
                  {{ $errors->has('old_number') ? 'border-red-400 bg-red-50' : '' }}"
           placeholder="Old #" />
    @error('old_number')
      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
  </div>
  <div>
    <label class="block text-sm font-semibold text-slate-700 mb-1">New Property #</label>
    <input type="text" id="f_new_number_{{ $mode }}" name="new_number"
           value="{{ old('new_number') }}"
           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400
                  {{ $errors->has('new_number') ? 'border-red-400 bg-red-50' : '' }}"
           placeholder="New #" />
    @error('new_number')
      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
  </div>
</div>

{{-- Unit and Value --}}
<div class="grid grid-cols-2 gap-3 mb-4">
  <div>
    <label class="block text-sm font-semibold text-slate-700 mb-1">Unit</label>
    <input type="text" id="f_unit_{{ $mode }}" name="unit"
           value="{{ old('unit') }}"
           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400"
           placeholder="e.g. pcs, set" />
  </div>
  <div>
    <label class="block text-sm font-semibold text-slate-700 mb-1">Value (₱)</label>
    <input type="number" step="0.01" id="f_value_{{ $mode }}" name="value"
           value="{{ old('value') }}"
           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400
                  {{ $errors->has('value') ? 'border-red-400 bg-red-50' : '' }}"
           placeholder="0.00" />
    @error('value')
      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
  </div>
</div>

{{-- Card and Physical Count --}}
<div class="grid grid-cols-2 gap-3 mb-4">
  <div>
    <label class="block text-sm font-semibold text-slate-700 mb-1">Card Count</label>
    <input type="number" id="f_card_{{ $mode }}" name="card" min="0"
           value="{{ old('card') }}"
           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400
                  {{ $errors->has('card') ? 'border-red-400 bg-red-50' : '' }}"
           placeholder="0" />
    @error('card')
      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
  </div>
  <div>
    <label class="block text-sm font-semibold text-slate-700 mb-1">Physical Count</label>
    <input type="number" id="f_physical_{{ $mode }}" name="physical" min="0"
           value="{{ old('physical') }}"
           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400
                  {{ $errors->has('physical') ? 'border-red-400 bg-red-50' : '' }}"
           placeholder="0" />
    @error('physical')
      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
  </div>
</div>

{{-- Office --}}
<div class="mb-4">
  <label class="block text-sm font-semibold text-slate-700 mb-1">Office</label>
  <select id="f_office_{{ $mode }}" name="office"
          class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
    <option value="">— Select Office —</option>
    <option value="RMS">RMS</option>
    <option value="RPM">RPM</option>
    <option value="KTTM">KTTM</option>
    <option value="RIA">RIA</option>
  </select>
</div>

{{-- Location --}}
<div class="mb-4">
  <label class="block text-sm font-semibold text-slate-700 mb-1">Location</label>
  <input type="text" id="f_location_{{ $mode }}" name="location"
         value="{{ old('location') }}"
         class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400"
         placeholder="e.g. Room 101, Cabinet 3" />
</div>

{{-- PER-UNIT CONDITIONS --}}
<div class="mb-4">
  <div class="flex items-center justify-between mb-2">
    <label class="block text-sm font-semibold text-slate-700">
      Condition &amp; Location per Unit
    </label>
    <span class="text-xs text-slate-400">Based on Physical Count</span>
  </div>
  <div id="unit-conditions-wrap-{{ $mode }}" class="space-y-2"></div>
  <p id="unit-conditions-empty-{{ $mode }}" class="text-xs text-slate-400 italic">
    Enter a Physical Count above to set condition per unit.
  </p>
</div>

{{-- Borrow/Return dates --}}
<div id="borrow-dates-wrap-{{ $mode }}" class="grid grid-cols-2 gap-3 mb-4 hidden">
  <div>
    <label class="block text-sm font-semibold text-slate-700 mb-1">Borrowed At</label>
    <input type="date" id="f_borrowed_at_{{ $mode }}" name="borrowed_at"
           value="{{ old('borrowed_at') }}"
           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400
                  {{ $errors->has('borrowed_at') ? 'border-red-400 bg-red-50' : '' }}" />
    @error('borrowed_at')
      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
  </div>
  <div>
    <label class="block text-sm font-semibold text-slate-700 mb-1">Returned At</label>
    <input type="date" id="f_returned_at_{{ $mode }}" name="returned_at"
           value="{{ old('returned_at') }}"
           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400
                  {{ $errors->has('returned_at') ? 'border-red-400 bg-red-50' : '' }}" />
    @error('returned_at')
      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
  </div>
</div>

<div id="history-note-wrap-{{ $mode }}" class="mb-4 hidden">
  <label class="block text-sm font-semibold text-slate-700 mb-1">Borrow Note</label>
  <input type="text" id="f_history_note_{{ $mode }}" name="history_note"
         value="{{ old('history_note') }}"
         class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400"
         placeholder="Optional note about this borrow" />
</div>

{{-- Remarks --}}
<div class="mb-4">
  <label class="block text-sm font-semibold text-slate-700 mb-1">Remarks</label>
  <textarea id="f_remarks_{{ $mode }}" name="remarks" rows="2"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400"
            placeholder="Any additional notes...">{{ old('remarks') }}</textarea>
</div>

{{-- Photo --}}
<div class="mb-2">
  <label class="block text-sm font-semibold text-slate-700 mb-1">Photo</label>

  @if($mode === 'edit')
    {{-- Current photo preview & remove option (populated by JS when edit modal opens) --}}
    <div id="current-photo-wrap-edit" class="hidden mb-2">
      <p class="text-xs text-slate-500 mb-1">Current photo:</p>
      <div class="flex items-center gap-3">
        <img id="current-photo-preview-edit" src="" alt="Current photo"
             class="h-16 w-16 object-cover rounded-lg border border-slate-200 shadow-sm"
             onerror="this.closest('#current-photo-wrap-edit').classList.add('hidden')" />
        <label class="flex items-center gap-1.5 cursor-pointer select-none text-sm text-red-600 font-medium">
          <input type="checkbox" id="remove_photo_edit" name="remove_photo" value="1"
                 class="accent-red-500 w-4 h-4"
                 onchange="handleRemovePhotoToggle()" />
          Remove photo
        </label>
      </div>
    </div>
  @endif

  <div id="photo-upload-wrap-{{ $mode }}">
    <input type="file" id="photo_input_{{ $mode }}" name="photo" accept="image/*"
           class="w-full border rounded-lg px-3 py-2 bg-white text-sm
                  {{ $errors->has('photo') ? 'border-red-400 bg-red-50' : '' }}" />
    @error('photo')
      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
    <p class="mt-1 text-xs text-slate-400">JPG, PNG or WebP · Max 3MB</p>
  </div>
</div>


{{-- ======= JS ======= --}}
<script>
(function(){
  var MODE   = '{{ $mode }}';
  var formId = MODE === 'edit' ? 'editItemForm' : 'addItemForm';

  var categoryFieldMap = {
    'SE- Office Equipment':                   [],
    'PPE- Furniture And Fixtures':            ['serial_number'],
    'SP - Furniture And Fixtures':            [],
    'PPE-ICT Equipment':                      ['serial_number'],
    'SP-ICT Equipment':                       [],
    'SP- Other Equipment':                    ['serial_number'],
    'PPE Office Equipment':                   ['serial_number'],
    'Sp- Technical And Scientific Equipment': ['serial_number'],
    'SE- Book':                               ['author', 'serial_number'],
  };

  var allExtraFields   = ['author', 'serial_number'];
  var conditionOptions = ['Good', 'Serviceable', 'Defective', 'Unserviceable', 'Borrowed'];

  function $id(name)  { return document.getElementById(name + '_' + MODE); }
  function $wrap(name){ return document.getElementById(name + '-' + MODE); }

  /* ── Render per-unit condition dropdowns ── */
  function renderUnitConditions(count, existingUnits) {
    var wrap  = $wrap('unit-conditions-wrap');
    var empty = $wrap('unit-conditions-empty');
    if (!wrap) return;

    wrap.innerHTML = '';
    count = parseInt(count) || 0;

    if (count <= 0) {
      if (empty) empty.classList.remove('hidden');
      updateBorrowDates();
      return;
    }

    if (empty) empty.classList.add('hidden');

    var header = document.createElement('div');
    header.className = 'grid gap-2 mb-1';
    header.style.gridTemplateColumns = '3.5rem 1fr 1fr';
    header.innerHTML = '<span></span>'
      + '<span class="text-xs font-bold text-slate-500">Condition</span>'
      + '<span class="text-xs font-bold text-slate-500">Location</span>';
    wrap.appendChild(header);

    for (var i = 0; i < count; i++) {
      var unit      = existingUnits && existingUnits[i];
      var existCond = '';
      var existLoc  = '';

      if (unit) {
        if (typeof unit === 'object') {
          existCond = (unit.condition || '').trim();
          existLoc  = (unit.location  || '').trim();
        } else if (typeof unit === 'string') {
          existCond = unit.trim();
        }
      }

      var row = document.createElement('div');
      row.className = 'grid gap-2 items-center';
      row.style.gridTemplateColumns = '3.5rem 1fr 1fr';

      var label = document.createElement('span');
      label.className = 'text-xs font-semibold text-slate-500';
      label.textContent = 'Unit ' + (i + 1);

      var select = document.createElement('select');
      select.name = 'unit_conditions[' + i + ']';
      select.className = 'border rounded-lg px-2 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400';

      var emptyOpt = document.createElement('option');
      emptyOpt.value = '';
      emptyOpt.textContent = '— Condition —';
      select.appendChild(emptyOpt);

      conditionOptions.forEach(function(cond) {
        var opt = document.createElement('option');
        opt.value = cond;
        opt.textContent = cond;
        if (existCond && existCond.toLowerCase() === cond.toLowerCase()) {
          opt.selected = true;
        }
        select.appendChild(opt);
      });

      select.addEventListener('change', updateBorrowDates);

      var locInput = document.createElement('input');
      locInput.type        = 'text';
      locInput.name        = 'unit_locations[' + i + ']';
      locInput.value       = existLoc;
      locInput.placeholder = 'e.g. Room 101';
      locInput.className   = 'border rounded-lg px-2 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400';

      row.appendChild(label);
      row.appendChild(select);
      row.appendChild(locInput);
      wrap.appendChild(row);
    }

    updateBorrowDates();
  }

  function updateBorrowDates() {
    var wrap       = $wrap('unit-conditions-wrap');
    var borrowWrap = $wrap('borrow-dates-wrap');
    var noteWrap   = $wrap('history-note-wrap');
    if (!wrap) return;

    var hasBorrow = false;
    wrap.querySelectorAll('select').forEach(function(s) {
      if (s.value === 'Borrowed') hasBorrow = true;
    });

    if (borrowWrap) borrowWrap.classList.toggle('hidden', !hasBorrow);
    if (noteWrap)   noteWrap.classList.toggle('hidden', !hasBorrow);
  }

  function toggleCategoryFields() {
    var catEl       = $id('f_category');
    var selectedCat = catEl ? catEl.value : '';
    var active      = (selectedCat && categoryFieldMap[selectedCat]) ? categoryFieldMap[selectedCat] : [];

    allExtraFields.forEach(function(fieldId) {
      var wrap = document.getElementById('wrap_' + fieldId + '_' + MODE);
      if (!wrap) return;
      if (active.indexOf(fieldId) !== -1) {
        wrap.classList.remove('hidden');
      } else {
        wrap.classList.add('hidden');
        var inp = wrap.querySelector('input, select, textarea');
        if (inp) inp.value = '';
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function() {
    var physEl = $id('f_physical');
    if (physEl) {
      physEl.addEventListener('input', function() {
        if (this._skipInput) return;
        renderUnitConditions(this.value, []);
      });
    }

    toggleCategoryFields();
    var catEl = $id('f_category');
    if (catEl && catEl.type !== 'hidden') {
      catEl.addEventListener('change', toggleCategoryFields);
    }

    if (MODE === 'add') {
      renderUnitConditions(0, []);
    }
  });

  if (MODE === 'edit') {
    window.reinitEditUnits = function(count, units) {
      var physEl = $id('f_physical');
      if (physEl) {
        physEl._skipInput = true;
        physEl.value      = count;
        physEl._skipInput = false;
      }
      renderUnitConditions(count, units || []);
    };
  }

  /* ── Remove-photo toggle (edit mode only) ── */
  if (MODE === 'edit') {
    window.handleRemovePhotoToggle = function() {
      var cb   = document.getElementById('remove_photo_edit');
      var wrap = document.getElementById('photo-upload-wrap-edit');
      if (!cb || !wrap) return;
      if (cb.checked) {
        wrap.classList.add('hidden');
        var fileInput = document.getElementById('photo_input_edit');
        if (fileInput) fileInput.value = '';
      } else {
        wrap.classList.remove('hidden');
      }
    };
  }

  if (MODE === 'add') {
    window.reinitAddUnits = function(count, units) {
      var physEl = $id('f_physical');
      if (physEl) {
        physEl._skipInput = true;
        physEl.value      = count;
        physEl._skipInput = false;
      }
      renderUnitConditions(count, units || []);
    };
  }

})();
</script>
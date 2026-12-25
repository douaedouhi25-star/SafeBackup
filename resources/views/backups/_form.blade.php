@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Nom</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $backup->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Équipement</label>
    <select name="equipment_id" class="form-select" required>
        <option value="">-- Choisir --</option>
        @foreach($equipments as $equipment)
            <option value="{{ $equipment->id }}" @selected(old('equipment_id', $backup->equipment_id ?? '') == $equipment->id)>
                {{ $equipment->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Type</label>
    <select name="type" class="form-select" required>
        @foreach(\App\Models\Backup::TYPES as $valeur => $label)
            <option value="{{ $valeur }}" @selected(old('type', $backup->type ?? 'full') === $valeur)>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Notes</label>
    <textarea name="notes" class="form-control">{{ old('notes', $backup->notes ?? '') }}</textarea>
</div>
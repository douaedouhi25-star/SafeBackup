@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@foreach(['name' => 'Nom', 'type' => 'Type', 'ip_address' => 'Adresse IP', 'location' => 'Localisation'] as $champ => $label)
    <div class="mb-3">
        <label class="form-label">{{ $label }}</label>
        <input type="text" name="{{ $champ }}" class="form-control"
               value="{{ old($champ, $equipment->$champ ?? '') }}"
               @required(in_array($champ, ['name', 'type']))>
    </div>
@endforeach

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description', $equipment->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Statut</label>
    <select name="status" class="form-select" required>
        @foreach(['active', 'inactive', 'maintenance'] as $status)
            <option value="{{ $status }}" @selected(old('status', $equipment->status ?? 'active') === $status)>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
</div>
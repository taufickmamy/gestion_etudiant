@php
    $s = $student ?? null;
@endphp

<div class="form-row">
    <div class="form-group">
        <label for="first_name">Prénom *</label>
        <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $s?->first_name) }}" required>
    </div>
    <div class="form-group">
        <label for="last_name">Nom *</label>
        <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $s?->last_name) }}" required>
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" value="{{ old('email', $s?->email) }}" required>
    </div>
    <div class="form-group">
        <label for="phone">Téléphone</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $s?->phone) }}">
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <label for="date_of_birth">Date de naissance</label>
        <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $s?->date_of_birth?->format('Y-m-d')) }}">
    </div>
    <div class="form-group">
        <label for="gender">Genre</label>
        <select id="gender" name="gender">
            <option value="">Sélectionner</option>
            @foreach (\App\Models\Student::GENDERS as $g)
                <option value="{{ $g }}" {{ old('gender', $s?->gender) === $g ? 'selected' : '' }}>
                    @if ($g === 'M') Masculin @elseif ($g === 'F') Féminin @else Autre @endif
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <label for="enrollment_number">N° Inscription *</label>
        <input type="text" id="enrollment_number" name="enrollment_number" value="{{ old('enrollment_number', $s?->enrollment_number) }}" required>
    </div>
    <div class="form-group">
        <label for="field_of_study">Filière</label>
        <input type="text" id="field_of_study" name="field_of_study" value="{{ old('field_of_study', $s?->field_of_study) }}">
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <label for="enrollment_date">Date d'inscription</label>
        <input type="date" id="enrollment_date" name="enrollment_date" value="{{ old('enrollment_date', $s?->enrollment_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
    </div>
    <div class="form-group">
        <label for="status">Statut</label>
        <select id="status" name="status">
            @foreach (\App\Models\Student::STATUSES as $st)
                <option value="{{ $st }}" {{ old('status', $s?->status ?? 'active') === $st ? 'selected' : '' }}>
                    {{ ucfirst($st) }}
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-group">
    <label for="address">Adresse</label>
    <textarea id="address" name="address" rows="3">{{ old('address', $s?->address) }}</textarea>
</div>

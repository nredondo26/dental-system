@php $p = $patient ?? null; @endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('patients.first_name') }} <span class="text-danger">*</span></label>
        <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
               value="{{ old('first_name', $p?->first_name) }}" required>
        @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('patients.last_name') }} <span class="text-danger">*</span></label>
        <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
               value="{{ old('last_name', $p?->last_name) }}" required>
        @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('patients.email') }}</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $p?->email) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('patients.phone') }}</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $p?->phone) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('patients.birth_date') }}</label>
        <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $p?->birth_date?->format('Y-m-d')) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('patients.gender') }}</label>
        <select name="gender" class="form-select">
            <option value="">{{ __('app.select') }}</option>
            <option value="male"   @selected(old('gender', $p?->gender) === 'male')>{{ __('patients.gender_male') }}</option>
            <option value="female" @selected(old('gender', $p?->gender) === 'female')>{{ __('patients.gender_female') }}</option>
            <option value="other"  @selected(old('gender', $p?->gender) === 'other')>{{ __('patients.gender_other') }}</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('patients.blood_type') }}</label>
        <select name="blood_type" class="form-select">
            <option value="">{{ __('app.select') }}</option>
            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                <option value="{{ $bt }}" @selected(old('blood_type', $p?->blood_type) === $bt)>{{ $bt }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">{{ __('patients.address') }}</label>
        <textarea name="address" class="form-control" rows="2">{{ old('address', $p?->address) }}</textarea>
    </div>
    <div class="col-12 border-top pt-3 mt-2">
        <h6 class="fw-bold mb-3">{{ __('patients.fiscal_data') }}</h6>
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('patients.document_type') }}</label>
        <select name="document_type" class="form-select">
            <option value="">{{ __('app.select') }}</option>
            <option value="CC" @selected(old('document_type', $p?->document_type) === 'CC')>{{ __('patients.cc') }}</option>
            <option value="NIT" @selected(old('document_type', $p?->document_type) === 'NIT')>{{ __('patients.nit') }}</option>
            <option value="CE" @selected(old('document_type', $p?->document_type) === 'CE')>{{ __('patients.ce') }}</option>
            <option value="PP" @selected(old('document_type', $p?->document_type) === 'PP')>{{ __('patients.pp') }}</option>
            <option value="TI" @selected(old('document_type', $p?->document_type) === 'TI')>{{ __('patients.ti') }}</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('patients.document_number') }}</label>
        <input type="text" name="document_number" class="form-control" value="{{ old('document_number', $p?->document_number) }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">{{ __('patients.dv') }}</label>
        <input type="text" name="dv" class="form-control" maxlength="5" value="{{ old('dv', $p?->dv) }}" title="{{ __('patients.dv_help') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('patients.regime') }}</label>
        <select name="regime" class="form-select">
            <option value="">{{ __('app.select') }}</option>
            <option value="simplificado" @selected(old('regime', $p?->regime) === 'simplificado')>{{ __('patients.simplificado') }}</option>
            <option value="comun" @selected(old('regime', $p?->regime) === 'comun')>{{ __('patients.comun') }}</option>
            <option value="no_responsable" @selected(old('regime', $p?->regime) === 'no_responsable')>{{ __('patients.no_responsable') }}</option>
        </select>
    </div>
</div>

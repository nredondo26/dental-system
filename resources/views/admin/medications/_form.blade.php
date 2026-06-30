<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('medications.name') }} *</label>
        <input type="text" name="name" id="name" class="form-control" required maxlength="200">
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('medications.generic_name') }}</label>
        <input type="text" name="generic_name" id="generic_name" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('medications.presentation') }}</label>
        <input type="text" name="presentation" id="presentation" class="form-control" placeholder="Ej: Tabletas, Ampollas, Solución">
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('medications.category') }}</label>
        <select name="category" id="category" class="form-select">
            <option value="">{{ __('app.select') }}</option>
            <option value="Anestésico">Anestésico</option>
            <option value="Analgésico">Analgésico</option>
            <option value="Antibiótico">Antibiótico</option>
            <option value="Antiséptico">Antiséptico</option>
            <option value="Corticosteroide">Corticosteroide</option>
            <option value="Fluor">Flúor</option>
            <option value="Material Dental">Material Dental</option>
            <option value="Otro">Otro</option>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">{{ __('medications.unit') }}</label>
        <select name="unit" id="unit" class="form-select">
            <option value="pzas">Pzas</option>
            <option value="ml">ml</option>
            <option value="mg">mg</option>
            <option value="g">g</option>
            <option value="tab">Tab</option>
            <option value="amp">Amp</option>
            <option value="tubo">Tubo</option>
            <option value="frasco">Frasco</option>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">{{ __('medications.unit_cost') }}</label>
        <input type="number" step="0.01" min="0" name="unit_cost" id="unit_cost" class="form-control" value="0">
    </div>
    <div class="col-12">
        <label class="form-label">{{ __('medications.notes') }}</label>
        <textarea name="notes" id="notes" class="form-control" rows="2"></textarea>
    </div>
    <div class="col-12">
        <div class="form-check">
            <input type="checkbox" name="active" id="active" class="form-check-input" value="1" checked>
            <label class="form-check-label" for="active">{{ __('medications.active') }}</label>
        </div>
    </div>
</div>

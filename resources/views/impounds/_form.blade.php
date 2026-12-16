<form action="{{ $record ? route('impounds.update', $record) : route('impounds.store') }}" method="POST">
    @csrf
    @if($record) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="dog_id">Link to dog record (optional)</label>
            <select class="form-select" id="dog_id" name="dog_id">
                <option value="">No linked dog</option>
                @foreach($dogs as $dog)
                    <option value="{{ $dog->id }}" @selected((string) old('dog_id', $record?->dog_id) === (string) $dog->id)>{{ $dog->dog_name ?: 'Dog #'.$dog->id }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="dog_name">Dog Name</label>
            <input class="form-control" id="dog_name" name="dog_name" value="{{ old('dog_name', $record?->dog_name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="date_impounded">Date Impounded</label>
            <input class="form-control" id="date_impounded" type="date" name="date_impounded" value="{{ old('date_impounded', $record?->date_impounded?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="location_found">Location Found</label>
            <input class="form-control" id="location_found" name="location_found" value="{{ old('location_found', $record?->location_found) }}" required>
        </div>
        <div class="col-12">
            <label class="form-label" for="reason_for_impoundment">Reason for Impoundment</label>
            <textarea class="form-control" id="reason_for_impoundment" name="reason_for_impoundment" rows="3" required>{{ old('reason_for_impoundment', $record?->reason_for_impoundment) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label" for="remarks">Remarks</label>
            <textarea class="form-control" id="remarks" name="remarks" rows="2">{{ old('remarks', $record?->remarks) }}</textarea>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">{{ $record ? 'Save Changes' : 'Add Record' }}</button>
        <a class="btn btn-outline-secondary" href="{{ route('impounds.index') }}">Cancel</a>
    </div>
</form>

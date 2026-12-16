<form action="{{ $dog ? route('dogs.update', $dog->id) : route('dogs.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="dog_name">Dog Name</label>
            <input class="form-control" id="dog_name" name="dog_name" value="{{ old('dog_name', $dog?->dog_name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="breed">Breed</label>
            <input class="form-control" id="breed" name="breed" value="{{ old('breed', $dog?->breed) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="age">Age</label>
            <input class="form-control" id="age" type="number" min="0" max="100" name="age" value="{{ old('age', $dog?->age) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="gender">Gender</label>
            <select class="form-select" id="gender" name="gender" required>
                @foreach(['Male', 'Female', 'Unknown'] as $gender)
                    <option value="{{ $gender }}" @selected(old('gender', $dog?->gender ?? 'Unknown') === $gender)>{{ $gender }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="color">Color</label>
            <input class="form-control" id="color" name="color" value="{{ old('color', $dog?->color) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="date_impounded">Date Impounded</label>
            <input class="form-control" id="date_impounded" type="date" name="date_impounded" value="{{ old('date_impounded', $dog?->date_impounded?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="location_found">Location Found</label>
            <input class="form-control" id="location_found" name="location_found" value="{{ old('location_found', $dog?->location_found ?? $dog?->capture_location) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="dog_status">Status</label>
            <select class="form-select" id="dog_status" name="dog_status" required>
                @foreach(['impounded' => 'Impounded', 'available' => 'Available', 'adopted' => 'Adopted'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('dog_status', $dog?->dog_status ?? 'impounded') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="image">Dog Image</label>
            <input class="form-control @error('image') is-invalid @enderror" id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp">
            <div class="form-text">Choose a JPG, PNG, or WebP image up to 25 MB.</div>
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <img
                class="mt-2 rounded border {{ $dog?->image ? '' : 'd-none' }}"
                id="dog-image-preview"
                src="{{ $dog?->image ? asset('storage/'.$dog->image) : '' }}"
                alt="{{ $dog?->image ? 'Current photo of '.$dog->dog_name : 'Selected dog photo preview' }}"
                style="max-height: 180px; max-width: 100%;"
            >
        </div>
        <div class="col-12">
            <label class="form-label" for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $dog?->description) }}</textarea>
        </div>
        @if($dog?->exists)
            <div class="col-12">
                <label class="form-label">Dog QR Code</label>
                <div>
                    <a href="{{ route('dogs.qr-code', $dog) }}" target="_blank" rel="noopener">
                        <img src="{{ route('dogs.qr-code', $dog) }}" alt="QR code for {{ $dog->dog_name }}" width="160" height="160">
                    </a>
                    <div class="small text-muted">Scanning opens this dog record for authorized staff.</div>
                </div>
            </div>
        @endif
    </div>
    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary" type="submit">{{ $dog ? 'Save Changes' : 'Add Dog' }}</button>
        <a class="btn btn-outline-secondary" href="{{ route('dogs.index') }}">Cancel</a>
    </div>
</form>

@push('scripts')
<script>
    const dogImageInput = document.getElementById('image');
    const dogImagePreview = document.getElementById('dog-image-preview');
    let dogImagePreviewUrl = null;

    dogImageInput.addEventListener('change', () => {
        const [file] = dogImageInput.files;

        if (!file) {
            return;
        }

        if (dogImagePreviewUrl) {
            URL.revokeObjectURL(dogImagePreviewUrl);
        }

        dogImagePreviewUrl = URL.createObjectURL(file);
        dogImagePreview.src = dogImagePreviewUrl;
        dogImagePreview.alt = `Preview of ${file.name}`;
        dogImagePreview.classList.remove('d-none');
    });
</script>
@endpush

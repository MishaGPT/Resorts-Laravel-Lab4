<div class="form-group mb-3">
    <label for="name" class="form-label">Назва курорту</label>
    <input name="name" type="text" id="name"
           class="form-control @error('name') is-invalid @enderror" 
           value="{{ old('name', $resort->name) }}">
    
    @error('name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>
<div class="mb-3">
    <label for="baking_class_id" class="form-label">Class</label>
    <select id="baking_class_id" name="baking_class_id"
            class="form-select @error('baking_class_id') is-invalid @enderror">
        <option value="">Choose a class</option>
        @foreach ($classes as $class)
            <option value="{{ $class->id }}" @selected(old('baking_class_id', $schedule->baking_class_id) == $class->id)>
                {{ $class->name }} ({{ $class->category }})
            </option>
        @endforeach
    </select>
    @error('baking_class_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="class_date" class="form-label">Date</label>
        <input type="date" id="class_date" name="class_date"
               value="{{ old('class_date', $schedule->class_date?->toDateString()) }}"
               class="form-control @error('class_date') is-invalid @enderror">
        @error('class_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="capacity" class="form-label">Capacity (seats)</label>
        <input type="number" id="capacity" name="capacity" value="{{ old('capacity', $schedule->capacity) }}"
               class="form-control @error('capacity') is-invalid @enderror">
        @error('capacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="slot" class="form-label">Time slot</label>
        <select id="slot" name="slot" class="form-select @error('slot') is-invalid @enderror">
            @foreach ($slots as $value => $label)
                <option value="{{ $value }}" @selected(old('slot', $schedule->slot) === $value)>
                    {{ ucfirst($value) }} ({{ $label }})
                </option>
            @endforeach
        </select>
        @error('slot') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-4">
        <label for="station" class="form-label">Station</label>
        <select id="station" name="station" class="form-select @error('station') is-invalid @enderror">
            @foreach ($stations as $station)
                <option value="{{ $station }}" @selected(old('station', $schedule->station) === $station)>
                    Station {{ $station }}
                </option>
            @endforeach
        </select>
        @error('station') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
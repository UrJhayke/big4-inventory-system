<div class="card p-4 shadow-sm">
    <form action="{{ $route }}" method="POST">
        @csrf
        @foreach($fields as $name => $label)
            <div class="mb-3">
                <label class="form-label fw-bold">{{ $label }}</label>
                <input type="text" name="{{ $name }}" class="form-control" required>
            </div>
        @endforeach
        <button type="submit" class="btn btn-primary w-100">Save Data</button>
    </form>
</div>
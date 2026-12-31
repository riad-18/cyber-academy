<form class="auth-card admin-form" method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    @if ($errors->any())
        <p class="alert">{{ $errors->first() }}</p>
    @endif

    <label class="field">
        <span>Title</span>
        <input type="text" name="title" value="{{ old('title', $course['title'] ?? '') }}" placeholder="e.g. Firewall Basics" required>
    </label>

    <label class="field">
        <span>Description</span>
        <textarea name="description" rows="3" placeholder="One or two sentences about the course" required>{{ old('description', $course['description'] ?? '') }}</textarea>
    </label>

    <div class="form-row">
        <label class="field">
            <span>Team</span>
            <select name="team">
                @foreach ($teams as $slug => $label)
                    <option value="{{ $slug }}" @selected(old('team', $course['team'] ?? 'blue') === $slug)>{{ $label }}</option>
                @endforeach
            </select>
        </label>

        <label class="field">
            <span>Level</span>
            <select name="level">
                @foreach ($levels as $levelOption)
                    <option value="{{ $levelOption }}" @selected(old('level', $course['level'] ?? 'Beginner') === $levelOption)>{{ $levelOption }}</option>
                @endforeach
            </select>
        </label>

        <label class="field">
            <span>Hours</span>
            <input type="number" name="hours" min="1" value="{{ old('hours', $course['hours'] ?? '') }}" placeholder="20" required>
        </label>
    </div>

    <div class="field">
        <span>Image</span>
        <div class="image-pick">
            @foreach ($courseImages as $imgFile)
                <label>
                    <input type="radio" name="image" value="{{ $imgFile }}" @checked(old('image', $course['image'] ?? $courseImages[0]) === $imgFile)>
                    <img src="{{ asset('images/' . $imgFile) }}" alt="{{ $imgFile }}">
                </label>
            @endforeach
        </div>
    </div>

    <label class="field">
        <span>…or upload your own image (optional)</span>
        <input type="file" name="upload" accept=".jpg,.jpeg,.png,.webp">
    </label>

    <div class="row">
        <label class="check">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $course['is_published'] ?? true))>
            Publish course immediately
        </label>
    </div>

    <button class="btn btn-primary btn-block" type="submit">{{ $submitLabel }}</button>
</form>

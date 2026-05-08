<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <label>Name <input type="text" name="name" value="{{ old('name', $department?->name) }}" required></label>
    <label>Code <input type="text" name="code" value="{{ old('code', $department?->code) }}" required></label>
    <label>Description <textarea name="description">{{ old('description', $department?->description) }}</textarea></label>
    <button type="submit">Save Department</button>
</form>

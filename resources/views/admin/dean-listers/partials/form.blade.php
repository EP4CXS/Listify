<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <label>Student Name <input type="text" name="student_name" value="{{ old('student_name', $deanLister?->student_name) }}" required></label>
    <label>Email <input type="email" name="email" value="{{ old('email', $deanLister?->email) }}"></label>
    <label>Department
        <select name="department_id" required>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected(old('department_id', $deanLister?->department_id) == $department->id)>{{ $department->name }}</option>
            @endforeach
        </select>
    </label>
    <label>Course <input type="text" name="course" value="{{ old('course', $deanLister?->course) }}" required></label>
    <label>Year Level <input type="text" name="year_level" value="{{ old('year_level', $deanLister?->year_level) }}" required></label>
    <label>Semester <input type="text" name="semester" value="{{ old('semester', $deanLister?->semester) }}" required></label>
    <label>School Year <input type="text" name="school_year" value="{{ old('school_year', $deanLister?->school_year) }}" required></label>
    <label>GPA <input type="number" step="0.01" min="1" max="5" name="gpa" value="{{ old('gpa', $deanLister?->gpa) }}"></label>
    <label>Remarks <input type="text" name="remarks" value="{{ old('remarks', $deanLister?->remarks) }}"></label>
    <label>Status
        <select name="status">
            @foreach (['draft', 'published', 'archived'] as $status)
                <option value="{{ $status }}" @selected(old('status', $deanLister?->status ?? 'draft') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </label>
    <label>Image <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"></label>
    <button type="submit">Save</button>
</form>

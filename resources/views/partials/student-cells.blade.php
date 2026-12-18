<td>
    <div class="cell-name">{{ $student->user->name }}</div>
    <div class="cell-sub">{{ $student->student_code }}</div>
</td>
<td>{{ $student->faculty?->name ?? '—' }}</td>
<td>{{ $student->department?->name ?? '—' }}</td>
<td>Year {{ $student->year }}</td>
<td>{{ $student->class_name ?? '—' }}</td>

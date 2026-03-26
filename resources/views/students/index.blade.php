@extends('layout.main')

@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap');
  * { font-family: 'Nunito', sans-serif; }
  .page-wrapper { padding: 32px; }
  .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
  .page-header h2 { font-size: 1.6rem; font-weight: 800; color: #1a2e44; margin: 0; }
  .page-header p { font-size: 0.875rem; color: #90a4ae; font-weight: 600; margin: 4px 0 0; }
  .btn-add { background: linear-gradient(135deg, #26c6da, #42a5f5); color: white; border: none; border-radius: 12px; padding: 12px 28px; font-weight: 700; font-size: 0.95rem; text-decoration: none; display: inline-block; box-shadow: 0 6px 20px rgba(38,198,218,0.35); transition: all 0.25s ease; }
  .btn-add:hover { transform: translateY(-2px); color: white; }
  .card-table { background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.07); overflow: hidden; }
  .card-table table { width: 100%; border-collapse: collapse; }
  .card-table thead { background: linear-gradient(135deg, #f0f9ff, #e8f5e9); }
  .card-table thead th { padding: 16px 24px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.8px; color: #546e7a; text-align: left; border-bottom: 2px solid #f0f4f8; }
  .card-table tbody tr { border-bottom: 1px solid #f5f7fb; transition: background 0.2s; }
  .card-table tbody tr:last-child { border-bottom: none; }
  .card-table tbody tr:hover { background: #f8fbff; }
  .card-table tbody td { padding: 16px 24px; font-size: 0.95rem; font-weight: 600; color: #1a2e44; vertical-align: middle; }
  .student-avatar { width: 36px; height: 36px; background: linear-gradient(135deg, #26c6da, #42a5f5); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 0.85rem; flex-shrink: 0; }
  .badge { border-radius: 8px; padding: 4px 12px; font-size: 0.78rem; font-weight: 700; display: inline-block; }
  .badge-school { background: #e3f2fd; color: #c01584; }
  .badge-sector { background: #f3e5f5; color: #6a1b9a; }
  .badge-age { background: #fff8e1; color: #e65100; }
  .action-btn { border: none; border-radius: 8px; padding: 7px 16px; font-weight: 700; font-size: 0.8rem; cursor: pointer; text-decoration: none; display: inline-block; transition: all 0.2s; margin-right: 6px; }
  .btn-edit { background: #e8f4fd; color: #c01570; }
  .btn-edit:hover { background: #1565c0; color: white; }
  .btn-delete { background: #fdecea; color: #c62828; }
  .btn-delete:hover { background: #c62828; color: white; }
  .empty-state { text-align: center; padding: 64px 24px; color: #90a4ae; font-weight: 600; }

  /* Pagination */
  .pagination-wrapper { padding: 20px 24px; display: flex; justify-content: center; align-items: center; border-top: 1px solid #f5f7fb; }
  nav[role="navigation"] { display: flex; justify-content: center; width: 100%; }
  .pagination { display: flex; gap: 6px; list-style: none; padding: 0; margin: 0; }
  .pagination span, .pagination a { border-radius: 8px; padding: 8px 14px; font-weight: 700; font-size: 0.85rem; color: #42a5f5; border: 2px solid #e3f2fd; text-decoration: none; display: inline-block; transition: all 0.2s; }
  .pagination a:hover { background: linear-gradient(135deg, #26c6da, #42a5f5); color: white; border-color: transparent; }
  .pagination span[aria-current="page"] span { background: linear-gradient(135deg, #26c6da, #42a5f5); color: white; border-radius: 8px; padding: 8px 14px; font-weight: 700; font-size: 0.85rem; border: none; display: inline-block; }
  .pagination span.disabled { color: #b0bec5; border-color: #f0f4f8; }
</style>

<div class="page-wrapper">

  @if(session('success'))
    <div style="background:#e8f5e9; color:#2e7d32; border-radius:12px; padding:14px 20px; font-weight:700; font-size:0.9rem; margin-bottom:20px;">
      ✓ &nbsp;{{ session('success') }}
    </div>
  @endif

  <div class="page-header">
    <div>
      <h2>Liste des Étudiants</h2>
      <p>{{ $students->firstItem() }} - {{ $students->lastItem() }} sur {{ $students->total() }} étudiant(s)</p>
    </div>
    <a href="/students/create" class="btn-add">+ Ajouter un étudiant</a>
  </div>

  <div class="card-table">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Étudiant</th>
          <th>Âge</th>
          <th>École</th>
          <th>Filière</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($students as $student)
          <tr>
            <td style="color:#b0bec5;font-size:0.85rem;">{{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}</td>
            <td>
              <div style="display:flex;align-items:center;gap:12px;">
                @if($student->img_field)<img src="{{ asset("storage/" . $student->img_field) }}" alt="avatar" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">@else<div class="student-avatar">{{ strtoupper(substr($student->firstName, 0, 1) . substr($student->lastName, 0, 1)) }}</div>@endif
                <span>{{ $student->firstName }} {{ $student->lastName }}</span>
              </div>
            </td>
            <td><span class="badge badge-age">{{ $student->age }} ans</span></td>
            <td><span class="badge badge-school">{{ $student->school->name }}</span></td>
            <td><span class="badge badge-sector">{{ $student->sector->name }}</span></td>
            <td>
              <a href="{{route('students.edit', ['student'=>$student->id])}}" class="action-btn btn-edit">Modifier</a>
              <form action="/students/{{ $student->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-btn btn-delete" onclick="return confirm('Supprimer cet étudiant ?')">Supprimer</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="6"><div class="empty-state">Aucun étudiant enregistré.</div></td></tr>
        @endforelse
      </tbody>
    </table>

    <div class="pagination-wrapper">
      {{ $students->links() }}
    </div>

  </div>

</div>

@endsection
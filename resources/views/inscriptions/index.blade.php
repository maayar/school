@extends('layout.main')

@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap');
  * { font-family: 'Nunito', sans-serif; }
  .page-wrapper { padding: 32px; }
  .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
  .page-header h2 { font-size: 1.6rem; font-weight: 800; color: #1a2e44; margin: 0; }
  .page-header p { font-size: 0.875rem; color: #90a4ae; font-weight: 600; margin: 4px 0 0; }
  .btn-back { background: #e8f0fe; color: #42a5f5; border: none; border-radius: 12px; padding: 12px 28px; font-weight: 700; font-size: 0.95rem; text-decoration: none; display: inline-block; transition: all 0.25s ease; }
  .btn-back:hover { background: #42a5f5; color: white; }
  .card-table { background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.07); overflow: hidden; margin-bottom: 28px; }
  .card-table table { width: 100%; border-collapse: collapse; }
  .card-table thead { background: linear-gradient(135deg, #f0f9ff, #e8f5e9); }
  .card-table thead th { padding: 16px 24px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.8px; color: #546e7a; text-align: left; border-bottom: 2px solid #f0f4f8; }
  .card-table tbody tr { border-bottom: 1px solid #f5f7fb; transition: background 0.2s; }
  .card-table tbody tr:last-child { border-bottom: none; }
  .card-table tbody tr:hover { background: #f8fbff; }
  .card-table tbody td { padding: 16px 24px; font-size: 0.95rem; font-weight: 600; color: #1a2e44; vertical-align: middle; }
  .badge { border-radius: 8px; padding: 4px 12px; font-size: 0.78rem; font-weight: 700; display: inline-block; }
  .badge-note { background: #e8f5e9; color: #2e7d32; }
  .badge-fail { background: #fdecea; color: #c62828; }
  .badge-mention { background: #e3f2fd; color: #1565c0; }
  .action-btn { border: none; border-radius: 8px; padding: 7px 16px; font-weight: 700; font-size: 0.8rem; cursor: pointer; text-decoration: none; display: inline-block; transition: all 0.2s; margin-right: 6px; }
  .btn-delete { background: #fdecea; color: #c62828; }
  .btn-delete:hover { background: #c62828; color: white; }
  .btn-update { background: #e8f4fd; color: #1565c0; }
  .btn-update:hover { background: #1565c0; color: white; }
  .empty-state { text-align: center; padding: 64px 24px; color: #90a4ae; font-weight: 600; }
  .enroll-card { background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.07); padding: 32px; }
  .enroll-card h3 { font-size: 1.2rem; font-weight: 800; color: #1a2e44; margin-bottom: 16px; }
  .btn-submit { background: linear-gradient(135deg, #26c6da, #42a5f5); color: white; border: none; border-radius: 12px; padding: 12px 28px; font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: all 0.25s ease; box-shadow: 0 6px 20px rgba(38,198,218,0.35); }
  .btn-submit:hover { transform: translateY(-2px); }
  .note-input { width: 70px; border: 2px solid #e8f0fe; border-radius: 8px; padding: 6px 10px; font-weight: 600; text-align: center; }
  .note-input:focus { border-color: #42a5f5; outline: none; }
  .module-checkbox { margin-right: 8px; }
  .module-list { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
  .module-item { background: #f8fbff; border: 2px solid #e8f0fe; border-radius: 12px; padding: 10px 18px; display: flex; align-items: center; font-weight: 600; font-size: 0.9rem; transition: all 0.2s; }
  .module-item:has(input:checked) { border-color: #42a5f5; background: #e3f2fd; }
</style>

<div class="page-wrapper">

  @if(session('success'))
    <div style="background:#e8f5e9; color:#2e7d32; border-radius:12px; padding:14px 20px; font-weight:700; font-size:0.9rem; margin-bottom:20px;">
      {{ session('success') }}
    </div>
  @endif

  <div class="page-header">
    <div>
      <h2>Modules de {{ $student->firstName }} {{ $student->lastName }}</h2>
      <p>Gestion des inscriptions aux modules</p>
    </div>
    <a href="{{ route('students.index') }}" class="btn-back">Retour aux étudiants</a>
  </div>

  {{-- Enrolled modules --}}
  <div class="card-table">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Module</th>
          <th>Code</th>
          <th>Date d'inscription</th>
          <th>Note</th>
          <th>Mention</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($modules as $module)
          <tr>
            <td style="color:#b0bec5;font-size:0.85rem;">{{ $loop->iteration }}</td>
            <td>{{ $module->title }}</td>
            <td>{{ $module->code }}</td>
            <td>{{ $module->pivot->date_inscription }}</td>
            <td>
              @if($module->pivot->note !== null)
                <span class="badge {{ $module->pivot->note >= 10 ? 'badge-note' : 'badge-fail' }}">
                  {{ $module->pivot->note }}/20
                </span>
              @else
                <span style="color:#b0bec5;">--</span>
              @endif
            </td>
            <td>
              @if($module->pivot->note !== null)
                <span class="badge badge-mention">
                  @if($module->pivot->note >= 16) Excellent
                  @elseif($module->pivot->note >= 14) Very Good
                  @elseif($module->pivot->note >= 12) Good
                  @elseif($module->pivot->note >= 10) Pass
                  @else Fail
                  @endif
                </span>
              @endif
            </td>
            <td>
              {{-- Update note --}}
              <form action="{{ route('inscriptions.updateNote', [$student->id, $module->id]) }}" method="POST" style="display:inline;">
                @csrf
                @method('PATCH')
                <input type="number" name="note" class="note-input" min="0" max="20" step="0.25"
                  value="{{ $module->pivot->note }}" placeholder="Note">
                <button type="submit" class="action-btn btn-update">Noter</button>
              </form>

              {{-- Unenroll --}}
              <form action="{{ route('inscriptions.destroy', [$student->id, $module->id]) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-btn btn-delete" onclick="return confirm('Désinscrire de ce module ?')">Retirer</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7"><div class="empty-state">Aucun module inscrit.</div></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Enroll in new modules --}}
  @php
    $enrolledIds = $modules->pluck('id')->toArray();
    $availableModules = $tousModules->whereNotIn('id', $enrolledIds);
  @endphp

  @if($availableModules->count() > 0)
  <div class="enroll-card">
    <h3>Inscrire à de nouveaux modules</h3>
    <form action="{{ route('inscriptions.store', [$student->id, $availableModules->first()->id]) }}" method="POST">
      @csrf
      <div class="module-list">
        @foreach($availableModules as $mod)
          <label class="module-item">
            <input type="checkbox" name="module_ids[]" value="{{ $mod->id }}" class="module-checkbox">
            {{ $mod->title }} ({{ $mod->code }})
          </label>
        @endforeach
      </div>
      @error('module_ids') <p style="color:#ef5350; font-size:0.8rem; font-weight:600;">{{ $message }}</p> @enderror
      <button type="submit" class="btn-submit">Inscrire aux modules</button>
    </form>
  </div>
  @endif

</div>

@endsection

@extends('layout.main')

@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap');
  * { font-family: 'Nunito', sans-serif; }
  .page-wrapper { padding: 32px; }
  .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
  .page-header h2 { font-size: 1.6rem; font-weight: 800; color: #441a35; margin: 0; }
  .page-header p  { font-size: 0.875rem; color: #90a4ae; font-weight: 600; margin: 4px 0 0; }
  .btn-add { background: linear-gradient(135deg, #da268c, #f542bc); color: white; border: none; border-radius: 12px; padding: 12px 28px; font-weight: 700; font-size: 0.95rem; text-decoration: none; display: inline-block; box-shadow: 0 6px 20px rgba(38,198,218,0.35); transition: all 0.25s ease; }
  .btn-add:hover { transform: translateY(-2px); color: white; }
  .card-table { background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.07); overflow: hidden; }
  .card-table table { width: 100%; border-collapse: collapse; }
  .card-table thead { background: linear-gradient(135deg, #f0f9ff, #e8f5e9); }
  .card-table thead th { padding: 16px 24px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.8px; color: #7a546e; text-align: left; border-bottom: 2px solid #f0f4f8; }
  .card-table tbody tr { border-bottom: 1px solid #f5f7fb; transition: background 0.2s; }
  .card-table tbody tr:last-child { border-bottom: none; }
  .card-table tbody tr:hover { background: #f8fbff; }
  .card-table tbody td { padding: 16px 24px; font-size: 0.95rem; font-weight: 600; color: #1a2e44; vertical-align: middle; }
  .sector-avatar { width: 36px; height: 36px; background: linear-gradient(135deg, #ab47bc, #7e57c2); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 0.85rem; }
  .action-btn { border: none; border-radius: 8px; padding: 7px 16px; font-weight: 700; font-size: 0.8rem; cursor: pointer; text-decoration: none; display: inline-block; transition: all 0.2s; margin-right: 6px; }
  .btn-edit { background: #e8f4fd; color: #c01584; }
  .btn-edit:hover { background: #c01568; color: white; }
  .btn-delete { background: #fdecea; color: #c62828; }
  .btn-delete:hover { background: #c62828; color: white; }
  .empty-state { text-align: center; padding: 64px 24px; color: #90a4ae; font-weight: 600; }
</style>

<div class="page-wrapper">

  <div class="page-header">
    <div>
      <h2>Liste des Filières</h2>
      <p>{{ $sectors->count() }} filière(s) enregistrée(s)</p>
    </div>
    <a href="/sectors/create" class="btn-add">+ Ajouter une filière</a>
  </div>

  @if(session('success'))
    <div style="background:#e8f5e9;color:#2e7d32;border-radius:12px;padding:14px 20px;font-weight:700;font-size:0.9rem;margin-bottom:20px;">
      ✓ &nbsp;{{ session('success') }}
    </div>
  @endif

  <div class="card-table">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nom de la filière</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($sectors as $sector)
          <tr>
            <td style="color:#b0bec5;font-size:0.85rem;">{{ $loop->iteration }}</td>
            <td>
              <div style="display:flex;align-items:center;gap:12px;">
                <div class="sector-avatar">{{ strtoupper(substr($sector->name, 0, 2)) }}</div>
                <span>{{ $sector->name }}</span>
              </div>
            </td>
            <td>
              <a href="/sectors/{{ $sector->id }}/edit" class="action-btn btn-edit">Modifier</a>
              <form action="/sectors/{{ $sector->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-btn btn-delete" onclick="return confirm('Supprimer cette filière ?')">Supprimer</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="3"><div class="empty-state">Aucune filière enregistrée.</div></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
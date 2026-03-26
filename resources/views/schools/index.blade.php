@extends('layout.main')

@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap');

  .page-wrapper {
    padding: 32px;
    font-family: 'Nunito', sans-serif;
  }

  .page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 28px;
  }

  .page-header h2 {
    font-size: 1.6rem;
    font-weight: 800;
    color: #1a2e44;
    margin: 0;
    letter-spacing: -0.5px;
  }

  .page-header p {
    font-size: 0.875rem;
    color: #90a4ae;
    font-weight: 600;
    margin: 4px 0 0;
  }

  .btn-add {
    background: linear-gradient(135deg, #da267a, #f542ad);
    color: white;
    border: none;
    border-radius: 12px;
    padding: 12px 28px;
    font-family: 'Nunito', sans-serif;
    font-weight: 700;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.25s ease;
    box-shadow: 0 6px 20px rgba(218, 38, 146, 0.35);
    display: inline-block;
  }

  .btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(218, 38, 167, 0.45);
    color: white;
  }

  .card-table {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.07);
    overflow: hidden;
  }

  .card-table table {
    width: 100%;
    border-collapse: collapse;
    font-family: 'Nunito', sans-serif;
  }

  .card-table thead {
    background: linear-gradient(135deg, #f0f9ff, #e8f5e9);
  }

  .card-table thead th {
    padding: 16px 24px;
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #7a546b;
    text-align: left;
    border-bottom: 2px solid #f0f4f8;
  }

  .card-table tbody tr {
    border-bottom: 1px solid #f5f7fb;
    transition: background 0.2s ease;
  }

  .card-table tbody tr:last-child {
    border-bottom: none;
  }

  .card-table tbody tr:hover {
    background: #f8fbff;
  }

  .card-table tbody td {
    padding: 16px 24px;
    font-size: 0.95rem;
    font-weight: 600;
    color: #441a35;
    vertical-align: middle;
  }

  .badge-max {
    background: #e8f5e9;
    color: #7d2e68;
    border-radius: 8px;
    padding: 4px 14px;
    font-size: 0.82rem;
    font-weight: 700;
    display: inline-block;
  }

  .school-name {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .school-avatar {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #da26a1, #f542ce);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 800;
    font-size: 0.85rem;
    flex-shrink: 0;
  }

  .action-btn {
    border: none;
    border-radius: 8px;
    padding: 7px 16px;
    font-family: 'Nunito', sans-serif;
    font-weight: 700;
    font-size: 0.8rem;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: all 0.2s ease;
    margin-right: 6px;
  }

  .btn-edit {
    background: #e8f4fd;
    color: #c01570;
  }

  .btn-edit:hover {
    background: #c0157397;
    color: white;
  }

  .btn-delete {
    background: #fdecea;
    color: #c62828;
  }

  .btn-delete:hover {
    background: #c62828;
    color: white;
  }

  .empty-state {
    text-align: center;
    padding: 64px 24px;
    color: #90a4ae;
  }

  .empty-state svg {
    width: 56px;
    height: 56px;
    margin-bottom: 16px;
    opacity: 0.4;
  }

  .empty-state p {
    font-size: 1rem;
    font-weight: 600;
    margin: 0;
  }

  @keyframes fadeSlideIn {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .card-table {
    animation: fadeSlideIn 0.4s ease both;
  }
</style>

<div class="page-wrapper">

  {{-- Header --}}
  <div class="page-header">
    <a href="/schools/create" class="btn-add">+ Ajouter une école</a>
  </div>

  {{-- Success message --}}
  @if(session('success'))
    <div style="background:#e8f5e9; color:#2e7d32; border-radius:12px; padding:14px 20px; font-weight:700; font-size:0.9rem; margin-bottom:20px;">
      ✓ &nbsp;{{ session('success') }}
    </div>
  @endif

  {{-- Table --}}
  <div class="card-table">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nom de l'école</th>
          <th>Capacité max</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($schools as $school)
          <tr>
            <td style="color:#b0bec5; font-size:0.85rem;">{{ $loop->iteration }}</td>
            <td>
              <div class="school-name">
                <div class="school-avatar">{{ strtoupper(substr($school->name, 0, 2)) }}</div>
                <span>{{ $school->name }}</span>
              </div>
            </td>
            <td><span class="badge-max">{{ $school->max }} places</span></td>
            <td>
              <a href="/schools/{{ $school->id }}/edit" class="action-btn btn-edit">Modifier</a>
              <form action="/schools/{{ $school->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-btn btn-delete"
                  onclick="return confirm('Supprimer cette école ?')">
                  Supprimer
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4">
              <div class="empty-state">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                  <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/>
                  <path d="M5 13.18v4L12 21l7-3.82v-4"/>
                </svg>
                <p>Aucune école enregistrée pour le moment.</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>

@endsection
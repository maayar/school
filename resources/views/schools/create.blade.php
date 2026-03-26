@extends('layout.main')

@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap');

  .form-wrapper {
    min-height: calc(100vh - 120px);
    background: linear-gradient(135deg, #fae0f8 0%, #f5e8f2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 24px;
    font-family: 'Nunito', sans-serif;
  }

  .form-card {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    padding: 48px 48px 40px;
    width: 100%;
    position: relative;
    overflow: hidden;
    animation: fadeSlideIn 0.4s ease both;
  }

  .form-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 5px;
    background: linear-gradient(90deg, #ffc4f1, #e6c4e6, #bb669c);
  }

  .form-card h2 {
    font-size: 1.6rem;
    font-weight: 800;
    color: #1a2e44;
    margin-bottom: 4px;
    letter-spacing: -0.5px;
  }

  .subtitle {
    font-size: 0.875rem;
    color: #90a4ae;
    margin-bottom: 36px;
    font-weight: 600;
  }

  .form-label {
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #546e7a;
    margin-bottom: 8px;
    display: block;
  }

  .form-control {
    width: 100%;
    border: 2px solid #e8f0fe;
    border-radius: 12px;
    padding: 14px 18px;
    font-family: 'Nunito', sans-serif;
    font-size: 1rem;
    font-weight: 600;
    color: #441a37;
    background: #f8fbff;
    transition: all 0.25s ease;
    box-sizing: border-box;
  }

  .form-control:focus {
    border-color: #b16ea5;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(66, 165, 245, 0.12);
    outline: none;
  }

  .form-control::placeholder {
    color: #b0bec5;
    font-weight: 500;
  }

  .input-wrap {
    margin-bottom: 28px;
  }

  .error-msg {
    color: #ef5350;
    font-size: 0.8rem;
    font-weight: 600;
    margin-top: 6px;
  }

  .divider {
    height: 1px;
    background: #f0f4f8;
    margin: 32px 0;
  }

  .btn-submit {
    background: linear-gradient(135deg, #26c6da, #42a5f5);
    color: white;
    border: none;
    border-radius: 12px;
    padding: 14px 40px;
    font-family: 'Nunito', sans-serif;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 6px 20px rgba(218, 38, 176, 0.35);
  }

  .btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(168, 32, 152, 0.45);
    color: white;
  }

  .btn-cancel {
    border: 2px solid #e8f0fe;
    color: #90a4ae;
    border-radius: 12px;
    padding: 12px 32px;
    font-family: 'Nunito', sans-serif;
    font-weight: 700;
    font-size: 1rem;
    background: transparent;
    text-decoration: none;
    transition: all 0.25s ease;
    display: inline-block;
  }

  .btn-cancel:hover {
    border-color: #ef5350;
    color: #ef5350;
    background: #fff8f8;
  }

  .actions {
    display: flex;
    gap: 12px;
    align-items: center;
  }

  @keyframes fadeSlideIn {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
  }
</style>

<div class="form-wrapper">
  <div class="form-card">

    <h2>Ajouter Une École</h2>
    <p class="subtitle">Remplissez les informations de l'établissement</p>

    <div class="divider"></div>

    <form action="/schools" method="POST">
      @csrf

      <div class="row">

        <div class="col-md-6 input-wrap">
          <label for="name" class="form-label">Nom de l'école</label>
          <input
            type="text"
            id="name"
            name="name"
            class="form-control"
            placeholder="Ex: ISTA Benguerir"
            value="{{ old('name') }}"
            required
          >
          @error('name')
            <p class="error-msg">{{ $message }}</p>
          @enderror
        </div>

        <div class="col-md-6 input-wrap">
          <label for="max" class="form-label">Capacité maximale</label>
          <input
            type="number"
            id="max"
            name="max"
            class="form-control"
            placeholder="Ex: 700"
            value="{{ old('max') }}"
            min="1"
            required
          >
          @error('max')
            <p class="error-msg">{{ $message }}</p>
          @enderror
        </div>

      </div>

      <div class="divider"></div>

      <div class="actions">
        <button type="submit" class="btn-submit">Enregistrer</button>
        <a href="/schools" class="btn-cancel">Annuler</a>
      </div>

    </form>
  </div>
</div>

@endsection
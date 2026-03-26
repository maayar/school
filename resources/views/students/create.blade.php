@extends('layout.main')

@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap');
  .form-wrapper { padding: 32px; font-family: 'Nunito', sans-serif; }
  .form-card { background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.07); padding: 48px; width: 100%; position: relative; overflow: hidden; }
  .form-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #da26aa, #f542cb, #bb6697); }
  .form-card h2 { font-size: 1.6rem; font-weight: 800; color: #441a40; margin-bottom: 4px; }
  .subtitle { font-size: 0.875rem; color: #90a4ae; font-weight: 600; margin-bottom: 32px; }
  .divider { height: 1px; background: #f0f4f8; margin: 28px 0; }
  .form-label { font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #546e7a; margin-bottom: 8px; display: block; }
  .form-control { width: 100%; border: 2px solid #e8f0fe; border-radius: 12px; padding: 14px 18px; font-family: 'Nunito', sans-serif; font-size: 1rem; font-weight: 600; color: #441a35; background: #f8fbff; transition: all 0.25s ease; box-sizing: border-box; }
  .form-control:focus { border-color: #f542ef; background: #fff; box-shadow: 0 0 0 4px rgba(66,165,245,0.12); outline: none; }
  .form-control::placeholder { color: #b0bec5; font-weight: 500; }
  select.form-control { appearance: none; cursor: pointer; }
  .input-wrap { margin-bottom: 24px; }
  .error-msg { color: #ef5350; font-size: 0.8rem; font-weight: 600; margin-top: 6px; }
  .btn-submit { background: linear-gradient(135deg, #da269b, #f542ce); color: white; border: none; border-radius: 12px; padding: 14px 40px; font-family: 'Nunito', sans-serif; font-weight: 700; font-size: 1rem; cursor: pointer; transition: all 0.25s ease; box-shadow: 0 6px 20px rgba(218, 38, 140, 0.35); }
  .btn-submit:hover { transform: translateY(-2px); color: white; }
  .btn-cancel { border: 2px solid #e8f0fe; color: #90a4ae; border-radius: 12px; padding: 12px 32px; font-family: 'Nunito', sans-serif; font-weight: 700; font-size: 1rem; background: transparent; text-decoration: none; display: inline-block; transition: all 0.25s ease; }
  .btn-cancel:hover { border-color: #ef5350; color: #ef5350; background: #fff8f8; }
  .actions { display: flex; gap: 12px; align-items: center; }
</style>

    @if($errors->any())
  <div style="background:#fdecea; border-radius:12px; padding:14px 20px; margin-bottom:24px;">
    <ul style="margin:0; padding-left:20px; color:#c62828; font-weight:700; font-size:0.875rem;">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
<div class="form-wrapper">
  <div class="form-card">

    <h2>Ajouter un Étudiant</h2>
    <p class="subtitle">Remplissez les informations de l'étudiant</p>

    <div class="divider"></div>

    <form action="{{route('students.store')}}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="row">

        <div class="col-md-6 input-wrap">
          <label for="img_field" class="form-label">Upload image for student</label>
          <input type="file" id="img_field" name="img_field" class="form-control" placeholder="Upload image for student" accept="image/*">
          @error('img_field') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <div class="col-md-6 input-wrap">
          <label for="firstName" class="form-label">Prénom</label>
          <input type="text" id="firstName" name="firstName" class="form-control" placeholder="Ex: Ahmed" value="{{ old('firstName') }}" required>
          @error('firstName') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <div class="col-md-6 input-wrap">
          <label for="lastName" class="form-label">Nom</label>
          <input type="text" id="lastName" name="lastName" class="form-control" placeholder="Ex: Benali" value="{{ old('lastName') }}" required>
          @error('lastName') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <div class="col-md-4 input-wrap">
          <label for="age" class="form-label">Âge</label>
          <input type="number" id="age" name="age" class="form-control" placeholder="Ex: 20" value="{{ old('age') }}" min="1" required>
          @error('age') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <div class="col-md-4 input-wrap">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" class="form-control" placeholder="Ex: ahemad@gmail.com" value="{{ old('email') }}" min="1" required>
          @error('email') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <div class="col-md-4 input-wrap">
          <label for="numero_student" class="form-label">numero_student</label>
          <input type="text" id="numero_student" name="numero_student" class="form-control" placeholder="Ex:1000" value="{{ old('numero_student') }}"  required>
          @error('numero_student') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <div class="col-md-4 input-wrap">
          <label for="school_id" class="form-label">École</label>
          <select id="school_id" name="school_id" class="form-control" required>
            <option value="">-- Choisir une école --</option>
            @foreach($schools as $school)
              <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>
                {{ $school->name }}
              </option>
            @endforeach
          </select>
          @error('school_id') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <div class="col-md-4 input-wrap">
          <label for="sector_id" class="form-label">Filière</label>
          <select id="sector_id" name="sector_id" class="form-control" required>
            <option value="">-- Choisir une filière --</option>
            @foreach($sectors as $sector)
              <option value="{{ $sector->id }}" {{ old('sector_id') == $sector->id ? 'selected' : '' }}>
                {{ $sector->name }}
              </option>
            @endforeach
          </select>
          @error('sector_id') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

      </div>

      <div class="divider"></div>

      <div class="actions">
        <button type="submit" class="btn-submit">Enregistrer</button>
        <a href="/students" class="btn-cancel">Annuler</a>
      </div>
    </form>

  </div>
</div>

@endsection
@extends('admin.layouts.app')

@section('title', 'Tambah Berita')

@section('content')
<style>
  :root{
    --pri:#2563eb;
    --ok:#16a34a;
    --danger:#dc2626;
    --text:#0f172a;
    --muted:#64748b;
    --bg:#f8fafc;
    --card:#ffffff;
    --line:rgba(15,23,42,.12);
    --r:16px;
    --shadow:0 14px 40px rgba(2,6,23,.08);
  }
  .adm-wrap{padding:18px 18px 28px}
  .adm-container{max-width:980px;margin:0 auto}
  .adm-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin:6px 0 16px}
  .adm-title{margin:0;font-size:28px;letter-spacing:-.5px;font-weight:900;color:var(--text)}
  .adm-sub{margin:2px 0 0;color:var(--muted);font-weight:700;font-size:13px}
  .adm-card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow)}
  .adm-card-body{padding:18px}
  .grid{display:grid;grid-template-columns:1fr;gap:12px}
  .field{display:flex;flex-direction:column;gap:8px}
  .label{font-weight:900;color:var(--text);font-size:14px}
  .input,.textarea,.file{
    width:100%;
    border:1px solid rgba(15,23,42,.14);
    border-radius:14px;
    padding:12px 12px;
    outline:none;
    background:#fff;
    font-weight:700;
    transition:.2s;
  }
  .textarea{min-height:140px;resize:vertical;line-height:1.7}
  .input:focus,.textarea:focus,.file:focus{
    border-color:rgba(37,99,235,.55);
    box-shadow:0 0 0 4px rgba(37,99,235,.14);
  }
  .hint{font-size:12px;color:var(--muted);font-weight:700}
  .invalid{color:var(--danger);font-weight:800;font-size:12px;margin-top:2px}
  .btnrow{display:flex;flex-wrap:wrap;gap:10px;margin-top:6px}
  .btnx{
    display:inline-flex;align-items:center;justify-content:center;gap:10px;
    padding:10px 14px;border-radius:999px;border:1px solid transparent;
    font-weight:900;text-decoration:none;cursor:pointer;transition:.2s;
  }
  .btnx-primary{background:var(--pri);color:#fff}
  .btnx-primary:hover{transform:translateY(-1px);filter:brightness(.98)}
  .btnx-ghost{background:#fff;border-color:rgba(15,23,42,.14);color:var(--text)}
  .btnx-ghost:hover{transform:translateY(-1px);border-color:rgba(15,23,42,.22)}
  .preview{
    display:none;align-items:center;gap:12px;
    border:1px dashed rgba(15,23,42,.20);
    border-radius:14px;padding:12px;margin-top:10px;
    background:linear-gradient(135deg, rgba(37,99,235,.05), rgba(15,23,42,.02));
  }
  .preview img{width:150px;height:95px;object-fit:cover;border-radius:12px;border:1px solid rgba(15,23,42,.10)}
  .pname{font-weight:900;color:var(--text)}
  .pmeta{font-size:12px;color:var(--muted);font-weight:800}
</style>

<div class="adm-wrap">
  <div class="adm-container">

    <div class="adm-head">
      <div>
        <h1 class="adm-title">Tambah Berita</h1>
        <div class="adm-sub">Buat berita baru untuk tampil di halaman user.</div>
      </div>
      <a href="{{ route('admin.berita.index') }}" class="btnx btnx-ghost">← Kembali</a>
    </div>

    <div class="adm-card">
      <div class="adm-card-body">
        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" id="formBerita">
          @csrf

          <div class="grid">
            <div class="field">
              <label class="label" for="judul">Judul Berita</label>
              <input id="judul" type="text" name="judul"
                class="input"
                value="{{ old('judul') }}"
                placeholder="Contoh: Kunjungan kerja ke Siak...">
              @error('judul') <div class="invalid">{{ $message }}</div> @enderror
            </div>

            <div class="field">
              <label class="label" for="ringkas">Ringkasan</label>
              <textarea id="ringkas" name="ringkas" class="textarea"
                placeholder="Tulis ringkasan berita...">{{ old('ringkas') }}</textarea>
              <div class="hint">Saran: 1–3 paragraf singkat, jelas, dan padat.</div>
              @error('ringkas') <div class="invalid">{{ $message }}</div> @enderror
            </div>

            <div class="field">
              <label class="label" for="foto">Foto (opsional)</label>
              <input id="foto" type="file" name="foto" class="file" accept="image/*">
              <div class="hint">JPG/PNG. Ukuran ideal 1200×700.</div>

              <div class="preview" id="previewBox">
                <img id="previewImg" src="#" alt="Preview">
                <div>
                  <div class="pname">Preview Foto</div>
                  <div class="pmeta" id="previewName">-</div>
                </div>
              </div>
            </div>

            <div class="btnrow">
              <button type="submit" class="btnx btnx-primary">Simpan</button>
              <a href="{{ route('admin.berita.index') }}" class="btnx btnx-ghost">Batal</a>
            </div>
          </div>

        </form>
      </div>
    </div>

  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('foto');
  const box = document.getElementById('previewBox');
  const img = document.getElementById('previewImg');
  const name = document.getElementById('previewName');

  input?.addEventListener('change', () => {
    const file = input.files?.[0];
    if (!file) { box.style.display = 'none'; return; }
    img.src = URL.createObjectURL(file);
    name.textContent = file.name;
    box.style.display = 'flex';
  });
});
</script>
@endsection

@extends('admin.layouts.app')

@section('title', 'Galeri')

@section('content')
<style>
  :root{
    --pri:#2563eb; --warn:#f59e0b; --danger:#ef4444;
    --text:#0f172a; --muted:#64748b; --line:rgba(15,23,42,.12);
    --card:#fff; --r:16px; --shadow:0 14px 40px rgba(2,6,23,.08);
  }
  .adm-wrap{padding:18px 18px 28px}
  .adm-container{max-width:1180px;margin:0 auto}
  .adm-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin:6px 0 16px}
  .adm-title{margin:0;font-size:28px;letter-spacing:-.5px;font-weight:900;color:var(--text)}
  .adm-sub{margin:2px 0 0;color:var(--muted);font-weight:700;font-size:13px}

  .btnx{
    display:inline-flex;align-items:center;justify-content:center;
    padding:10px 14px;border-radius:999px;border:1px solid transparent;
    font-weight:900;text-decoration:none;cursor:pointer;transition:.2s;
  }
  .btnx-primary{background:var(--pri);color:#fff}
  .btnx-primary:hover{transform:translateY(-1px);filter:brightness(.98)}

  .alertx{border:1px solid rgba(34,197,94,.25);background:rgba(34,197,94,.08);padding:12px 14px;border-radius:14px;font-weight:900;margin-bottom:12px}

  .adm-card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow);overflow:hidden}
  .tablex{width:100%;border-collapse:separate;border-spacing:0}
  .tablex th,.tablex td{padding:14px 12px;border-bottom:1px solid rgba(15,23,42,.08);vertical-align:middle}
  .tablex th{font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.9px;font-weight:900;background:#f8fafc}

  .num{width:72px;text-align:center;color:var(--muted);font-weight:900}
  .title{font-weight:900;color:var(--text)}
  .desc{color:var(--muted);font-weight:700;font-size:13px;margin-top:3px;line-height:1.6}
  .thumb{width:120px;height:74px;object-fit:cover;border-radius:12px;border:1px solid rgba(15,23,42,.10)}
  .actions{width:170px;text-align:center}

  .abtn{
    display:inline-flex;align-items:center;justify-content:center;
    width:42px;height:42px;border-radius:12px;
    border:1px solid rgba(15,23,42,.14);background:#fff;cursor:pointer;
    font-weight:900;transition:.2s;text-decoration:none;
  }
  .abtn:hover{transform:translateY(-1px);border-color:rgba(15,23,42,.22)}
  .abtn-edit{color:#b45309}
  .abtn-del{color:#b91c1c}

  .empty{padding:26px;text-align:center;color:var(--muted);font-weight:800}

  @media(max-width:720px){
    .actions{width:140px}
    .thumb{width:96px;height:62px}
  }
</style>

<div class="adm-wrap">
  <div class="adm-container">

    <div class="adm-head">
      <div>
        <h1 class="adm-title">Galeri</h1>
        <div class="adm-sub">Kelola foto & dokumentasi kegiatan.</div>
      </div>
      <a href="{{ route('admin.galeri.create') }}" class="btnx btnx-primary">+ Tambah Galeri</a>
    </div>

    @if(session('success'))
      <div class="alertx">{{ session('success') }}</div>
    @endif

    <div class="adm-card">
      <div style="overflow:auto">
        <table class="tablex">
          <thead>
            <tr>
              <th class="num">No</th>
              <th>Judul</th>
              <th style="width:200px;text-align:center">Gambar</th>
              <th class="actions">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($galeris as $item)
              <tr>
                <td class="num">{{ $loop->iteration }}</td>

                <td>
                  <div class="title">{{ $item->judul }}</div>
                  <div class="desc">{{ \Str::limit(strip_tags($item->deskripsi ?? ''), 120) }}</div>
                </td>

                <td style="text-align:center">
                  <img class="thumb"
                       src="{{ asset('storage/'.$item->gambar) }}"
                       alt="{{ $item->judul }}"
                       onerror="this.onerror=null;this.src='{{ asset('foto/news-default.jpg') }}';">
                </td>

                <td class="actions">
                  <a href="{{ route('admin.galeri.edit', $item->id) }}" class="abtn abtn-edit" title="Edit">✎</a>

                  <form action="{{ route('admin.galeri.destroy', $item->id) }}"
                        method="POST"
                        style="display:inline"
                        onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="abtn abtn-del" title="Hapus">🗑</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="empty">Data galeri belum ada.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>
@endsection

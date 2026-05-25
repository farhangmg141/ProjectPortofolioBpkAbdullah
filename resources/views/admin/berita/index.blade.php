@extends('admin.layouts.app')

@section('title', 'Berita')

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
  .adm-card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow);overflow:hidden}
  .tablex{width:100%;border-collapse:separate;border-spacing:0}
  .tablex th,.tablex td{padding:14px 12px;border-bottom:1px solid rgba(15,23,42,.08);vertical-align:middle}
  .tablex th{font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.9px;font-weight:900;background:#f8fafc}
  .num{width:72px;text-align:center;color:var(--muted);font-weight:900}
  .thumb{width:120px;height:74px;object-fit:cover;border-radius:12px;border:1px solid rgba(15,23,42,.10)}
  .title{font-weight:900;color:var(--text)}
  .excerpt{color:var(--muted);font-weight:700;font-size:13px;margin-top:3px}
  .actions{width:190px;text-align:center}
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
  .alertx{border:1px solid rgba(34,197,94,.25);background:rgba(34,197,94,.08);padding:12px 14px;border-radius:14px;font-weight:900;margin-bottom:12px}
  @media(max-width:720px){
    .actions{width:140px}
    .thumb{width:96px;height:62px}
  }
</style>

<div class="adm-wrap">
  <div class="adm-container">

    <div class="adm-head">
      <div>
        <h1 class="adm-title">Manajemen Berita</h1>
        <div class="adm-sub">Kelola berita yang tampil di website.</div>
      </div>
      <a href="{{ route('admin.berita.create') }}" class="btnx btnx-primary">+ Tambah Berita</a>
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
              <th style="width:170px;text-align:center">Foto</th>
              <th style="width:160px;text-align:center">Aksi</th>
            </tr>
          </thead>

          <tbody>
          @forelse($berita as $item)
            <tr>
              <td class="num">{{ $loop->iteration }}</td>

              <td>
                <div class="title">{{ $item->judul }}</div>
                <div class="excerpt">{{ \Str::limit(strip_tags($item->ringkas ?? ''), 100) }}</div>
              </td>

              <td style="text-align:center">
                @if($item->foto)
                  <img class="thumb" src="{{ asset('storage/'.$item->foto) }}" alt="Foto">
                @else
                  <span style="color:var(--muted);font-weight:900">Tidak ada</span>
                @endif
              </td>

              <td class="actions">
                <a href="{{ route('admin.berita.edit', $item->id) }}" class="abtn abtn-edit" title="Edit">✎</a>

                <form action="{{ route('admin.berita.destroy',$item->id) }}" method="POST" class="d-inline" style="display:inline"
                      onsubmit="return confirm('Yakin hapus berita ini?')">
                  @csrf
                  @method('DELETE')
                  <button class="abtn abtn-del" type="submit" title="Hapus">🗑</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="empty">Belum ada data berita.</td>
            </tr>
          @endforelse
          </tbody>

        </table>
      </div>
    </div>

  </div>
</div>
@endsection

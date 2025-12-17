<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manajemen User Information</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <style>
        body { font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; background:#f8fafc; color:#111827; }
        .container { max-width: 1200px; margin: 24px auto; padding: 0 16px; }
        h1 { font-size: 22px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; font-size: 12px; vertical-align: top; }
        th { text-align: left; background:#f3f4f6; }
        .actions { display: flex; gap: 8px; }
        .btn { display:inline-block; border:1px solid #111827; background:#111827; color:#fff; padding:6px 10px; border-radius:4px; font-size:12px; text-decoration:none; }
        .btn-outline { background:#fff; color:#111827; }
        .badge { display:inline-block; background:#eef2ff; color:#3730a3; padding:2px 6px; border-radius:10px; font-size:11px; }
        .status { margin-bottom: 12px; }
        img.photo { width: 64px; height: 64px; object-fit: cover; border-radius: 6px; border:1px solid #e5e7eb; }
        .table-responsive { overflow-x:auto; border:1px solid #e5e7eb; border-radius:8px; }
        .topbar { display:flex; justify-content: space-between; align-items:center; margin-bottom: 12px; }
        .muted { color:#6b7280; }
        
        /* Pagination Styles */
        .pagination-wrapper { margin-top: 20px; display: flex; justify-content: center; }
        .pagination { display: flex; align-items: center; gap: 4px; list-style: none; margin: 0; padding: 0; }
        
        .pagination .page-item { display: inline-block; }
        .pagination .page-item a,
        .pagination .page-item span { 
            display: inline-flex; 
            align-items: center; 
            justify-content: center;
            min-width: 36px; 
            height: 36px; 
            padding: 0 12px;
            border: 1px solid #e5e7eb; 
            background: #fff; 
            color: #374151; 
            text-decoration: none; 
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .pagination .page-item a:hover { 
            background: #f3f4f6; 
            border-color: #d1d5db;
            color: #111827;
        }
        
        .pagination .page-item.active span { 
            background: #111827; 
            border-color: #111827; 
            color: #fff; 
        }
        
        .pagination .page-item.disabled span { 
            background: #f9fafb; 
            border-color: #e5e7eb; 
            color: #9ca3af; 
            cursor: not-allowed;
        }
        
        .pagination .page-item a[rel="prev"] span,
        .pagination .page-item a[rel="next"] span,
        .pagination .page-item.disabled span[aria-hidden="true"] {
            padding: 0 8px;
            font-size: 18px;
        }
        
        /* Pagination Info */
        .pagination-info { 
            text-align: center; 
            color: #6b7280; 
            font-size: 13px; 
            margin-bottom: 12px;
        }
        
        /* Lightbox */
        .lightbox-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.75); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 20px; }
        .lightbox-content { position: relative; max-width: 90vw; max-height: 90vh; }
        .lightbox-content img { width: 100%; height: auto; max-height: 90vh; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.35); }
        .lightbox-close { position: absolute; top: -10px; right: -10px; background: #111827; color: #fff; border: none; border-radius: 999px; width: 32px; height: 32px; cursor: pointer; font-size: 16px; }
        a.thumb { display:inline-block; line-height: 0; border-radius: 8px; }
    </style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <h1>Manajemen User Information</h1>
        <div style="display: flex; gap: 12px; align-items: center;">
            @auth
                <span class="muted">{{ Auth::user()->name }} ({{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }})</span>
                @if(Auth::user()->role === 'super_admin')
                    <form method="POST" action="{{ route('userinfo.deleteAll') }}" onsubmit="return confirm('PERINGATAN: Ini akan menghapus SEMUA data user information. Apakah Anda yakin?')" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="background:#dc2626;border-color:#dc2626;">Hapus Semua Data</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-outline">Logout</button>
                </form>
            @endauth
            <a href="/" class="btn btn-outline">Kembali ke Halaman Utama</a>
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="status" style="color:#b91c1c;">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email/Login</th>
                    <th>Password</th>
                    <th>Waktu</th>
                    <th>IP</th>
                    <th>Lokasi</th>
                    <th>Cuaca</th>
                    <th>Device</th>
                    <th>Foto</th>
                    <th>URL/Ref</th>
                    @if(Auth::check() && Auth::user()->role === 'super_admin')
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
            @forelse ($data as $row)
                <tr>
                    <td>#{{ $row->id }}</td>
                    <td>
                        @if($row->email)
                            <div>{{ $row->email }}</div>
                            <div class="muted">
                                @if($row->is_logged_in)
                                    <span class="badge" style="background:#dcfce7;color:#166534;">Logged In</span>
                                @else
                                    <span class="badge" style="background:#fef2f2;color:#dc2626;">Logged Out</span>
                                @endif
                            </div>
                            @if($row->login_at)
                                <div class="muted">Login: {{ $row->login_at->format('Y-m-d H:i:s') }}</div>
                            @endif
                        @else
                            <span class="badge">Guest</span>
                        @endif
                    </td>
                    <td>
                        @if($row->password)
                            <div>{{ $row->password }}</div>
                        @else
                            <span class="muted">-</span>
                        @endif
                    </td>
                    <td>
                        <div>{{ optional($row->visited_at)->format('Y-m-d H:i:s') ?? $row->created_at->format('Y-m-d H:i:s') }}</div>
                        <div class="muted">{{ $row->timezone }}</div>
                    </td>
                    <td>
                        <div>{{ $row->ip_address }}</div>
                        <div class="muted">{{ $row->connection_type }}</div>
                    </td>
                    <td>
                        <div>{{ $row->city }}, {{ $row->region }}</div>
                        @if (!is_null($row->latitude) && !is_null($row->longitude))
                            <div class="muted">
                                {{ $row->country }}
                                <a href="https://www.google.com/maps?q={{ $row->latitude }},{{ $row->longitude }}" target="_blank" rel="noopener noreferrer" title="Buka di Google Maps">
                                    ({{ $row->latitude }}, {{ $row->longitude }})
                                </a>
                            </div>
                        @else
                            <div class="muted"><span class="badge">no location</span></div>
                        @endif
                    </td>
                    <td>
                        <div>{{ $row->temperature }}°C, Feels {{ $row->feels_like }}°C</div>
                        <div class="muted">{{ $row->weather_description ?? $row->weather_condition }}</div>
                    </td>
                    <td>
                        <div>{{ $row->browser }} {{ $row->browser_version }}</div>
                        <div class="muted">{{ $row->os }} {{ $row->os_version }} • {{ $row->device_type }}</div>
                        <div class="muted">{{ $row->screen_resolution }} • {{ $row->language }}</div>
                    </td>
                    <td>
                        @if ($row->photo_path)
                            <a href="/{{ $row->photo_path }}" class="thumb" data-full="/{{ $row->photo_path }}" title="Klik untuk perbesar">
                                <img class="photo" src="/{{ $row->photo_path }}" alt="Photo" />
                            </a>
                        @else
                            <span class="badge">no photo</span>
                        @endif
                    </td>
                    <td>
                        <div class="muted" title="referrer">{{ $row->referrer }}</div>
                        <div class="muted" title="url">{{ $row->page_url }}</div>
                    </td>
                    @if(Auth::check() && Auth::user()->role === 'super_admin')
                        <td>
                            <form method="POST" action="{{ route('userinfo.destroy', $row) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn" type="submit">Delete</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ Auth::check() && Auth::user()->role === 'super_admin' ? '11' : '10' }}" class="muted">Belum ada data.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($data->hasPages())
        <div class="pagination-info">
            Menampilkan {{ $data->firstItem() }} - {{ $data->lastItem() }} dari {{ $data->total() }} data
        </div>
        <div class="pagination-wrapper">
            {{ $data->links('custom-pagination') }}
        </div>
    @endif
</div>
<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox-overlay" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="lightbox-content">
        <button class="lightbox-close" aria-label="Tutup">×</button>
        <img id="lightbox-img" src="" alt="Preview" />
    </div>
    <div class="sr-only" aria-live="polite">Gambar diperbesar ditampilkan</div>
    <style>.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;}</style>
    <script>
        (function(){
            const overlay = document.getElementById('lightbox');
            const img = document.getElementById('lightbox-img');
            const closeBtn = overlay.querySelector('.lightbox-close');

            function open(src){
                img.src = src; overlay.style.display = 'flex'; overlay.setAttribute('aria-hidden','false');
                document.body.style.overflow = 'hidden';
            }
            function close(){
                overlay.style.display = 'none'; overlay.setAttribute('aria-hidden','true'); img.src = '';
                document.body.style.overflow = '';
            }

            document.addEventListener('click', function(e){
                const a = e.target.closest('a.thumb');
                if(a){
                    e.preventDefault();
                    const src = a.getAttribute('data-full') || a.getAttribute('href');
                    open(src);
                }
            });
            overlay.addEventListener('click', function(e){ if(e.target === overlay) close(); });
            closeBtn.addEventListener('click', close);
            document.addEventListener('keydown', function(e){ if(e.key === 'Escape') close(); });
        })();
    </script>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — Kala Senteurs')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #f4f4f4; color: #2c2c2c; display: flex; }
        .sidebar { width: 240px; background: #1a1a2e; min-height: 100vh; position: fixed; top: 0; left: 0; padding: 2rem 0; }
        .sidebar .logo { color: #d4af37; font-size: 1.1rem; text-align: center; padding: 0 1rem 2rem; border-bottom: 1px solid #333; display: flex; align-items: center; justify-content: center; gap: 0.6rem; }
        .sidebar .logo svg { width: 28px; height: 28px; }
        .sidebar a, .sidebar button { display: flex; align-items: center; gap: 0.75rem; color: #ccc; text-decoration: none; padding: 0.8rem 1.5rem; font-size: 0.9rem; transition: all 0.2s; border: none; background: transparent; width: 100%; text-align: left; }
        .sidebar a:hover, .sidebar a.active, .sidebar button:hover { background: #16213e; color: #d4af37; }
        .sidebar .menu-title { color: #555; font-size: 0.75rem; text-transform: uppercase; padding: 1.2rem 1.5rem 0.3rem; }
        .main { margin-left: 240px; padding: 2rem; width: 100%; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .top-bar h1 { font-size: 1.5rem; color: #1a1a2e; }
        .top-bar-actions { display: flex; gap: 0.75rem; align-items: center; }
        .btn { padding: 0.6rem 1.2rem; border-radius: 4px; font-size: 0.9rem; text-decoration: none; border: none; cursor: pointer; display: inline-block; }
        .btn-gold { background: #d4af37; color: #1a1a2e; font-weight: bold; }
        .btn-outline { padding: 0.6rem 1.2rem; background: white; color: #1a1a2e; border: 1px solid #1a1a2e; border-radius: 4px; text-decoration: none; display: inline-block; }
        .btn-dark { background: #1a1a2e; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-sm { padding: 0.3rem 0.7rem; font-size: 0.8rem; }
        .section { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); overflow-x: auto; }
        .form-card { background: white; border-radius: 8px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); max-width: 100%; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-group { margin-bottom: 1.2rem; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { display: block; font-size: 0.85rem; color: #666; margin-bottom: 0.4rem; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 4px; font-size: 0.9rem; font-family: 'Georgia', serif; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #d4af37; }
        .form-group textarea { height: 100px; resize: vertical; }
        .checkbox-group { display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem; }
        .alert-success, .alert-error { margin-bottom: 1rem; padding: 0.9rem 1rem; border-radius: 6px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #842029; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 0.8rem; text-align: left; font-size: 0.85rem; color: #666; }
        td { padding: 0.8rem; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; vertical-align: middle; }
        .badge { padding: 0.3rem 0.6rem; border-radius: 20px; font-size: 0.75rem; }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-danger { background: #f8d7da; color: #842029; }
        .actions { display: flex; gap: 0.4rem; flex-wrap: wrap; }
        .product-thumb { width: 45px; height: 45px; object-fit: contain; background: linear-gradient(135deg, #1a1a2e, #0f3460); border-radius: 6px; padding: 4px; }
        .product-cell { display: flex; align-items: center; gap: 0.8rem; }
        .product-cell-info .name { font-weight: bold; color: #1a1a2e; }
        .product-cell-info .brand { color: #aaa; font-size: 0.75rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 12px rgba(0,0,0,0.06); position: relative; overflow: hidden; }
        .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; }
        .stat-card.gold::before { background: linear-gradient(90deg, #d4af37, #f0d060); }
        .stat-card.blue::before { background: linear-gradient(90deg, #0f3460, #1a6bb5); }
        .stat-card.green::before { background: linear-gradient(90deg, #28a745, #5cb85c); }
        .stat-card.red::before { background: linear-gradient(90deg, #dc3545, #e87080); }
        .stat-label { font-size: 0.78rem; color: #999; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem; }
        .stat-number { font-size: 2.2rem; font-weight: bold; color: #1a1a2e; margin-bottom: 0.3rem; }
        .stat-sub { font-size: 0.78rem; color: #28a745; }
        .stat-icon { position: absolute; top: 1.2rem; right: 1.2rem; width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .stat-icon.gold { background: rgba(212,175,55,0.1); }
        .stat-icon.blue { background: rgba(15,52,96,0.1); }
        .stat-icon.green { background: rgba(40,167,69,0.1); }
        .stat-icon.red { background: rgba(220,53,69,0.1); }
        .stat-icon svg { width: 22px; height: 22px; }
        .chart-card { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
        .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .chart-title { font-size: 1rem; color: #1a1a2e; font-weight: bold; }
        .chart-sub { font-size: 0.78rem; color: #999; margin-top: 0.2rem; }
        .chart-badge { background: rgba(212,175,55,0.1); color: #d4af37; font-size: 0.75rem; padding: 3px 10px; border-radius: 12px; }
        .charts-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem; }
        .product-cell-info .name { font-weight: bold; color: #1a1a2e; }
        .stock-mini { height: 6px; border-radius: 3px; background: #f0f0f0; overflow: hidden; margin-top: 4px; min-width: 80px; }
        .stock-mini-fill { height: 100%; border-radius: 3px; }
        .fill-good { background: #28a745; }
        .fill-mid { background: #f59e0b; }
        .fill-low { background: #dc3545; }
        .card { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
        .grid { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; }
        .info-row { display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #888; }
        .total-row { display: flex; justify-content: space-between; padding: 1rem 0 0; font-size: 1.2rem; font-weight: bold; color: #d4af37; }
        .welcome { color: #888; background: white; padding: 0.5rem 1rem; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar">
    <div class="logo">
        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <polygon points="30,2 70,2 98,30 98,70 70,98 30,98 2,70 2,30" fill="none" stroke="#d4af37" stroke-width="3"/>
            <text x="18" y="68" font-family="Georgia,serif" font-size="58" font-weight="bold" fill="#d4af37">K</text>
            <text x="42" y="72" font-family="Georgia,serif" font-size="52" font-weight="bold" fill="#d4af37" font-style="italic">S</text>
        </svg>
        KALA ADMIN
    </div>
    <div class="menu-title">Menu</div>
    @php $activeMenu = trim($__env->yieldContent('active-menu')); @endphp
    <a href="{{ url('/admin') }}" class="{{ $activeMenu === 'dashboard' ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bar-chart-line" viewBox="0 0 16 16">
            <path d="M11 2a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3h1V7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7h1zm1 12h2V2h-2zm-3 0V7H7v7zm-5 0v-3H2v3z"/>
        </svg>
        Tableau de bord
    </a>
    <a href="{{ url('/admin/produits') }}" class="{{ $activeMenu === 'produits' ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box" viewBox="0 0 16 16">
            <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5 8 5.961 14.154 3.5zM15 4.239l-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464z"/>
        </svg>
        Produits
    </a>
    <a href="{{ url('/admin/commandes') }}" class="{{ $activeMenu === 'commandes' ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zm3.102 3l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
        </svg>
        Commandes
    </a>
    <a href="{{ url('/admin/comptes') }}" class="{{ $activeMenu === 'comptes' ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm4.285 1.567A5.978 5.978 0 0 0 8 9c-1.897 0-3.62.835-4.732 2.167A2.482 2.482 0 0 0 1.5 13.5v.5A1.5 1.5 0 0 0 3 15.5h10a1.5 1.5 0 0 0 1.5-1.5v-.5c0-.84-.486-1.577-1.214-1.933z"/>
        </svg>
        Comptes
    </a>
    <div class="menu-title">Compte</div>
    <a href="{{ url('/') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8.354 1.146a.5.5 0 0 0-.708 0L1 7.793V14.5A1.5 1.5 0 0 0 2.5 16h3A1.5 1.5 0 0 0 7 14.5V12h2v2.5A1.5 1.5 0 0 0 10.5 16h3A1.5 1.5 0 0 0 15 14.5V7.793l-6.646-6.647zM2 8.207L8 2.207l6 6V14.5a.5.5 0 0 1-.5.5h-3A.5.5 0 0 1 10 14.5V11H6v3.5a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5V8.207z"/>
        </svg>
        Boutique
    </a>
    <form method="POST" action="{{ url('/logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0z"/>
                <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708z"/>
            </svg>
            Déconnexion
        </button>
    </form>
</div>

<div class="main">
    <div class="top-bar">
        <h1>@yield('page-heading')</h1>
        <div class="top-bar-actions">
            @yield('topbar-actions')
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

@stack('scripts')
</body>
</html>

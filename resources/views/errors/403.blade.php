<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accès refusé — Kala Senteurs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #1a1a2e; color: white; display: flex; align-items: center; justify-content: center; min-height: 100vh; text-align: center; }
        .box { max-width: 500px; padding: 3rem 2rem; }
        .code { font-size: 8rem; font-weight: bold; color: #d4af37; line-height: 1; margin-bottom: 1rem; }
        h1 { font-size: 1.8rem; color: #d4af37; margin-bottom: 1rem; letter-spacing: 2px; }
        p { color: rgba(255,255,255,0.6); margin-bottom: 2rem; line-height: 1.7; }
        .gold-line { width: 50px; height: 2px; background: #d4af37; margin: 1.5rem auto; }
        .btn { display: inline-block; background: #d4af37; color: #1a1a2e; padding: 0.9rem 2.5rem; text-decoration: none; font-weight: bold; letter-spacing: 2px; border-radius: 4px; margin: 0.5rem; transition: background 0.2s; }
        .btn:hover { background: #b8962e; }
        .btn-outline { display: inline-block; border: 1px solid #d4af37; color: #d4af37; padding: 0.9rem 2.5rem; text-decoration: none; letter-spacing: 2px; border-radius: 4px; margin: 0.5rem; }
        svg { width: 80px; height: 80px; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="box">
        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <polygon points="30,2 70,2 98,30 98,70 70,98 30,98 2,70 2,30" fill="none" stroke="#d4af37" stroke-width="3"/>
            <text x="18" y="68" font-family="Georgia,serif" font-size="58" font-weight="bold" fill="#d4af37">K</text>
            <text x="42" y="72" font-family="Georgia,serif" font-size="52" font-weight="bold" fill="rgba(212,175,55,0.6)" font-style="italic">S</text>
        </svg>
        <div class="code">403</div>
        <div class="gold-line"></div>
        <h1>Accès Refusé</h1>
        <p>Cette zone est réservée aux administrateurs de Kala Senteurs. Vous n'avez pas les droits nécessaires pour accéder à cette page.</p>
        <a href="{{ url('/') }}" class="btn">Retour à l'accueil</a>
        <a href="{{ url('/catalogue') }}" class="btn-outline">Voir le catalogue</a>
    </div>
</body>
</html>
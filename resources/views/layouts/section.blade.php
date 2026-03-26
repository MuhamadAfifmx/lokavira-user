<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --teal-primary: #0089a1; 
        --teal-dark: #006d80;
        --teal-gradient: linear-gradient(135deg, #0089a1 0%, #00a189 100%);
        --sidebar-bg: #0089a1; 
        --bg-body: #f8fafb; 
        --white: #ffffff;
        --sidebar-width: 260px;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--bg-body);
        margin: 0;
        color: #1a202c;
        overflow-x: hidden;
    }

    main {
        padding-top: 100px;
        padding-bottom: 50px;
        transition: all 0.3s ease;
    }

    /* --- HEADER --- */
    .header-user {
        position: fixed;
        top: 0; right: 0;
        width: 100%; height: 70px;
        background: #ffffff;
        z-index: 1000;
        display: flex;
        align-items: center;
        border-bottom: 1px solid #edf2f7;
        transition: all 0.3s ease;
    }

    .btn-toggle-minimal {
        background: transparent;
        border: none;
        color: var(--teal-primary);
    }

    .page-title-minimal {
        font-size: 13px;
        letter-spacing: 1.2px;
        color: #1e293b;
        text-transform: uppercase;
        font-weight: 800;
    }

    /* --- SIDEBAR --- */
    .sidebar {
        position: fixed;
        top: 0; left: calc(-1 * var(--sidebar-width));
        width: var(--sidebar-width);
        height: 100vh;
        background: var(--sidebar-bg) !important;
        z-index: 1100;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 30px 0;
    }

    .sidebar-brand { margin-bottom: 30px; }

    .logo-wrapper { width: 85px; height: 85px; margin: 0 auto 15px; }

    .client-logo-circle {
        width: 100%; height: 100%;
        object-fit: cover;
        border-radius: 50% !important;
        border: 4px solid rgba(255, 255, 255, 0.3);
        background: #fff;
    }

    /* TEKS SIDEBAR SOLID PUTIH */
    .sidebar-menu { list-style: none; padding: 0; margin: 0; }
    
    .menu-label {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 20px 25px 8px;
        letter-spacing: 1px;
        color: #ffffff !important;
        opacity: 0.7;
    }

    .sidebar-menu li a {
        display: flex; align-items: center; gap: 12px;
        color: #ffffff !important; /* Solid Putih */
        text-decoration: none;
        padding: 12px 20px;
        margin: 2px 15px;
        border-radius: 12px;
        font-weight: 600; 
        font-size: 14px; 
        transition: 0.2s;
    }

    .sidebar-menu li a i { 
        font-size: 1.2rem;
        color: #ffffff !important; /* Ikon Putih */
    }

    .sidebar-menu li a:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .sidebar-menu li a.active {
        background: rgba(255, 255, 255, 0.25) !important;
        font-weight: 800;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    /* --- DASHBOARD CONTENT --- */
    .hero-card {
        border-radius: 32px;
        background: var(--teal-gradient);
        border: none;
        box-shadow: 0 15px 35px rgba(0, 137, 161, 0.15);
    }

    .hero-title {
        font-weight: 800;
        line-height: 1.1;
        font-size: clamp(1.8rem, 5vw, 2.5rem);
    }

    .btn-insight-solid {
        background: #fff !important;
        color: var(--teal-primary) !important;
        border-radius: 12px;
        font-weight: 700;
        padding: 10px 24px;
        border: none;
        transition: 0.3s;
    }

    /* CARD STATISTIK CLEAN */
    .card-stat {
        border: none;
        border-radius: 24px;
        background: #ffffff;
        border: 1px solid #edf2f7;
        transition: all 0.3s ease;
    }

    .card-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.05) !important;
        border-color: var(--teal-primary);
    }

    .stat-icon-wrapper {
        width: 52px; height: 52px;
        background: rgba(0, 137, 161, 0.1);
        color: var(--teal-primary);
        border-radius: 15px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem;
    }

    .stat-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #718096;
        letter-spacing: 0.5px;
        display: block;
    }

    .stat-value {
        font-weight: 800;
        font-size: 1.25rem;
        color: #1a202c;
    }

    /* WHATSAPP CARD */
    .card-wa {
        border-radius: 24px;
        border: 2px dashed #cbd5e0;
        transition: 0.3s;
        background: #fff;
    }

    .card-wa:hover {
        border-style: solid;
        border-color: #25d366;
        background: #f0fdf4;
    }

    .wa-icon-pulse {
        width: 45px; height: 45px;
        background: #25d366;
        color: #fff;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
    }

    /* RESPONSIVE */
    @media (min-width: 992px) {
        body:not(.sidebar-closed) .sidebar { left: 0; }
        body:not(.sidebar-closed) main { padding-left: var(--sidebar-width); }
        body:not(.sidebar-closed) .header-user { 
            left: var(--sidebar-width); 
            width: calc(100% - var(--sidebar-width)); 
        }
    }

    <style>
    /* Mengambil Base Style dari section.blade.php */
    :root { 
        --teal-primary: #0089a1; 
        --bg-body: #f8fafb;
        --tiktok: #000000;
        --instagram: #E1306C;
        --youtube: #FF0000;
    }

    .content-intelligence-card { 
        border-radius: 24px; 
        background: #ffffff; 
        border: 1px solid #edf2f7; 
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }

    /* Metric Switcher Minimalis */
    .metric-btn { 
        width: 100%; border: 1px solid #edf2f7; background: #fff; 
        border-radius: 16px; padding: 14px 20px; text-align: left; 
        transition: all 0.3s ease; margin-bottom: 12px; font-weight: 700;
        display: flex; align-items: center; gap: 12px; color: #64748b;
    }
    .metric-btn:hover { border-color: var(--teal-primary); transform: translateX(5px); }
    .metric-btn.active { 
        border-color: var(--teal-primary); 
        color: var(--teal-primary); 
        background: rgba(0,137,161,0.05);
    }

    /* Indikator Platform Kotak (Square) */
    .platform-square {
        width: 35px; height: 35px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 10px;
        color: white;
        font-size: 1.1rem;
    }

    /* Tabel Modern & Minimalis */
    .table-clean thead th {
        background: #f8fafc;
        padding: 20px;
        font-size: 11px;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #64748b;
        border: none;
    }
    .table-clean tbody td { padding: 20px; border-bottom: 1px solid #f1f5f9; }

    .btn-detail-outline {
        background: transparent;
        color: var(--teal-primary);
        border: 2px solid var(--teal-primary);
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 11px;
        transition: 0.2s;
    }
    .btn-detail-outline:hover { background: var(--teal-primary); color: white; }


</style>
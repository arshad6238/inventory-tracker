<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    /* ===== DESIGN TOKENS ===== */
    :root {
        --bg:          #F0F2F7;
        --surface:     #FFFFFF;
        --border:      #E4E7EF;

        --ink-1:       #0D1117;
        --ink-2:       #4A5066;
        --ink-3:       #9299B0;

        --accent:      #2563EB;
        --accent-lt:   #EFF4FF;
        --accent-dk:   #1D4ED8;

        --green:       #059669;
        --green-lt:    #ECFDF5;
        --amber:       #F59E0B;
        --amber-lt:    #FFFBEB;
        --red:         #EF4444;
        --red-lt:      #FEF2F2;
        --violet:      #7C3AED;
        --violet-lt:   #F5F3FF;
        --slate:       #1E293B;

        --card-r:      14px;
        --shadow-sm:   0 1px 4px rgba(0,0,0,.06);
        --shadow-md:   0 4px 20px rgba(0,0,0,.08);

        --font-head:   'Syne', sans-serif;
        --font-body:   'DM Sans', sans-serif;
    }

    *, *::before, *::after { box-sizing: border-box; }

    body, .content-wrapper {
        background: var(--bg) !important;
        font-family: var(--font-body);
        color: var(--ink-1);
    }

    /* ===== PAGE HEADER ===== */
    .wh-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .wh-title {
        font-family: var(--font-head);
        font-size: 24px;
        font-weight: 800;
        color: var(--ink-1);
        letter-spacing: -.4px;
        margin: 0 0 3px;
    }
    .wh-title span { color: var(--accent); }
    .wh-subtitle { font-size: 12.5px; color: var(--ink-3); margin: 0; }

    /* ===== BUTTONS ===== */
    .btn-primary-wh {
        display: inline-flex; align-items: center; gap: 7px;
        background: var(--accent); color: #fff !important;
        font-family: var(--font-body); font-size: 13px; font-weight: 600;
        padding: 9px 18px; border-radius: 10px;
        text-decoration: none !important; border: none; cursor: pointer;
        box-shadow: 0 2px 8px rgba(37,99,235,.28);
        transition: background .16s, transform .12s;
    }
    .btn-primary-wh:hover { background: var(--accent-dk); transform: translateY(-1px); }

    .btn-outline-wh {
        display: inline-flex; align-items: center; gap: 7px;
        background: var(--surface); color: var(--ink-2) !important;
        font-family: var(--font-body); font-size: 13px; font-weight: 600;
        padding: 9px 18px; border-radius: 10px;
        text-decoration: none !important;
        border: 1.5px solid var(--border); cursor: pointer;
        transition: border-color .16s, color .16s, transform .12s;
    }
    .btn-outline-wh:hover { border-color: var(--accent); color: var(--accent) !important; transform: translateY(-1px); }

    .btn-danger-wh {
        display: inline-flex; align-items: center; gap: 7px;
        background: var(--red-lt); color: var(--red) !important;
        font-family: var(--font-body); font-size: 13px; font-weight: 600;
        padding: 9px 18px; border-radius: 10px;
        text-decoration: none !important;
        border: 1.5px solid #FECACA; cursor: pointer;
        transition: background .16s, transform .12s;
    }
    .btn-danger-wh:hover { background: var(--red); color: #fff !important; transform: translateY(-1px); }

    .btn-amber-wh {
        display: inline-flex; align-items: center; gap: 7px;
        background: var(--amber-lt); color: var(--amber) !important;
        font-family: var(--font-body); font-size: 13px; font-weight: 600;
        padding: 9px 18px; border-radius: 10px;
        text-decoration: none !important;
        border: 1.5px solid #FDE68A; cursor: pointer;
        transition: background .16s, transform .12s;
    }
    .btn-amber-wh:hover { background: var(--amber); color: #fff !important; transform: translateY(-1px); }

    .btn-green-wh {
        display: inline-flex; align-items: center; gap: 7px;
        background: var(--green); color: #fff !important;
        font-family: var(--font-body); font-size: 13px; font-weight: 600;
        padding: 9px 18px; border-radius: 10px;
        text-decoration: none !important; border: none; cursor: pointer;
        box-shadow: 0 2px 8px rgba(5,150,105,.25);
        transition: background .16s, transform .12s;
    }
    .btn-green-wh:hover { background: #047857; transform: translateY(-1px); }

    /* ===== STAT CARDS ===== */
    .wh-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media(max-width: 900px) { .wh-stats { grid-template-columns: repeat(2, 1fr); } }
    @media(max-width: 500px) { .wh-stats { grid-template-columns: 1fr; } }

    .stat-card {
        border-radius: var(--card-r);
        padding: 18px 20px;
        display: flex; flex-direction: column;
        justify-content: space-between;
        position: relative; overflow: hidden;
        box-shadow: var(--shadow-sm);
        color: #fff;
    }
    .stat-card::before {
        content: '';
        position: absolute; width: 90px; height: 90px;
        border-radius: 50%; opacity: .10;
        background: #fff; right: -18px; bottom: -18px;
        pointer-events: none;
    }
    .sc-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
    .sc-label { font-size: 10.5px; font-weight: 700; letter-spacing: .7px; text-transform: uppercase; opacity: .75; }
    .sc-icon {
        width: 28px; height: 28px; border-radius: 7px;
        background: rgba(255,255,255,.18);
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .sc-value { font-family: var(--font-head); font-size: 26px; font-weight: 800; line-height: 1; letter-spacing: -.5px; margin-bottom: 4px; }
    .sc-meta  { font-size: 10.5px; opacity: .60; margin: 0; }

    .sc-blue   { background: var(--accent); }
    .sc-green  { background: var(--green); }
    .sc-amber  { background: var(--amber); }
    .sc-red    { background: var(--red); }
    .sc-violet { background: var(--violet); }
    .sc-slate  { background: var(--slate); }

    /* ===== TABLE CARD ===== */
    .wh-table-card {
        background: var(--surface);
        border-radius: var(--card-r);
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }

    .wh-table-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 18px 20px 16px;
        border-bottom: 1px solid var(--border);
        flex-wrap: wrap; gap: 12px;
    }
    .wh-table-title { font-family: var(--font-head); font-size: 15px; font-weight: 700; color: var(--ink-1); margin: 0; }
    .wh-table-sub   { font-size: 12px; color: var(--ink-3); margin: 2px 0 0; }
    .wh-table-actions { display: flex; gap: 8px; flex-wrap: wrap; }

    .wh-table-wrap .table {
        margin-bottom: 0;
        font-family: var(--font-body);
        font-size: 13.5px;
    }
    .wh-table-wrap .table thead th {
        background: #F7F9FC;
        color: var(--ink-3);
        font-size: 10.5px; font-weight: 700;
        text-transform: uppercase; letter-spacing: .6px;
        padding: 12px 16px;
        border-bottom: 1.5px solid var(--border); border-top: none;
        white-space: nowrap;
    }
    .wh-table-wrap .table tbody tr td {
        padding: 12px 16px; vertical-align: middle;
        border-color: var(--border); color: var(--ink-1);
    }
    .wh-table-wrap .table tbody tr:last-child td { border-bottom: none; }
    .wh-table-wrap .table tbody tr:hover td { background: #F7F9FC; }

    /* Low stock row highlight */
    .wh-table-wrap .table tbody tr.row-low-stock td { background: #FFF8F0; }
    .wh-table-wrap .table tbody tr.row-low-stock:hover td { background: #FEF3C7; }
    .wh-table-wrap .table tbody tr.row-out-stock td { background: #FFF1F1; }
    .wh-table-wrap .table tbody tr.row-out-stock:hover td { background: #FEE2E2; }

    /* Badges / Pills */
    .badge-pill {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 10px; border-radius: 20px;
        font-size: 11.5px; font-weight: 600;
    }
    .badge-ok     { background: var(--green-lt);  color: var(--green); }
    .badge-low    { background: var(--amber-lt);  color: var(--amber); }
    .badge-out    { background: var(--red-lt);    color: var(--red); }
    .badge-cat    { background: var(--accent-lt); color: var(--accent); }
    .badge-violet { background: var(--violet-lt); color: var(--violet); }

    /* Filter inputs */
    .wh-table-wrap input,
    .wh-table-wrap select {
        border: 1.5px solid var(--border); border-radius: 8px;
        font-size: 12px; padding: 5px 10px; outline: none;
        font-family: var(--font-body); background: #fff;
        color: var(--ink-1); transition: border-color .15s; width: 100%;
    }
    .wh-table-wrap input:focus,
    .wh-table-wrap select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,.08); }

    /* Summary & pager */
    .wh-table-wrap .summary {
        font-size: 12px; color: var(--ink-3);
        padding: 12px 16px; border-top: 1px solid var(--border); background: #F7F9FC;
    }
    .wh-table-wrap .pager { margin: 0; padding: 10px 14px; border-top: 1px solid var(--border); background: #F7F9FC; }
    .wh-table-wrap .pager li > a,
    .wh-table-wrap .pager li > span {
        border: 1.5px solid var(--border); border-radius: 8px;
        font-size: 12px; color: var(--ink-2); padding: 4px 12px;
        font-family: var(--font-body); transition: background .15s, border-color .15s;
    }
    .wh-table-wrap .pager li > a:hover { background: var(--accent-lt); border-color: var(--accent); color: var(--accent); text-decoration: none; }

    /* Flash messages */
    .wh-flash {
        border-radius: 10px; padding: 12px 16px; margin-bottom: 18px;
        font-size: 13.5px; font-weight: 500;
        display: flex; align-items: center; gap: 10px;
    }
    .wh-flash-success { background: var(--green-lt); color: var(--green); border: 1px solid #A7F3D0; }
    .wh-flash-error   { background: var(--red-lt);   color: var(--red);   border: 1px solid #FECACA; }
    .wh-flash-warning { background: var(--amber-lt); color: var(--amber); border: 1px solid #FDE68A; }

    /* ===== FORM CARD ===== */
    .wf-page { min-height: 70vh; display: flex; align-items: flex-start; justify-content: center; padding-top: 40px; }
    .wf-card { width: 100%; max-width: 540px; background: var(--surface); border-radius: var(--card-r); box-shadow: var(--shadow-md); overflow: hidden; }
    .wf-card-bar { height: 5px; background: linear-gradient(90deg, var(--accent) 0%, #60A5FA 100%); }
    .wf-card-body { padding: 30px 32px 32px; }

    .wf-header { display: flex; align-items: center; gap: 12px; margin-bottom: 24px; }
    .wf-icon-wrap {
        width: 40px; height: 40px; border-radius: 10px;
        background: var(--accent-lt); display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .wf-icon-wrap svg { color: var(--accent); }
    .wf-title { font-family: var(--font-head); font-size: 19px; font-weight: 800; color: var(--ink-1); letter-spacing: -.3px; margin: 0 0 2px; }
    .wf-subtitle { font-size: 12px; color: var(--ink-3); margin: 0; }
    .wf-divider { height: 1px; background: var(--border); margin: 0 0 22px; }

    .wf-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .wf-field { margin-bottom: 16px; }
    .wf-field label { display: block; font-size: 12px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: var(--ink-2); margin-bottom: 7px; }

    .wf-input {
        width: 100%; height: 44px; padding: 0 14px;
        border: 1.5px solid var(--border); border-radius: 10px;
        font-family: var(--font-body); font-size: 14px; color: var(--ink-1);
        background: #fff; transition: border-color .15s, box-shadow .15s;
        appearance: none; -webkit-appearance: none;
    }
    .wf-input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,.10); }
    .wf-input::placeholder { color: var(--ink-3); font-size: 13.5px; }

    textarea.wf-input { height: auto; padding: 12px 14px; resize: vertical; line-height: 1.5; }

    .wf-prefix-wrap { position: relative; }
    .wf-prefix {
        position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
        font-family: var(--font-head); font-size: 14px; font-weight: 700;
        color: var(--ink-3); pointer-events: none;
    }
    .wf-prefix-wrap .wf-input { padding-left: 26px; }

    .wf-select-wrap { position: relative; }
    .wf-select-wrap::after {
        content: ''; position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
        width: 0; height: 0; border-left: 5px solid transparent;
        border-right: 5px solid transparent; border-top: 5px solid var(--ink-3); pointer-events: none;
    }
    .wf-select-wrap .wf-input { padding-right: 36px; cursor: pointer; }

    .errorMessage { font-size: 11.5px; color: var(--red); margin-top: 4px; display: block; }

    .wf-actions {
        display: flex; align-items: center; justify-content: flex-end; gap: 10px;
        margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--border);
    }
    .wf-btn-cancel {
        display: inline-flex; align-items: center;
        font-family: var(--font-body); font-size: 13.5px; font-weight: 600;
        color: var(--ink-2) !important; background: var(--surface);
        border: 1.5px solid var(--border); border-radius: 10px;
        padding: 9px 18px; text-decoration: none !important; cursor: pointer;
        transition: border-color .15s, color .15s, transform .12s;
    }
    .wf-btn-cancel:hover { border-color: var(--accent); color: var(--accent) !important; transform: translateY(-1px); }
    .wf-btn-save {
        display: inline-flex; align-items: center; gap: 7px;
        font-family: var(--font-body); font-size: 13.5px; font-weight: 600;
        color: #fff !important; background: var(--accent);
        border: none; border-radius: 10px; padding: 9px 22px; cursor: pointer;
        box-shadow: 0 2px 8px rgba(37,99,235,.28);
        transition: background .15s, transform .12s;
    }
    .wf-btn-save:hover { background: var(--accent-dk); transform: translateY(-1px); }

    /* ===== ALERT BOX ===== */
    .wh-alert {
        border-radius: 12px; padding: 16px 20px; margin-bottom: 20px;
        font-size: 13.5px; border: 1.5px solid;
    }
    .wh-alert-title { font-family: var(--font-head); font-weight: 700; font-size: 14px; margin-bottom: 6px; }
    .wh-alert-warning { background: var(--amber-lt); border-color: #FDE68A; color: #92400E; }
    .wh-alert-info    { background: var(--accent-lt); border-color: #BFDBFE; color: var(--accent-dk); }

    /* Misc */
    .btn { font-family: var(--font-body) !important; }
    .text-muted-wh { color: var(--ink-3); font-size: 12.5px; }
</style>
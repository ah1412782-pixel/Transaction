<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title', 'Transaction') Â· Transaction</title>
<style>
:root{--ink:#13241f;--muted:#718079;--green:#126b50;--pale:#edf5f0;--line:#e4ebe6;--cream:#f7f8f4}*{box-sizing:border-box}body{margin:0;background:var(--cream);color:var(--ink);font:15px/1.55 Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}a{color:inherit;text-decoration:none}.topbar{height:72px;background:#fff;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 max(28px,calc((100vw - 1120px)/2))}.brand{font-weight:800;font-size:19px;letter-spacing:-.5px;display:flex;align-items:center;gap:10px}.brand-mark{width:34px;height:34px;background:var(--green);color:white;border-radius:10px;display:grid;place-items:center;font-size:18px}.nav{display:flex;align-items:center;gap:20px;color:var(--muted);font-size:14px}.button{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;background:var(--green);color:white;border:0;border-radius:9px;font-weight:650;cursor:pointer;font:inherit}.button.secondary{background:white;border:1px solid var(--line);color:var(--ink)}.page{max-width:1120px;margin:0 auto;padding:48px 24px 72px}.eyebrow{color:var(--green);text-transform:uppercase;letter-spacing:1.5px;font-size:11px;font-weight:750}.title{font-size:34px;letter-spacing:-1px;line-height:1.2;margin:8px 0}.muted{color:var(--muted)}.hero{padding:64px 0;max-width:700px}.hero h1{font-size:58px;line-height:1.08;letter-spacing:-2px;margin:12px 0 18px}.hero p{font-size:17px;color:var(--muted);max-width:560px}.actions{display:flex;gap:12px;margin-top:26px}.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin:28px 0}.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:22px}.metric{font-size:32px;font-weight:750;letter-spacing:-1px;margin-top:4px}.card-title{font-weight:700}.table-wrap{background:white;border:1px solid var(--line);border-radius:14px;overflow:hidden;margin-top:26px}table{width:100%;border-collapse:collapse;text-align:left}th,td{padding:14px 18px;border-bottom:1px solid var(--line)}th{background:#fafbf9;color:var(--muted);font-size:12px;text-transform:uppercase;letter-spacing:.7px}tr:last-child td{border-bottom:0}.badge{background:var(--pale);color:var(--green);padding:4px 9px;border-radius:99px;font-size:12px;font-weight:700}.auth-shell{min-height:calc(100vh - 125px);display:grid;place-items:center;padding:40px 20px}.auth-card{width:min(100%,450px);background:#fff;padding:34px;border:1px solid var(--line);border-radius:16px;box-shadow:0 20px 50px #14281b0a}.field{margin:18px 0}.field label{display:block;font-size:13px;font-weight:650;margin-bottom:7px}.field input:not([type=checkbox]),.field select{width:100%;padding:12px 13px;border:1px solid #dce5df;border-radius:8px;font:inherit;outline-color:var(--green);background:white}.field-error{color:#b42318;font-size:13px;margin-top:5px}.auth-card .button{width:100%;margin-top:8px}.alert{color:#b42318;background:#fff2f0;border:1px solid #ffd7d2;padding:10px 12px;border-radius:8px}.footer{border-top:1px solid var(--line);padding:20px;text-align:center;color:var(--muted);font-size:13px}@media(max-width:650px){.topbar{padding:0 18px}.nav{gap:11px}.nav .optional{display:none}.page{padding-top:32px}.hero{padding:40px 0}.hero h1{font-size:43px}.grid{grid-template-columns:1fr}.auth-card{padding:26px}}
</style><style>.record-dialog{width:min(620px,calc(100% - 32px));max-height:85vh;overflow:auto;border:1px solid #e4ebe6;border-radius:16px;padding:26px;color:#13241f}.record-dialog::backdrop{background:rgba(13,28,22,.55)}.record-dialog-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:20px}.record-details{display:grid;grid-template-columns:minmax(150px,1fr) 2fr;gap:0;margin:0}.record-details dt,.record-details dd{padding:11px 8px;border-top:1px solid #e4ebe6}.record-details dt{color:#718079}.record-details dd{margin:0;font-weight:650;overflow-wrap:anywhere}.detail-file{color:#126b50;text-decoration:underline}@media(max-width:520px){.record-details{grid-template-columns:1fr}.record-details dt{padding-bottom:2px;border-bottom:0}.record-details dd{padding-top:2px}}</style></head><body>
@php
    $activePanel = session('active_panel');
    $brandTarget = match (request()->segment(1)) {
        'admin' => auth('admin')->check() ? route('admin.dashboard') : route('admin.login'),
        'customer' => auth('customer')->check() ? route('customer.dashboard') : route('customer.login'),
        default => $activePanel === 'customer' && auth('customer')->check()
            ? route('customer.dashboard')
            : ($activePanel === 'admin' && auth('admin')->check()
                ? route('admin.dashboard')
                : (auth('customer')->check()
                    ? route('customer.dashboard')
                    : (auth('admin')->check() ? route('admin.dashboard') : route('home')))),
    };
@endphp
<header class="topbar">
    <a class="brand" href="{{ $brandTarget }}"><span class="brand-mark">↗</span>Transaction</a>
    @yield('navigation')
</header>
@yield('content')<footer class="footer">Transaction Â· Secure access for administrators and customers</footer></body></html>







<?php require_once '../auth_check.php'; ?><!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Griff Salud · Flujo Bancario</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<style>
:root {
  --bg: #f5f7fb; --surface: #ffffff; --border: #e0e4ed;
  --text: #11163d; --muted: #5b6385;
  --primary: #1A2D9C; --primary-strong: #15246E; --primary-soft: #e6e7fa;
  --accent: #29ABE2; --accent-strong: #1E8BBA; --accent-soft: #def5fc;
  --success: #0a8a5e; --success-soft: #e6f6ef;
  --warn: #b25500; --warn-soft: #fff2e0;
  --danger: #c0392b; --danger-soft: #fdecea;
  --chip: #eef0f7;
  --shadow: 0 1px 2px rgba(17,22,61,.05), 0 1px 3px rgba(17,22,61,.08);
}
* { box-sizing: border-box; }
body { margin: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background: var(--bg); color: var(--text); font-size: 14px; line-height: 1.5; }
header { background: var(--surface); border-bottom: 1px solid var(--border); padding: 14px 24px 0; position: sticky; top: 0; z-index: 10; }
.title-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; gap: 12px; flex-wrap: wrap; }
.brand { display: flex; align-items: center; gap: 12px; }
.brand-mark { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 8px; background: linear-gradient(135deg, var(--primary), var(--accent)); color: white; font-weight: 800; font-size: 18px; }
.brand-text { line-height: 1.1; }
.brand-name { font-weight: 700; font-size: 15px; color: var(--primary); }
.brand-name .accent { color: var(--accent-strong); }
.brand-sub { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; font-weight: 500; }
.title-row .meta { color: var(--muted); font-size: 12px; }
nav.tabs { display: flex; gap: 4px; flex-wrap: wrap; }
.tab { padding: 8px 14px; border: none; background: transparent; cursor: pointer; font-size: 13px; color: var(--muted); border-bottom: 2px solid transparent; margin-bottom: -1px; font-weight: 500; }
.tab:hover { color: var(--text); }
.tab.active { color: var(--primary); border-bottom-color: var(--primary); }
main { padding: 20px 24px 60px; max-width: 1400px; margin: 0 auto; }
section { display: none; }
section.active { display: block; }
.cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-bottom: 20px; }
.card { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 14px 16px; box-shadow: var(--shadow); position: relative; overflow: hidden; }
.card::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: var(--primary); }
.card.accent::before { background: var(--accent); }
.card.warn::before { background: var(--warn); }
.card.danger::before { background: var(--danger); }
.card.success::before { background: var(--success); }
.card .label { color: var(--muted); font-size: 11px; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 4px; font-weight: 600; }
.card .value { font-size: 22px; font-weight: 700; color: var(--text); }
.card .sub { color: var(--muted); font-size: 12px; margin-top: 2px; }
.panel { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 18px 20px; margin-bottom: 16px; box-shadow: var(--shadow); }
.panel h2 { font-size: 14px; margin: 0 0 12px; font-weight: 600; }
.panel h2 .hint { font-weight: 400; color: var(--muted); font-size: 12px; margin-left: 8px; }
.panel-collapsible h2 { display: flex; align-items: center; gap: 8px; cursor: pointer; user-select: none; margin-bottom: 0; }
.panel-collapsible.expanded h2 { margin-bottom: 12px; }
.panel-collapsible .toggle { margin-left: auto; color: var(--muted); font-size: 16px; transition: transform .15s ease; }
.panel-collapsible.expanded .toggle { transform: rotate(90deg); }
.panel-collapsible .panel-body { display: none; }
.panel-collapsible.expanded .panel-body { display: block; }
.alert-summary { display: flex; gap: 8px; align-items: center; font-size: 12px; }
.badge { display: inline-flex; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; }
.badge.danger { background: var(--danger-soft); color: var(--danger); }
.badge.warn { background: var(--warn-soft); color: var(--warn); }
.badge.success { background: var(--success-soft); color: var(--success); }
.badge.info { background: var(--accent-soft); color: var(--accent-strong); }
.toolbar { display: flex; gap: 8px; align-items: center; margin-bottom: 12px; flex-wrap: wrap; }
.toolbar .spacer { flex: 1; }
input, select { font: inherit; padding: 6px 10px; border: 1px solid var(--border); border-radius: 6px; background: var(--surface); color: var(--text); font-size: 12px; }
input:focus, select:focus { outline: 2px solid var(--primary-soft); border-color: var(--primary); }
button { font: inherit; padding: 6px 12px; border-radius: 6px; border: 1px solid var(--border); background: var(--surface); color: var(--text); cursor: pointer; font-weight: 500; font-size: 12px; }
button:hover { background: var(--chip); }
table { width: 100%; border-collapse: collapse; font-size: 13px; }
th, td { text-align: left; padding: 8px 10px; border-bottom: 1px solid var(--border); vertical-align: middle; }
th { color: var(--muted); font-weight: 600; font-size: 11px; text-transform: uppercase; letter-spacing: .04em; background: var(--bg); }
td.num, th.num { text-align: right; font-variant-numeric: tabular-nums; }
.chip { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 500; background: var(--chip); }
.chip.success { background: var(--success-soft); color: var(--success); }
.chip.warn { background: var(--warn-soft); color: var(--warn); }
.chip.danger { background: var(--danger-soft); color: var(--danger); }
.chip.primary { background: var(--primary-soft); color: var(--primary); }
.chip.accent { background: var(--accent-soft); color: var(--accent-strong); }
.alert { display: flex; gap: 10px; padding: 12px 14px; border-radius: 8px; margin-bottom: 8px; border: 1px solid; font-size: 13px; }
.alert.danger { background: var(--danger-soft); border-color: #f5b7b1; color: #7a1d12; }
.alert.warn { background: var(--warn-soft); border-color: #ffd6a8; color: #6e3500; }
.alert.success { background: var(--success-soft); border-color: #b7e0ce; color: #064d36; }
.alert.info { background: var(--accent-soft); border-color: #b7e6f4; color: #0a4d63; }
.alert .icon { font-weight: 700; }
.empty { color: var(--muted); font-style: italic; padding: 16px; text-align: center; }
.muted { color: var(--muted); }
.chart-wrap { position: relative; height: 320px; }
.scroll-x { overflow-x: auto; }
.totalbar { display: flex; gap: 12px; padding: 10px 14px; border-radius: 8px; background: var(--primary-soft); border: 1px solid #c8d4ff; margin-bottom: 12px; flex-wrap: wrap; align-items: center; font-size: 13px; }
.totalbar .item .lbl { color: var(--muted); font-size: 11px; font-weight: 500; text-transform: uppercase; letter-spacing: .04em; }
.totalbar .item .val { font-weight: 700; font-variant-numeric: tabular-nums; color: var(--primary); }
.totalbar .item .val.danger { color: var(--danger); }
.totalbar .item .val.success { color: var(--success); }
.totalbar .item .val.accent { color: var(--accent-strong); }
.totalbar .sep { width: 1px; align-self: stretch; background: #c8d4ff; }
.mini-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 8px; margin-bottom: 12px; }
.mini-card { background: var(--bg); border: 1px solid var(--border); border-radius: 8px; padding: 8px 10px; }
.mini-card .label { color: var(--muted); font-size: 11px; }
.mini-card .value { font-weight: 700; font-size: 14px; font-variant-numeric: tabular-nums; color: var(--primary); }
.mini-card.danger .value { color: var(--danger); }
.legend { display: flex; gap: 16px; flex-wrap: wrap; font-size: 12px; color: var(--muted); margin-bottom: 8px; }
.dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 4px; vertical-align: middle; }
.form-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(140px,1fr)); gap: 10px; align-items: end; }
.form-grid label { display: flex; flex-direction: column; font-size: 12px; color: var(--muted); gap: 4px; }
.form-grid input, .form-grid select { font-size: 13px; padding: 8px 10px; }
.primary-btn { background: var(--primary); border-color: var(--primary); color: white; font-weight: 500; padding: 8px 14px; }
.primary-btn:hover { background: var(--primary-strong); }
.accent-btn { background: var(--accent); border-color: var(--accent); color: white; font-weight: 500; padding: 8px 14px; }
.btn-inicio { display: inline-block; padding: 8px 16px; border: 1px solid var(--primary); border-radius: 8px; color: var(--primary); text-decoration: none; font-size: 13px; font-weight: 600; white-space: nowrap; transition: background 0.15s ease, color 0.15s ease; }
.btn-inicio:hover { background: var(--primary); color: white; }
@media (max-width: 700px) { main { padding: 16px; } header { padding: 12px 16px 0; } }
</style>
</head>
<body>
<header>
  <div class="title-row">
    <div class="brand">
      <div class="brand-mark">g</div>
      <div class="brand-text">
        <div class="brand-name">griff <span class="accent">salud</span></div>
        <div class="brand-sub">Tesorería · Flujo Bancario</div>
      </div>
    </div>
    <div class="meta" id="last-update"></div>
    <a href="../INICIO.php" class="btn-inicio">&larr; Volver al Inicio</a>
  </div>
  <nav class="tabs">
    <button class="tab active" data-tab="dashboard">Dashboard</button>
    <button class="tab" data-tab="cheques">Cheques</button>
    <button class="tab" data-tab="gastos">Gastos</button>
    <button class="tab" data-tab="inversiones">Inversiones</button>
    <button class="tab" data-tab="movimientos">Movimientos</button>
    <button class="tab" data-tab="saldos">Saldos</button>
    <button class="tab" data-tab="cashflow" style="color:#0a8a5e;font-weight:700;">&#x25B6; Cash Flow</button>
  </nav>
</header>
<main>

<section id="dashboard" class="active">
  <div class="cards">
    <div class="card"><div class="label">Saldo bancario apertura</div><div class="value" id="kpi-balance">—</div><div class="sub" id="kpi-balance-sub">—</div></div>
    <div class="card accent"><div class="label">Inversiones activas</div><div class="value" id="kpi-invest">—</div><div class="sub" id="kpi-invest-sub">—</div></div>
    <div class="card"><div class="label">Cheques pendientes (neto)</div><div class="value" id="kpi-checks">—</div><div class="sub" id="kpi-checks-sub">—</div></div>
    <div class="card warn"><div class="label">Gastos próx. 30 días</div><div class="value" id="kpi-expenses">—</div><div class="sub" id="kpi-expenses-sub">—</div></div>
    <div class="card success"><div class="label">Total disponible + proyectado</div><div class="value" id="kpi-total">—</div><div class="sub">Saldo + cheques netos + inversiones</div></div>
  </div>

  <!-- ================== SIMULADOR DE FONDEO ================== -->
  <div class="panel" id="sim-panel" style="border-top:4px solid #1a1ac7;">
    <h2>Simulador de fondeo
      <span class="hint">Que pasa si... · Local (no se guarda en el sistema)</span>
    </h2>
    <p class="muted" style="font-size:12.5px;margin:-4px 0 12px 0;">
      Cargá los ingresos esperados y los recursos adicionales. El simulador te dice
      cuánta plata te falta para cubrir los cheques al día elegido. Todo queda solo
      en este navegador.
    </p>

    <div class="toolbar" style="margin-bottom:14px;">
      <label style="font-size:12px;color:var(--muted);font-weight:600;">Calcular al día:</label>
      <input type="date" id="sim-fecha-hasta" style="max-width:160px">
      <button id="sim-btn-hoy" title="Hoy +30d">+30d</button>
      <button id="sim-btn-fin-mes" title="Fin de mes actual">Fin de mes</button>
      <span class="spacer"></span>
      <button id="sim-btn-copy" title="Copiar escenario al portapapeles">Copiar</button>
      <button id="sim-btn-reset" title="Borrar todo">Resetear</button>
    </div>

    <div class="sim-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
      <!-- Columna izquierda: cheques + ingresos -->
      <div>
        <div class="sim-block" style="border:1px solid var(--line);border-radius:9px;padding:12px 14px;margin-bottom:10px;background:#fff7f7;">
          <div style="display:flex;justify-content:space-between;align-items:center;">
            <span style="font-weight:700;color:#c0392b;font-size:13px;">Total Cheques a vencer</span>
            <span style="font-size:11px;color:var(--muted);" id="sim-cheques-cant">— cheques</span>
          </div>
          <div style="font-size:22px;font-weight:700;color:#c0392b;font-variant-numeric:tabular-nums;" id="sim-cheques-total">—</div>
          <div style="font-size:10.5px;color:var(--muted);margin-top:3px;" id="sim-cheques-detalle">—</div>
          <div style="margin-top:8px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <label style="display:flex;align-items:center;gap:5px;cursor:pointer;font-size:11.5px;">
              <input type="checkbox" id="sim-chk-ep" style="cursor:pointer;">
              <span>Incluir <b>depósito en proceso</b></span>
            </label>
            <span id="sim-ep-monto" style="font-size:11px;color:#e67e22;font-weight:600;"></span>
          </div>
        </div>

        <div class="sim-block" style="border:1px solid var(--line);border-radius:9px;padding:12px 14px;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
            <span style="font-weight:700;color:var(--success);font-size:13px;">Ingresos esperados</span>
            <button id="sim-add-ingreso" style="padding:3px 10px;font-size:11px;">+ Agregar</button>
          </div>
          <table class="sim-table" id="sim-ingresos-tbl" style="width:100%;font-size:12px;">
            <thead><tr><th style="text-align:left;color:var(--muted);font-weight:600;font-size:10.5px;padding:4px 6px;">Concepto</th><th style="text-align:right;color:var(--muted);font-weight:600;font-size:10.5px;padding:4px 6px;">Monto</th><th></th></tr></thead>
            <tbody></tbody>
          </table>
          <div style="display:flex;justify-content:space-between;align-items:center;border-top:2px solid var(--line);margin-top:8px;padding-top:8px;">
            <span style="font-weight:700;font-size:12.5px;">TOTAL INGRESOS</span>
            <span style="font-size:18px;font-weight:700;color:var(--success);font-variant-numeric:tabular-nums;" id="sim-ingresos-total">—</span>
          </div>
        </div>
      </div>

      <!-- Columna derecha: resultado + estimativos -->
      <div>
        <div class="sim-block" id="sim-fondeo-block" style="border:1px solid var(--line);border-radius:9px;padding:14px;margin-bottom:10px;background:#fff7f7;">
          <div style="font-size:11px;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:.4px;">Necesidad de fondeo</div>
          <div style="font-size:28px;font-weight:700;color:#c0392b;font-variant-numeric:tabular-nums;margin-top:4px;" id="sim-fondeo-monto">—</div>
          <div style="font-size:11.5px;color:var(--muted);margin-top:6px;" id="sim-fondeo-desc">Ingresos - Cheques al día</div>
          <div style="display:flex;gap:14px;margin-top:10px;font-size:11px;color:var(--muted);">
            <span>Cobertura: <b id="sim-cobertura">—</b></span>
            <span>Saldo mín. del rango: <b id="sim-saldo-min">—</b></span>
          </div>
        </div>

        <div class="sim-block" style="border:1px solid var(--line);border-radius:9px;padding:12px 14px;background:#f4f7fb;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
            <span style="font-weight:700;color:var(--primary);font-size:13px;">Recursos adicionales</span>
            <button id="sim-add-extra" style="padding:3px 10px;font-size:11px;">+ Agregar</button>
          </div>
          <table class="sim-table" id="sim-extras-tbl" style="width:100%;font-size:12px;">
            <thead><tr><th style="text-align:left;color:var(--muted);font-weight:600;font-size:10.5px;padding:4px 6px;">Concepto</th><th style="text-align:right;color:var(--muted);font-weight:600;font-size:10.5px;padding:4px 6px;">Monto</th><th></th></tr></thead>
            <tbody></tbody>
          </table>
          <div style="display:flex;justify-content:space-between;align-items:center;border-top:2px solid var(--line);margin-top:8px;padding-top:8px;">
            <span style="font-weight:700;font-size:12.5px;">CHEQUES EN CARTERA + extras</span>
            <span style="font-size:16px;font-weight:700;color:var(--primary);font-variant-numeric:tabular-nums;" id="sim-extras-total">—</span>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:6px;font-size:11px;color:var(--muted);">
            <span>Cheques en cartera (recibidos activos):</span>
            <span style="font-variant-numeric:tabular-nums;" id="sim-cartera-total">—</span>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--line);margin-top:8px;padding-top:8px;">
            <span style="font-weight:700;font-size:13px;color:var(--success);">SALDO FINAL del escenario</span>
            <span style="font-size:18px;font-weight:700;font-variant-numeric:tabular-nums;" id="sim-saldo-final">—</span>
          </div>
        </div>
      </div>
    </div>

    <textarea id="sim-clipboard" style="position:absolute;left:-9999px;"></textarea>
  </div>
  <!-- ============== FIN SIMULADOR DE FONDEO ============== -->

  <div class="panel">
    <h2>Proyección de saldo bancario <span class="hint" id="projection-hint"></span></h2>
    <div class="legend">
      <span><span class="dot" style="background:#1a1ac7"></span>Saldo proyectado (cierre día)</span>
      <span><span class="dot" style="background:#c0392b"></span>Saldo mínimo</span>
      <span><span class="dot" style="background:#0a8a5e"></span>Excedente invertible</span>
    </div>
    <div class="chart-wrap"><canvas id="chart-30"></canvas></div>
  </div>
  <div class="panel panel-collapsible" id="alerts-panel">
    <h2 onclick="toggleCollapse('alerts-panel')">
      <span>Alertas y oportunidades</span>
      <span class="alert-summary" id="alerts-summary"></span>
      <span class="toggle">▶</span>
    </h2>
    <div class="panel-body"><div id="alerts-container"></div></div>
  </div>
  <div class="panel"><h2>Resumen 90 días <span class="hint">Por semana</span></h2><div class="chart-wrap"><canvas id="chart-90"></canvas></div></div>
  <div class="panel">
    <h2>Próximos eventos <span class="hint" id="upcoming-hint">próximos 30 días</span>
      <span class="upc-totals" id="upcoming-totals" style="float:right;font-size:12px;font-weight:600;"></span>
    </h2>
    <div class="toolbar">
      <input type="date" id="upcoming-from" style="max-width:150px">
      <input type="date" id="upcoming-to" style="max-width:150px">
      <select id="upcoming-type" style="max-width:200px">
        <option value="all">Todos los tipos</option>
        <option value="ingresos">Solo ingresos</option>
        <option value="egresos">Solo egresos</option>
        <option value="cheque">Solo cheques</option>
        <option value="gasto">Solo gastos</option>
        <option value="movimiento">Solo movimientos</option>
        <option value="inversion">Solo vtos. de inversión</option>
      </select>
      <input type="text" id="upcoming-search" placeholder="Buscar..." style="max-width:220px">
      <span class="muted" id="upcoming-count"></span>
      <span class="spacer"></span>
      <button id="btn-upcoming-reset">Limpiar</button>
    </div>
    <div class="scroll-x"><table id="upcoming-table"><thead><tr><th>Fecha</th><th>Tipo</th><th>Concepto</th><th class="num">Monto</th><th class="num">Saldo proy.</th></tr></thead><tbody></tbody></table></div>
  </div>
</section>

<section id="cheques">
  <div class="panel">
    <h2>Listado de cheques</h2>
    <div class="toolbar">
      <select id="check-filter" style="max-width:240px">
        <option value="all">Todos</option>
        <option value="pendiente">Pendientes</option>
        <option value="en_proceso_deposito">En proceso de depósito</option>
        <option value="acreditado">Acreditados</option>
        <option value="rechazado">Rechazados</option>
        <option value="anulado">Anulados</option>
      </select>
      <select id="check-month" style="max-width:220px" title="Vencimientos (fecha de pago) dentro del mes elegido">
        <option value="">Todos los meses</option>
      </select>
      <input type="text" id="check-search" placeholder="Buscar contraparte, nº o banco..." style="min-width:240px;flex:1">
      <button id="btn-check-xls" title="Descarga en Excel lo que se ve en pantalla, con totales">Descargar Excel</button>
      <button id="btn-check-reset">×</button>
    </div>
    <div class="totalbar" id="check-totalbar"></div>
    <div class="scroll-x"><table id="check-table"><thead><tr><th>Nº</th><th>Banco</th><th>Beneficiario</th><th>Pago</th><th class="num">Importe</th><th>Estado</th><th>Estado banco</th></tr></thead><tbody></tbody></table></div>
  </div>
</section>

<section id="gastos">
  <div class="panel">
    <h2>Listado de gastos</h2>
    <div class="toolbar">
      <select id="expense-filter-method" style="max-width:200px"><option value="all">Todos los métodos</option></select>
      <select id="expense-filter-status" style="max-width:160px">
        <option value="all">Todos</option>
        <option value="proyectado">Proyectado</option>
        <option value="pagado">Pagado</option>
      </select>
      <span class="muted" id="expense-count"></span>
    </div>
    <div class="mini-cards" id="expense-summary"></div>
    <div class="scroll-x"><table id="expense-table"><thead><tr><th>Fecha</th><th>Concepto</th><th>Método</th><th>Categoría</th><th class="num">Monto</th><th>Estado</th></tr></thead><tbody></tbody></table></div>
  </div>
</section>

<section id="inversiones">
  <div class="panel">
    <h2>Inversiones</h2>
    <div class="toolbar"><span class="muted" id="invest-count"></span></div>
    <div class="scroll-x"><table id="invest-table"><thead><tr><th>Tipo</th><th>Plataforma</th><th>Inicio</th><th>Vto</th><th class="num">Monto</th><th class="num">TNA</th><th class="num">Estimado</th><th>Estado</th></tr></thead><tbody></tbody></table></div>
  </div>
</section>

<section id="movimientos">
  <div class="panel">
    <h2>Movimientos proyectados</h2>
    <div class="toolbar"><span class="muted" id="movement-count"></span></div>
    <div class="scroll-x"><table id="movement-table"><thead><tr><th>Fecha</th><th>Tipo</th><th>Concepto</th><th class="num">Monto</th></tr></thead><tbody></tbody></table></div>
  </div>
</section>

<section id="saldos">
  <div class="panel" style="background:var(--accent-soft);border-color:#c4ebf6">
    <h2>Agregar / editar saldo de apertura</h2>
    <p class="muted" style="font-size:12px;margin:0 0 12px">
      Cargás el saldo acá, hacés clic en <strong>"Descargar saldos.csv actualizado"</strong>,
      reemplazás el archivo en <code>1_inputs/saldos/</code> y corrés <code>actualizar.bat</code>.
      Si la fecha + cuenta ya existe, se sobreescribe.
    </p>
    <form id="form-saldo" class="form-grid">
      <label>Fecha<input type="date" id="saldo-fecha" required></label>
      <label>Cuenta<select id="saldo-cuenta" required></select></label>
      <label>Saldo apertura (ARS)<input type="number" id="saldo-monto" step="0.01" required placeholder="Ej: 8500000"></label>
      <label>Notas (opcional)<input type="text" id="saldo-notas" placeholder="Ej: post pago AFIP"></label>
      <button type="submit" class="primary-btn">Agregar a la lista</button>
    </form>
    <div id="saldo-pending" style="margin-top:12px;display:none">
      <div style="background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:10px 14px;font-size:13px">
        <strong id="saldo-pending-count">0</strong> cambios pendientes (sin guardar al CSV).
        <button id="btn-descargar-saldos" class="accent-btn" style="margin-left:8px">⬇ Descargar saldos.csv actualizado</button>
        <button id="btn-descartar-cambios" style="margin-left:4px">Descartar</button>
      </div>
    </div>
  </div>
  <div class="panel">
    <h2>Histórico de saldos de apertura</h2>
    <div class="toolbar"><span class="muted" id="balance-count"></span></div>
    <div class="scroll-x"><table id="balance-table"><thead><tr><th>Fecha</th><th>Cuenta</th><th class="num">Saldo apertura</th><th>Notas</th><th>Origen</th></tr></thead><tbody></tbody></table></div>
  </div>
</section>

<section id="cashflow">
<!-- Selector de mes -->
<div class="panel" style="padding:10px 18px;margin-bottom:10px;">
  <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
    <button id="cf-mes-prev" style="font-size:18px;padding:3px 10px;">&larr;</button>
    <span id="cf-mes-label" style="font-size:17px;font-weight:700;color:var(--primary);min-width:160px;text-align:center;">—</span>
    <button id="cf-mes-next" style="font-size:18px;padding:3px 10px;">&rarr;</button>
    <div class="legend" style="margin-left:12px;">
      <span><span class="dot" style="background:#c0392b"></span>Egresos</span>
      <span><span class="dot" style="background:#0a8a5e"></span>Ingresos esperados</span>
      <span><span class="dot" style="background:#1A2D9C"></span>Ingresos reales</span>
    </div>
  </div>
</div>
<!-- KPIs -->
<div class="cards" style="margin-bottom:10px;">
  <div class="card danger"><div class="label">Egresos del mes</div><div class="value" id="cf-kpi-egr">—</div><div class="sub">Emitidos + proyectados</div></div>
  <div class="card success"><div class="label">Ingresos esperados</div><div class="value" id="cf-kpi-ing-est">—</div><div class="sub">Cargados manualmente</div></div>
  <div class="card" style="border-top-color:#1A2D9C"><div class="label">Ingresos reales</div><div class="value" id="cf-kpi-ing-real" style="color:#1A2D9C">—</div><div class="sub">Facturas cobradas</div></div>
  <div class="card" id="cf-bal-card"><div class="label">Balance del mes</div><div class="value" id="cf-kpi-bal">—</div><div class="sub">Ingresos − Egresos</div></div>
</div>
<!-- Timeline semanal -->
<div class="panel" style="margin-bottom:10px;">
  <h2>Posición semanal <span class="hint" id="cf-timeline-hint"></span></h2>
  <div class="scroll-x">
    <table id="cf-tl-table" style="min-width:580px;">
      <thead><tr>
        <th>Semana</th>
        <th class="num" style="color:#c0392b;">Egresos</th>
        <th class="num" style="color:#0a8a5e;">Ing. esperados</th>
        <th class="num" style="color:#1A2D9C;">Ing. reales</th>
        <th class="num">Balance</th>
        <th class="num">Acum. mes</th>
      </tr></thead>
      <tbody id="cf-tl-body"></tbody>
      <tfoot id="cf-tl-foot"></tfoot>
    </table>
  </div>
</div>

<!-- ===== DOS PANELES HORIZONTALES ===== -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px;">

  <!-- PANEL INGRESOS -->
  <div class="panel" style="border-top:4px solid #0a8a5e;">
    <h2 style="color:#0a8a5e;">&#x25B2; Ingresos esperados</h2>
    <!-- Formulario horizontal -->
    <div style="display:flex;gap:6px;align-items:flex-end;flex-wrap:wrap;margin-bottom:10px;padding:10px;background:var(--success-soft);border-radius:8px;">
      <div style="display:flex;flex-direction:column;gap:3px;">
        <span style="font-size:10px;color:var(--muted);font-weight:600;">CLIENTE</span>
        <select id="cf-ing-cliente" style="font-size:12px;padding:5px 8px;">
          <option value="OSPEVIC">OSPEVIC</option>
          <option value="OSPIF">OSPIF</option>
          <option value="OSPLYF">OSPLYF</option>
          <option value="OSSURRBAC">OSSURRBAC</option>
          <option value="AMSURRBAC">AMSURRBAC</option>
          <option value="FUND. BIENESTAR SIRELYF">FUND. BIENESTAR</option>
          <option value="COL. FARMACEUTICOS">COL. FARMAC.</option>
          <option value="UOM">UOM</option>
          <option value="PERSONAL MOSAISTA">PERSONAL MOSAISTA</option>
          <option value="OTRO">Otro...</option>
        </select>
      </div>
      <div style="display:flex;flex-direction:column;gap:3px;">
        <span style="font-size:10px;color:var(--muted);font-weight:600;">NOMBRE (si Otro)</span>
        <input type="text" id="cf-ing-nombre" placeholder="Nombre" style="width:110px;font-size:12px;padding:5px 8px;">
      </div>
      <div style="display:flex;flex-direction:column;gap:3px;">
        <span style="font-size:10px;color:var(--muted);font-weight:600;">MONTO</span>
        <input type="number" id="cf-ing-monto" placeholder="Ej: 50000000" style="width:130px;font-size:12px;padding:5px 8px;" step="100000">
      </div>
      <div style="display:flex;flex-direction:column;gap:3px;">
        <span style="font-size:10px;color:var(--muted);font-weight:600;">FECHA</span>
        <input type="date" id="cf-ing-fecha" style="font-size:12px;padding:5px 8px;">
      </div>
      <button class="primary-btn" id="cf-ing-add" style="background:#0a8a5e;border-color:#0a8a5e;align-self:flex-end;">+ Agregar</button>
    </div>
    <!-- Tabla de ingresos -->
    <div class="scroll-x">
      <table id="cf-ing-tbl" style="font-size:12px;">
        <thead><tr><th>Cliente</th><th>Fecha</th><th class="num">Monto</th><th>Origen</th><th></th></tr></thead>
        <tbody></tbody>
      </table>
    </div>
    <div style="margin-top:8px;display:flex;gap:8px;align-items:center;">
      <button id="cf-ing-download" class="accent-btn" style="font-size:11px;padding:5px 10px;">&#x21E9; Descargar CSV</button>
      <span class="muted" style="font-size:10px;">para guardar en CASH_FLOW_MANUAL.xlsx</span>
    </div>
  </div>

  <!-- PANEL GASTOS -->
  <div class="panel" style="border-top:4px solid #c0392b;">
    <h2 style="color:#c0392b;">&#x25BC; Gastos — Cheques proyectados</h2>
    <!-- Formulario horizontal cheques proyectados -->
    <div style="display:flex;gap:6px;align-items:flex-end;flex-wrap:wrap;margin-bottom:10px;padding:10px;background:var(--danger-soft);border-radius:8px;">
      <div style="display:flex;flex-direction:column;gap:3px;">
        <span style="font-size:10px;color:var(--muted);font-weight:600;">BENEFICIARIO</span>
        <input type="text" id="cf-chq-benef" placeholder="A quién" style="width:140px;font-size:12px;padding:5px 8px;">
      </div>
      <div style="display:flex;flex-direction:column;gap:3px;">
        <span style="font-size:10px;color:var(--muted);font-weight:600;">MONTO</span>
        <input type="number" id="cf-chq-monto" placeholder="Ej: 5000000" style="width:130px;font-size:12px;padding:5px 8px;" step="100000">
      </div>
      <div style="display:flex;flex-direction:column;gap:3px;">
        <span style="font-size:10px;color:var(--muted);font-weight:600;">FECHA</span>
        <input type="date" id="cf-chq-fecha" style="font-size:12px;padding:5px 8px;">
      </div>
      <button class="primary-btn" id="cf-chq-add" style="background:#c0392b;border-color:#c0392b;align-self:flex-end;">+ Agregar</button>
    </div>
    <!-- Cheques proyectados agregados -->
    <div class="scroll-x" style="margin-bottom:12px;">
      <table id="cf-chq-proj-tbl" style="font-size:12px;">
        <thead><tr><th>Beneficiario</th><th>Fecha</th><th class="num">Monto</th><th></th></tr></thead>
        <tbody></tbody>
      </table>
    </div>
    <!-- Cheques EMITIDOS del mes: 2 columnas x 15 días -->
    <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px;">Cheques emitidos del mes</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
      <div style="border:1px solid var(--border);border-radius:6px;padding:8px;">
        <div style="font-size:10px;font-weight:700;color:#c0392b;margin-bottom:4px;">Días 1 – 15</div>
        <table id="cf-chq-1-15" style="width:100%;font-size:11px;"><thead><tr><th>Fecha</th><th>Beneficiario</th><th class="num">Monto</th></tr></thead><tbody></tbody></table>
        <div id="cf-chq-1-15-total" style="text-align:right;font-weight:700;font-size:11px;color:#c0392b;margin-top:4px;border-top:1px solid var(--border);padding-top:3px;"></div>
      </div>
      <div style="border:1px solid var(--border);border-radius:6px;padding:8px;">
        <div style="font-size:10px;font-weight:700;color:#c0392b;margin-bottom:4px;">Días 16 – fin</div>
        <table id="cf-chq-16-fin" style="width:100%;font-size:11px;"><thead><tr><th>Fecha</th><th>Beneficiario</th><th class="num">Monto</th></tr></thead><tbody></tbody></table>
        <div id="cf-chq-16-fin-total" style="text-align:right;font-weight:700;font-size:11px;color:#c0392b;margin-top:4px;border-top:1px solid var(--border);padding-top:3px;"></div>
      </div>
    </div>
  </div>
</div>

<!-- Ingresos reales del mes -->
<div class="panel">
  <h2>Ingresos reales del mes <span class="hint">facturas cobradas registradas</span></h2>
  <div class="scroll-x"><table id="cf-real-tbl"><thead><tr><th>Fecha cobro</th><th>Nro</th><th>Cliente</th><th class="num">Monto cobrado</th></tr></thead><tbody></tbody></table></div>
</div>
</section>

</main>

<script id="state-data" type="application/json">{"cuentas": [{"id": "principal", "nombre": "Cuenta principal", "banco": "Galicia", "min_balance": 0}], "params": {"buffer": 0, "fciRate": 30.0, "caucionRate": 40.0}, "cheques": [{"N_CHEQUE": "00000985", "BENEFICIARIO": "AMPARAR S.R.L.", "FECHA_PAGO": "2026-11-03", "FECHA_EMISION": null, "IMPORTE": 1910311.9, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172V01GLWRNKJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00000961", "BENEFICIARIO": "TOMAS FRANCISCO RAMOS", "FECHA_PAGO": "2026-11-05", "FECHA_EMISION": null, "IMPORTE": 1375000.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6LEN8X4RRXY2M1Y", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001072", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2026-11-06", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RPQ2G76VR5J9GLY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001081", "BENEFICIARIO": "OJEDA Y GUERRA DE JOSE F OJEDA Y JUAN C", "FECHA_PAGO": "2026-11-06", "FECHA_EMISION": null, "IMPORTE": 402325.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "P68NK87XMVR2R7O", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001152", "BENEFICIARIO": "MUTUAL MEDICA RIO CUARTO", "FECHA_PAGO": "2026-11-06", "FECHA_EMISION": null, "IMPORTE": 810000.02, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27R5RXGJ27MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001003", "BENEFICIARIO": "CIRC P REHABILIT S MARTIN", "FECHA_PAGO": "2026-11-10", "FECHA_EMISION": null, "IMPORTE": 530920.0, "ESTADO_BANCO": "Repudiado", "ESTADO": "rechazado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "ZEPN6ER4ZOWNQ0M", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001247", "BENEFICIARIO": "COLEGIO PROF DE KINESIOLOGIA Y FISIOTER", "FECHA_PAGO": "2026-11-10", "FECHA_EMISION": null, "IMPORTE": 215000.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "LMDN3K74EGXNE7R", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001259", "BENEFICIARIO": "LABORATORIO DE RADIOISOTOPOS S.A.", "FECHA_PAGO": "2026-11-10", "FECHA_EMISION": null, "IMPORTE": 1387271.16, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4OGNY346KRM90L6", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001291", "BENEFICIARIO": "ASOC DE ANEST. ANALG. Y REANIMACION DE S", "FECHA_PAGO": "2026-11-10", "FECHA_EMISION": null, "IMPORTE": 2244622.5, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RPQ2GW66K1YNGLY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001272", "BENEFICIARIO": "SALUD INTEGRAL S A", "FECHA_PAGO": "2026-11-10", "FECHA_EMISION": null, "IMPORTE": 261997.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6DVNOZ1QP0125J8", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001253", "BENEFICIARIO": "ESTIX S.A.S.", "FECHA_PAGO": "2026-11-10", "FECHA_EMISION": null, "IMPORTE": 130216.57, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "EZ8NPVM8GXKN4KV", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001242", "BENEFICIARIO": "CLINICA PRIVADA INTEGRAL DE PSIQUIATRIA", "FECHA_PAGO": "2026-11-10", "FECHA_EMISION": null, "IMPORTE": 2209219.94, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GYKNXO4681KNMPR", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001292", "BENEFICIARIO": "CLINICA PRIVADA INTEGRAL DE PSIQUIATRIA", "FECHA_PAGO": "2026-11-10", "FECHA_EMISION": null, "IMPORTE": 2209219.93, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27Y11L5LN7MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001263", "BENEFICIARIO": "CLINICA PRIVADA DEAN FUNES S.R.L.", "FECHA_PAGO": "2026-11-10", "FECHA_EMISION": null, "IMPORTE": 2359002.3, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDQGZK809EXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001295", "BENEFICIARIO": "TOMAS FRANCISCO RAMOS", "FECHA_PAGO": "2026-11-10", "FECHA_EMISION": null, "IMPORTE": 1211854.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "P68NKXYG5JR9R7O", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001271", "BENEFICIARIO": "ROENTGEN SA", "FECHA_PAGO": "2026-11-10", "FECHA_EMISION": null, "IMPORTE": 345271.79, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GOW9MYXOGZ89EXD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001172", "BENEFICIARIO": "BARIATRICA S.A.", "FECHA_PAGO": "2026-11-14", "FECHA_EMISION": null, "IMPORTE": 1954174.7, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JXON1GGEMK79Z64", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001297", "BENEFICIARIO": "NEPHROS SRL", "FECHA_PAGO": "2026-11-14", "FECHA_EMISION": null, "IMPORTE": 8970000.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZQDPZY02DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001085", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2026-11-18", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDDX5DM0NEXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-02T135314.583.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001067", "BENEFICIARIO": "SERVICIOS MEDICOS SRL", "FECHA_PAGO": "2026-11-20", "FECHA_EMISION": null, "IMPORTE": 19747513.33, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G7V95Q6P5GM2EMP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001167", "BENEFICIARIO": "CLINICA PRIVADA CARAFFA SRL", "FECHA_PAGO": "2026-11-20", "FECHA_EMISION": null, "IMPORTE": 6712994.3, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZME5YLY9DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00000975", "BENEFICIARIO": "BAHIA CLIMA SA", "FECHA_PAGO": "2026-11-20", "FECHA_EMISION": null, "IMPORTE": 547319.78, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZE4O5VE2DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001161", "BENEFICIARIO": "MEDX SA", "FECHA_PAGO": "2026-11-20", "FECHA_EMISION": null, "IMPORTE": 4194277.45, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JQJMQVM2QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001061", "BENEFICIARIO": "INDUSMED SAS", "FECHA_PAGO": "2026-11-20", "FECHA_EMISION": null, "IMPORTE": 250000.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "EZ8NPPW8O34N4KV", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001112", "BENEFICIARIO": "INSTITUTO CONCI CARPINELLA SRL", "FECHA_PAGO": "2026-11-20", "FECHA_EMISION": null, "IMPORTE": 1328859.61, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6ZO9WJ3643KN5GP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001164", "BENEFICIARIO": "SERVICIOS MEDICOS SRL", "FECHA_PAGO": "2026-11-20", "FECHA_EMISION": null, "IMPORTE": 19668895.89, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172V07LY8RNKJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001086", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2026-11-21", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JQ5JQ832QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001087", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2026-11-27", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "Q619LRZDR8L97JZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001302", "BENEFICIARIO": "ASOC MEDICA DEL DPTO SAN MARTI", "FECHA_PAGO": "2026-11-27", "FECHA_EMISION": null, "IMPORTE": 12603580.33, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZQRRXDE2DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001298", "BENEFICIARIO": "ASOC MEDICA DEL DPTO SAN MARTI", "FECHA_PAGO": "2026-11-28", "FECHA_EMISION": null, "IMPORTE": 24494380.55, "ESTADO_BANCO": "Repudiado", "ESTADO": "rechazado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDQ46MMD9EXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001144", "BENEFICIARIO": "SANATORIO PARQUE S.A", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 977562.46, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RPQ2G71GX5G9GLY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001151", "BENEFICIARIO": "ARTRO S A", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 2680150.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4OGNYDE64K4N0L6", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001027", "BENEFICIARIO": "ECCO SA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 3963039.55, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6ZO9WJE7D41N5GP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001045", "BENEFICIARIO": "SANATORIO DEL SALVADOR PRIVADO SA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 5932997.17, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "V879438KQ7DNPEY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001111", "BENEFICIARIO": "CIRCULO MEDICO REG RIO III", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 319457.38, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "ZEPN6EP6Y6QNQ0M", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001125", "BENEFICIARIO": "ECCO SA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 3972058.5, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "Q619LR1E38Z97JZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001273", "BENEFICIARIO": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 7136798.41, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172VGKXPO02KJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001233", "BENEFICIARIO": "CENTRO DE BIOQUIMICOS REGIONAL DE RIO CU", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 323892.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RPQ2GWXG5VLNGLY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001170", "BENEFICIARIO": "PABLO GABRIEL MIGLIERINI", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 9663500.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4OGNYDQ5YRVN0L6", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001299", "BENEFICIARIO": "PABLO GABRIEL MIGLIERINI", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 4986000.01, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDQ8PE549EXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001095", "BENEFICIARIO": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 13671499.2, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZMR68R89DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001227", "BENEFICIARIO": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 7800000.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "LMDN3K74D3KNE7R", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001141", "BENEFICIARIO": "SANATORIO DEL SALVADOR PRIVADO SA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 2473485.68, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "LMDN3O547D69E7R", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001115", "BENEFICIARIO": "CLINICA PRIVADA COAT SRL", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 709540.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R4D6PDO9O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001138", "BENEFICIARIO": "RESONANCIA MAGNETI", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 2288262.98, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6ZO9WJ364Y7N5GP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001269", "BENEFICIARIO": "RESONANCIA MAGNETI", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 2300164.89, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6LEN818GM5G2M1Y", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001131", "BENEFICIARIO": "GRUPO OPTICO S.A.", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 250663.24, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "EZ8NPPJ8MG1N4KV", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001093", "BENEFICIARIO": "ASOCIACION DE MEDICOS PATOLOGOS Y CITOPA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 593940.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6LEN8W54MJ09M1Y", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001231", "BENEFICIARIO": "EL JUNCO SERVICIOS SOCIALES S.A.", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 622078.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RPQ2GWXGOLJNGLY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00000952", "BENEFICIARIO": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 6614405.95, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JXON1Q54Y672Z64", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00000902", "BENEFICIARIO": "CLINICA PRIVADA INTEGRAL DE PSIQUIATRIA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 3652533.9, "ESTADO_BANCO": "Repudiado", "ESTADO": "rechazado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JK1ZZ832QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001031", "BENEFICIARIO": "GPAL BIOQUIMICA CLINICA SAS", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 2469754.52, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GOW9MWJY3PY2EXD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001266", "BENEFICIARIO": "PARQUE SALUD S.A", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 148800.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "KYZ9Q0KRGLP9V50", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001303", "BENEFICIARIO": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 7780252.88, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6ZO9W76YEP325GP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001234", "BENEFICIARIO": "CENTRO PRIVADO TOMOGRAFIA COMPUTADA CORD", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 773090.58, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GOW9MYGR5KM9EXD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001053", "BENEFICIARIO": "UNIVERSIDAD NACIONAL DE CORDOBA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 356285.5, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "W612EMJ3PWW9GXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001108", "BENEFICIARIO": "CIRC P REHABILIT S MARTIN", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 549330.54, "ESTADO_BANCO": "Repudiado", "ESTADO": "rechazado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27R5465J27MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001114", "BENEFICIARIO": "FIDEICOMISO CHUTRO", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 1091547.01, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G7V95QY47YL2EMP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001168", "BENEFICIARIO": "SANATORIO MORRA SA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 406442.92, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GYKNXL3MYRXNMPR", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001240", "BENEFICIARIO": "CLINICA PRIVADA DEL SOL SA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 2755960.08, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6DVNOZP68YK25J8", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001257", "BENEFICIARIO": "INSTITUTO PRIVADO DE RADIOTERAPIA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 2389250.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "Q619L43E8W897JZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001148", "BENEFICIARIO": "UNIDAD DIGESTIVA BAISTROCCHI S.R.L.", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 1051050.8, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZMR68ZG9DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001149", "BENEFICIARIO": "UROLIT S.A.", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 889764.36, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RZP90M4WGOPNEGJ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001154", "BENEFICIARIO": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 14512988.13, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RZP90MW6K7PNEGJ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001128", "BENEFICIARIO": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 769371.82, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JQ18XVD2QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001245", "BENEFICIARIO": "CLINICA PRIVADA SANTA MARIA S.A", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 731537.8, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDQKLEJD9EXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00000710", "BENEFICIARIO": "FIDEICOMISO CHUTRO", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 4734073.04, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "W612EV1XEWW9GXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001226", "BENEFICIARIO": "ASOCIACION DE CLINICAS DEL NORTE PAMI", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 3966460.71, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RPQ2GWXG53LNGLY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001229", "BENEFICIARIO": "BARIATRICA S.A.", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 181392.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R8P6OR12O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001078", "BENEFICIARIO": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 11294197.38, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZMG115E9DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001248", "BENEFICIARIO": "COSEME SA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 153400.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JPX8VYM9QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001235", "BENEFICIARIO": "CIDI SA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 2604128.96, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JXON1WR43KP2Z64", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001001", "BENEFICIARIO": "CIPREM S.R.L.", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 3225681.02, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27RQY1XO27MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001089", "BENEFICIARIO": "AMPARAR S.R.L.", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 1819516.44, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "KYZ9QXL6G6R2V50", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001102", "BENEFICIARIO": "CENTRO PRIVADO TOMOGRAFIA COMPUTADA CORD", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 1045534.57, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "KYZ9QXL6GL62V50", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001105", "BENEFICIARIO": "CIPREM S.R.L.", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 5013861.28, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDD8LK8VNEXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001120", "BENEFICIARIO": "CLINICA PRIVADA JESUS MARIA DR. A.VIALE", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 1715571.89, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JQ18X1R2QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001097", "BENEFICIARIO": "CAMARA DE ENTIDADES DE SALUD", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 4582406.35, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GYKNXLQ64QONMPR", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001254", "BENEFICIARIO": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 1312533.77, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172VGP6R8R2KJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00000672", "BENEFICIARIO": "FIDEICOMISO CHUTRO", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 4734073.04, "ESTADO_BANCO": "Anulado", "ESTADO": "anulado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172VXOKGPR9KJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00000994", "BENEFICIARIO": "CE MO SA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 667609.59, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27RQYVDP27MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001265", "BENEFICIARIO": "OMED MEDICINA PRIVADA SRL", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 131254.16, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "LMDN3KJ075YNE7R", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001232", "BENEFICIARIO": "CE MO SA", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 1711752.59, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZQ86ZL02DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001129", "BENEFICIARIO": "FUNDACION CENTRO PREVENCION Y", "FECHA_PAGO": "2026-11-30", "FECHA_EMISION": null, "IMPORTE": 1200000.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JXON1G54R3V9Z64", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00000986", "BENEFICIARIO": "AMPARAR S.R.L.", "FECHA_PAGO": "2026-12-03", "FECHA_EMISION": null, "IMPORTE": 1910311.91, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172V01GLWDNKJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001176", "BENEFICIARIO": "MERCEDES LUISA DEL VALLE TABARES", "FECHA_PAGO": "2026-12-04", "FECHA_EMISION": null, "IMPORTE": 302500.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "Q619L4O3R5897JZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001296", "BENEFICIARIO": "SANATORIO PARQUE S.A", "FECHA_PAGO": "2026-12-05", "FECHA_EMISION": null, "IMPORTE": 5405556.54, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDQVJEME9EXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001294", "BENEFICIARIO": "BARIATRICA S.A.", "FECHA_PAGO": "2026-12-05", "FECHA_EMISION": null, "IMPORTE": 1992685.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "P68NKXYGMRK9R7O", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001267", "BENEFICIARIO": "POLICLINICO PRIVADO SAN LUCAS SA", "FECHA_PAGO": "2026-12-10", "FECHA_EMISION": null, "IMPORTE": 5788533.63, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27Y8M646N7MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001283", "BENEFICIARIO": "SCM MEDICAS SA", "FECHA_PAGO": "2026-12-10", "FECHA_EMISION": null, "IMPORTE": 371750.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RZP90RZXG4R2EGJ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001243", "BENEFICIARIO": "CLINICA PRIVADA INTEGRAL DE PSIQUIATRIA", "FECHA_PAGO": "2026-12-10", "FECHA_EMISION": null, "IMPORTE": 2209219.93, "ESTADO_BANCO": "Anulado", "ESTADO": "anulado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RZP90RGWOJ42EGJ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001342", "BENEFICIARIO": "ESTIX S.A.S.", "FECHA_PAGO": "2026-12-10", "FECHA_EMISION": null, "IMPORTE": 256221.69, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6DVNOZMP38K25J8", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001225", "BENEFICIARIO": "ASOCIACION DE BIOQUIMICOS DEL DEPARTAMEN", "FECHA_PAGO": "2026-12-10", "FECHA_EMISION": null, "IMPORTE": 3114089.99, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6ZO9W746W8125GP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001360", "BENEFICIARIO": "LABORATORIO DE RADIOISOTOPOS S.A.", "FECHA_PAGO": "2026-12-10", "FECHA_EMISION": null, "IMPORTE": 1177840.26, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R8OMQPV2O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001339", "BENEFICIARIO": "COLEGIO PROF DE KINESIOLOGIA Y FISIOTER", "FECHA_PAGO": "2026-12-10", "FECHA_EMISION": null, "IMPORTE": 424200.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "KYZ9Q07G8YV9V50", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001237", "BENEFICIARIO": "CLINICA MEDITERRANEA SALUD SA", "FECHA_PAGO": "2026-12-10", "FECHA_EMISION": null, "IMPORTE": 1314924.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27Y64OXPN7MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001321", "BENEFICIARIO": "CENTRO MEDICO ROENTGEN SRL", "FECHA_PAGO": "2026-12-10", "FECHA_EMISION": null, "IMPORTE": 252463.44, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JXON1W3L1172Z64", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001238", "BENEFICIARIO": "CLINICA PRIVADA COAT SRL", "FECHA_PAGO": "2026-12-10", "FECHA_EMISION": null, "IMPORTE": 134023.0, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "EZ8NPVM8GWRN4KV", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001246", "BENEFICIARIO": "COLEGIO MED REG DEL SUR DE CBA", "FECHA_PAGO": "2026-12-10", "FECHA_EMISION": null, "IMPORTE": 868267.92, "ESTADO_BANCO": "Pagado", "ESTADO": "acreditado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "Q619L43EJLX97JZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001369", "BENEFICIARIO": "ROENTGEN SA", "FECHA_PAGO": "2026-12-20", "FECHA_EMISION": null, "IMPORTE": 1276728.47, "ESTADO_BANCO": "DepÃ³sito en proceso", "ESTADO": "en_proceso_deposito", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GOW9MYLVMXQ9EXD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001165", "BENEFICIARIO": "SERVICIOS MEDICOS SRL", "FECHA_PAGO": "2026-12-20", "FECHA_EMISION": null, "IMPORTE": 19668895.9, "ESTADO_BANCO": "DepÃ³sito en proceso", "ESTADO": "en_proceso_deposito", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R4LZY1K9O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001325", "BENEFICIARIO": "CIRC P REHABILIT S MARTIN", "FECHA_PAGO": "2026-12-20", "FECHA_EMISION": null, "IMPORTE": 915550.9, "ESTADO_BANCO": "DepÃ³sito en proceso", "ESTADO": "en_proceso_deposito", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "Q619L4J06ZV97JZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001370", "BENEFICIARIO": "SALUD INTEGRAL S A", "FECHA_PAGO": "2026-12-20", "FECHA_EMISION": null, "IMPORTE": 346913.0, "ESTADO_BANCO": "DepÃ³sito en proceso", "ESTADO": "en_proceso_deposito", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDQEX56V9EXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001256", "BENEFICIARIO": "INSTITUTO CONCI CARPINELLA SRL", "FECHA_PAGO": "2026-12-20", "FECHA_EMISION": null, "IMPORTE": 1501037.98, "ESTADO_BANCO": "DepÃ³sito en proceso", "ESTADO": "en_proceso_deposito", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RZP90RGWOJ62EGJ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001385", "BENEFICIARIO": "PROMET S.R.L.", "FECHA_PAGO": "2026-12-20", "FECHA_EMISION": null, "IMPORTE": 1124412.0, "ESTADO_BANCO": "DepÃ³sito en proceso", "ESTADO": "en_proceso_deposito", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JXON1WQKVJP2Z64", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001386", "BENEFICIARIO": "G M AGRUPACION DE COLABORACION", "FECHA_PAGO": "2026-12-20", "FECHA_EMISION": null, "IMPORTE": 10177893.31, "ESTADO_BANCO": "DepÃ³sito en proceso", "ESTADO": "en_proceso_deposito", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6LEN81XE83O2M1Y", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001334", "BENEFICIARIO": "CLINICA PRIVADA INTEGRAL DE PSIQUIATRIA", "FECHA_PAGO": "2026-12-20", "FECHA_EMISION": null, "IMPORTE": 5203371.56, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GOW9MYLG75M9EXD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001284", "BENEFICIARIO": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 4149724.68, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27Y8M656N7MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001311", "BENEFICIARIO": "ASOCIACION DE CLINICAS DEL NORTE PAMI", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 5966938.6, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "EZ8NPVGQ4ZPN4KV", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001368", "BENEFICIARIO": "PROMET S.R.L.", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 949312.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "ZEPN6450VY49Q0M", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001363", "BENEFICIARIO": "CIDI SA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 897801.23, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "KYZ9Q07D3M69V50", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001351", "BENEFICIARIO": "GRUPO OPTICO S.A.", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 328680.06, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RPQ2GW5PZK0NGLY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001289", "BENEFICIARIO": "UNIVERSIDAD NACIONAL DE CORDOBA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 169701.95, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JXON1WVZR532Z64", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001337", "BENEFICIARIO": "COLEGIO DE PSICOLOGOS DE LA PROVINCIA DE", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 245616.0, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JPVXDE89QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001300", "BENEFICIARIO": "PABLO GABRIEL MIGLIERINI", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 9972000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZQRLZZG2DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001320", "BENEFICIARIO": "CE MO SA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 365509.44, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4OGNY3KG7VR90L6", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001275", "BENEFICIARIO": "SANATORIO DEL SALVADOR PRIVADO SA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 3153432.09, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GOW9MYXOGR89EXD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001304", "BENEFICIARIO": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 7780252.89, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R86Y1KV2O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001307", "BENEFICIARIO": "CLINICA PRIVADA CARAFFA SRL", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 8680721.53, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JXON1WJ4ZV72Z64", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001274", "BENEFICIARIO": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 7136798.41, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RPQ2GWEJX1MNGLY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001346", "BENEFICIARIO": "RESONANCIA MAGNETI", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 651432.21, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "V8794PRZ60J2PEY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001171", "BENEFICIARIO": "PABLO GABRIEL MIGLIERINI", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 4986000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RZP90M3Q0K6NEGJ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001367", "BENEFICIARIO": "POLICLINICO PRIVADO SAN LUCAS SA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 1259464.21, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "W612EER5KOG2GXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001130", "BENEFICIARIO": "GPAL BIOQUIMICA CLINICA SAS", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 844622.62, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "LMDN3O547E69E7R", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001330", "BENEFICIARIO": "FIDEICOMISO CHUTRO", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 131392.58, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G7V95X8D1MLNEMP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001309", "BENEFICIARIO": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 8060000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4OGNY3KG77R90L6", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001343", "BENEFICIARIO": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 1131819.74, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GYKNXO8ZP4PNMPR", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001090", "BENEFICIARIO": "AMPARAR S.R.L.", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 1819516.44, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6LEN8W54M5P9M1Y", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001126", "BENEFICIARIO": "ECCO SA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 3972058.5, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDD8LKM4NEXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001098", "BENEFICIARIO": "CE MO SA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 1106316.92, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZMR68689DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001388", "BENEFICIARIO": "SANATORIO PARQUE S.A", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 5711116.35, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R8LRKY12O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001278", "BENEFICIARIO": "CIPREM S.R.L.", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 12273281.36, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R8KWPDE2O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001106", "BENEFICIARIO": "CIPREM S.R.L.", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 5013861.3, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "Q619LR1E31V97JZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001377", "BENEFICIARIO": "SANATORIO PARQUE S.A", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 5711116.36, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JPV5J7Z9QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001331", "BENEFICIARIO": "CLINICA PRIVADA DE ESPECIALIDADES DE VIL", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 1173606.49, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RZP90RO817Y2EGJ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001251", "BENEFICIARIO": "ECCO SA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 4001874.25, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "V8794P74RGQ2PEY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001261", "BENEFICIARIO": "FIDEICOMISO CHUTRO", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 2022816.97, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZQKJ8OE2DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001236", "BENEFICIARIO": "CIRCULO MEDICO REG RIO III", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 1846270.6, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZQ86ZLY2DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001239", "BENEFICIARIO": "CLINICA PRIVADA DE LA CIUDAD SRL", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 312918.29, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G7V95X748KDNEMP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001230", "BENEFICIARIO": "CAMARA DE ENTIDADES DE SALUD", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 7732557.53, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6DVNOZP6MGG25J8", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001255", "BENEFICIARIO": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 1312533.77, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "P68NKXKQ0DK9R7O", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001264", "BENEFICIARIO": "IMAGENES MEDICAS SRL", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 820536.95, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6ZO9W7PZ43525GP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001290", "BENEFICIARIO": "UROLIT S.A.", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 652842.5, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RPQ2GWEJXGMNGLY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001288", "BENEFICIARIO": "UNIDAD DIGESTIVA BAISTROCCHI S.R.L.", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 1646740.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "Q619L4M731L97JZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001376", "BENEFICIARIO": "SANATORIO MORRA SA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 561022.59, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6LEN81ZLJMY2M1Y", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001371", "BENEFICIARIO": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 4257331.85, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27YKJ0LJN7MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001305", "BENEFICIARIO": "SERVICIOS MEDICOS SRL", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 19077881.77, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6ZO9W7Y6Z1K25GP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001364", "BENEFICIARIO": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 4755125.4, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDQEX5KG9EXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001079", "BENEFICIARIO": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 11294197.39, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172V0J11LRNKJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001348", "BENEFICIARIO": "G M AGRUPACION DE COLABORACION", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 6785262.21, "ESTADO_BANCO": "Repudiado", "ESTADO": "rechazado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172VGR35JK2KJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001287", "BENEFICIARIO": "SOLBO SAS", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 1918512.65, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "KYZ9Q0KRG6P9V50", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001319", "BENEFICIARIO": "EL JUNCO SERVICIOS SOCIALES S.A.", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 829263.36, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R8OXV0O2O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001335", "BENEFICIARIO": "CLINICA PRIVADA SANTA MARIA S.A", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 1218088.83, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R8OP0O12O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001228", "BENEFICIARIO": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 7800000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27Y64KQEN7MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001327", "BENEFICIARIO": "NEPHROS SRL", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 3986666.67, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "KYZ9Q07QZD69V50", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001258", "BENEFICIARIO": "INSTITUTO PRIVADO DE RADIOTERAPIA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 2389250.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6LEN81M4ZEO2M1Y", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001366", "BENEFICIARIO": "PARQUE SALUD S.A", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 223200.0, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GOW9MYLVMGP9EXD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001362", "BENEFICIARIO": "L.A.C.E. SA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 257978.98, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172VGR35KK2KJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001241", "BENEFICIARIO": "CLINICA PRIVADA DEL SOL SA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 2755960.09, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "ZEPN64Y65LW9Q0M", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001270", "BENEFICIARIO": "RESONANCIA MAGNETI", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 2300164.88, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "ZEPN64XDYPV9Q0M", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001312", "BENEFICIARIO": "COSEME SA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 279295.88, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "LMDN3KEV1Q5NE7R", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001155", "BENEFICIARIO": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 14512988.13, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "ZEPN6E6VR0ONQ0M", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001249", "BENEFICIARIO": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 2449607.71, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GOW9MYGRLDY9EXD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001293", "BENEFICIARIO": "ASOCIACION DE MEDICOS PATOLOGOS Y CITOPA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 224179.2, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "P68NKXYYZ1R9R7O", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001244", "BENEFICIARIO": "CLINICA PRIVADA JESUS MARIA DR. A.VIALE", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 653095.06, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JPX8VY89QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001224", "BENEFICIARIO": "ASOC DE ANEST. ANALG. Y REANIMACION DE S", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 2244622.5, "ESTADO_BANCO": "Anulado", "ESTADO": "anulado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDQKLM1E9EXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001142", "BENEFICIARIO": "SANATORIO DEL SALVADOR PRIVADO SA", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 2473485.69, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G7V95QY47GW2EMP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001268", "BENEFICIARIO": "PROMET S.R.L.", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 1124412.0, "ESTADO_BANCO": "Repudiado", "ESTADO": "rechazado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4OGNY3W04EY90L6", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001281", "BENEFICIARIO": "SANATORIO PARQUE S.A", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 2702778.27, "ESTADO_BANCO": "Anulado", "ESTADO": "anulado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JP7MX139QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001358", "BENEFICIARIO": "CENTRO PRIVADO TOMOGRAFIA COMPUTADA CORD", "FECHA_PAGO": "2026-12-31", "FECHA_EMISION": null, "IMPORTE": 2731934.64, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6LEN81ZLJPY2M1Y", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001389", "BENEFICIARIO": "TOMAS FRANCISCO RAMOS", "FECHA_PAGO": "2027-01-08", "FECHA_EMISION": null, "IMPORTE": 1262046.56, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4OGNY3QZ1ER90L6", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001381", "BENEFICIARIO": "SCM MEDICAS SA", "FECHA_PAGO": "2027-01-10", "FECHA_EMISION": null, "IMPORTE": 519844.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RZP90RO76Z52EGJ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001338", "BENEFICIARIO": "COLEGIO MED REG DEL SUR DE CBA", "FECHA_PAGO": "2027-01-10", "FECHA_EMISION": null, "IMPORTE": 1432214.11, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27YK67OPN7MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001336", "BENEFICIARIO": "CLINICA PRIVADA COAT SRL", "FECHA_PAGO": "2027-01-10", "FECHA_EMISION": null, "IMPORTE": 430862.6, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RPQ2GW5X0OJNGLY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001317", "BENEFICIARIO": "ASOCIACION DE BIOQUIMICOS DEL DEPARTAMEN", "FECHA_PAGO": "2027-01-10", "FECHA_EMISION": null, "IMPORTE": 3231606.94, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "V8794PR01DE2PEY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001401", "BENEFICIARIO": "INSTRUMED SAS", "FECHA_PAGO": "2027-01-11", "FECHA_EMISION": null, "IMPORTE": 170610.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "EZ8NP6XWLEP94KV", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001399", "BENEFICIARIO": "INDUSMED SAS", "FECHA_PAGO": "2027-01-17", "FECHA_EMISION": null, "IMPORTE": 170610.0, "ESTADO_BANCO": "Anulado", "ESTADO": "anulado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6LEN81Y88L02M1Y", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001356", "BENEFICIARIO": "INSTITUTO CONCI CARPINELLA SRL", "FECHA_PAGO": "2027-01-20", "FECHA_EMISION": null, "IMPORTE": 4583464.88, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G7V95X8VZ74NEMP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001387", "BENEFICIARIO": "G M AGRUPACION DE COLABORACION", "FECHA_PAGO": "2027-01-20", "FECHA_EMISION": null, "IMPORTE": 10177893.31, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4OGNY3QRWYM90L6", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001353", "BENEFICIARIO": "IMAGENES MEDICAS SRL", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 2057173.35, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZQZ0VG82DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001382", "BENEFICIARIO": "SOLBO SAS", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 2423384.88, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6DVNOZMJ7L425J8", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001252", "BENEFICIARIO": "ECCO SA", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 4001874.25, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GYKNXO4680XNMPR", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001359", "BENEFICIARIO": "INTERNATIONAL HEALTH SERVICES ARGENTINA", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 446832.15, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RZP90RO76ZY2EGJ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001222", "BENEFICIARIO": "AMPARAR S.R.L.", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 2010712.28, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "W612EEWDRLL2GXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001326", "BENEFICIARIO": "CIRCULO MEDICO REG RIO III", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 593063.5, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6LEN81ZPVLP2M1Y", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001328", "BENEFICIARIO": "NEPHROS SRL", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 3986666.67, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6ZO9W7WVMGK25GP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001322", "BENEFICIARIO": "CAMARA DE ENTIDADES DE SALUD", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 9495454.34, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDQEW4YV9EXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001384", "BENEFICIARIO": "UROLIT S.A.", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 1088841.56, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "KYZ9Q07D3K69V50", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001349", "BENEFICIARIO": "G M AGRUPACION DE COLABORACION", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 6785262.21, "ESTADO_BANCO": "Repudiado", "ESTADO": "rechazado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "KYZ9Q07D3G89V50", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001352", "BENEFICIARIO": "UNIVERSIDAD NACIONAL DE CORDOBA", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 686156.66, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JXON1W3O6LG2Z64", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001282", "BENEFICIARIO": "SANATORIO PARQUE S.A", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 2702778.27, "ESTADO_BANCO": "Anulado", "ESTADO": "anulado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZQKJ8RE2DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001250", "BENEFICIARIO": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 2449607.71, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDQKLEPD9EXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001372", "BENEFICIARIO": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 4257331.85, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "Q619L4JZDMV97JZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001383", "BENEFICIARIO": "UNIDAD DIGESTIVA BAISTROCCHI S.R.L.", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 1272529.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "EZ8NPVGLODPN4KV", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001332", "BENEFICIARIO": "CLINICA PRIVADA DE LA CIUDAD SRL", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 241202.53, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "LMDN3KE7LDKNE7R", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001345", "BENEFICIARIO": "FUNDACION FECUNDART", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 621108.8, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JPV5J7R9QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001260", "BENEFICIARIO": "GPAL BIOQUIMICA CLINICA SAS", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 1174059.14, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "KYZ9Q0G6YVV9V50", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001390", "BENEFICIARIO": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 11548242.2, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JPKK8O89QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001333", "BENEFICIARIO": "CLINICA PRIVADA JESUS MARIA DR. A.VIALE", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 1551924.47, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G7V95X87M8DNEMP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001301", "BENEFICIARIO": "PABLO GABRIEL MIGLIERINI", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 4986000.01, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172VGO8RRV2KJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001279", "BENEFICIARIO": "CIPREM S.R.L.", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 12273281.36, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G7V95X6L7YMNEMP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001379", "BENEFICIARIO": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 655814.8, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R8OMQKO2O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001262", "BENEFICIARIO": "FIDEICOMISO CHUTRO", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 2022816.97, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172VGKXPD02KJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001310", "BENEFICIARIO": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 8060000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27YKDZ7JN7MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001354", "BENEFICIARIO": "INDUSMED SAS", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 1245000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172VGR35K12KJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001091", "BENEFICIARIO": "AMPARAR S.R.L.", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 1819516.45, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "ZEPN6EP6YPQNQ0M", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001344", "BENEFICIARIO": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 1131819.73, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "ZEPN6450VM49Q0M", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001373", "BENEFICIARIO": "SANATORIO DEL SALVADOR PRIVADO SA", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 3675862.41, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JPV5JXZ9QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001316", "BENEFICIARIO": "ASOCIACION DE MEDICOS PATOLOGOS Y CITOPA", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 133044.4, "ESTADO_BANCO": "Emitido", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172VGRZDDV2KJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001318", "BENEFICIARIO": "BARIATRICA S.A.", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 183996.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JPVZ45R9QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001365", "BENEFICIARIO": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 4755125.31, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4MR2ZQZ0V8L2DEZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001285", "BENEFICIARIO": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 4149724.68, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDQGZKL09EXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001378", "BENEFICIARIO": "SANATORIO PARQUE S.A", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 5711116.35, "ESTADO_BANCO": "Anulado", "ESTADO": "anulado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "W612EER5KXG2GXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001347", "BENEFICIARIO": "RESONANCIA MAGNETI", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 651432.2, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4OGNY3KVZ4Q90L6", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001306", "BENEFICIARIO": "SERVICIOS MEDICOS SRL", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 19077881.77, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "V8794PM4J7E2PEY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001308", "BENEFICIARIO": "CLINICA PRIVADA CARAFFA SRL", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 8680721.53, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R8Y6WKO2O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001276", "BENEFICIARIO": "SANATORIO DEL SALVADOR PRIVADO SA", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 3153432.09, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "Q619L4M73EL97JZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001156", "BENEFICIARIO": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "FECHA_PAGO": "2027-01-31", "FECHA_EMISION": null, "IMPORTE": 14512988.15, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6LEN8W4JQL09M1Y", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001402", "BENEFICIARIO": "INSTRUMED SAS", "FECHA_PAGO": "2027-02-10", "FECHA_EMISION": null, "IMPORTE": 170610.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JXON1MKDOQ79Z64", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001400", "BENEFICIARIO": "INDUSMED SAS", "FECHA_PAGO": "2027-02-17", "FECHA_EMISION": null, "IMPORTE": 170610.0, "ESTADO_BANCO": "Anulado", "ESTADO": "anulado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GYKNXO5EEZWNMPR", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001357", "BENEFICIARIO": "INSTITUTO CONCI CARPINELLA SRL", "FECHA_PAGO": "2027-02-20", "FECHA_EMISION": null, "IMPORTE": 4583464.87, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "Q619L4JZD3397JZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001313", "BENEFICIARIO": "AMPARAR S.R.L.", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 3326410.74, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "P68NKX0V45P9R7O", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001223", "BENEFICIARIO": "AMPARAR S.R.L.", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 2010712.29, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JPX8E389QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001374", "BENEFICIARIO": "SANATORIO DEL SALVADOR PRIVADO SA", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 3675862.41, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "LMDN3KEQ6J5NE7R", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001355", "BENEFICIARIO": "INDUSMED SAS", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 1245000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JPV5JOR9QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001361", "BENEFICIARIO": "GPAL BIOQUIMICA CLINICA SAS", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 1595556.03, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "V8794PRZ67J2PEY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001380", "BENEFICIARIO": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 655814.81, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "XJE27YKJ08JN7MY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001280", "BENEFICIARIO": "CIPREM S.R.L.", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 12273281.36, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "LMDN3KJ074YNE7R", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001286", "BENEFICIARIO": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 4149724.68, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JWV9JP7MX439QMD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001277", "BENEFICIARIO": "SANATORIO DEL SALVADOR PRIVADO SA", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 3153432.08, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RZP90RZXG1R2EGJ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001323", "BENEFICIARIO": "CIPREM S.R.L.", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 6331530.45, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "ZEPN645M10Q9Q0M", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001329", "BENEFICIARIO": "NEPHROS SRL", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 3986666.66, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "JXON1W3L1O72Z64", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001350", "BENEFICIARIO": "G M AGRUPACION DE COLABORACION", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 6785262.2, "ESTADO_BANCO": "Repudiado", "ESTADO": "rechazado", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "P68NKX05LKR9R7O", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001391", "BENEFICIARIO": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 13193866.72, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "4OGNY3QQ6MM90L6", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001340", "BENEFICIARIO": "ECCO SA", "FECHA_PAGO": "2027-02-28", "FECHA_EMISION": null, "IMPORTE": 4362589.49, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "Q619L4J3G8897JZ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001177", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2027-03-03", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GYKNXO4ZDRQNMPR", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001178", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2027-03-05", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "ZEPN64Y0JRV9Q0M", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001179", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2027-03-09", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6LEN81MLDQG2M1Y", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001180", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2027-03-12", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R8PMG1E2O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001393", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2027-03-13", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6DVNOZZ8ZYG25J8", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001394", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2027-03-19", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6ZO9W77Y77125GP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001375", "BENEFICIARIO": "SANATORIO DEL SALVADOR PRIVADO SA", "FECHA_PAGO": "2027-03-31", "FECHA_EMISION": null, "IMPORTE": 3675862.41, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "EZ8NPVGLOMGN4KV", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001314", "BENEFICIARIO": "AMPARAR S.R.L.", "FECHA_PAGO": "2027-03-31", "FECHA_EMISION": null, "IMPORTE": 3326410.74, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "GOW9MYL167Q9EXD", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001324", "BENEFICIARIO": "CIPREM S.R.L.", "FECHA_PAGO": "2027-03-31", "FECHA_EMISION": null, "IMPORTE": 6331530.44, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "6DVNOZMW4J425J8", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001341", "BENEFICIARIO": "ECCO SA", "FECHA_PAGO": "2027-03-31", "FECHA_EMISION": null, "IMPORTE": 4362589.49, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G0QNDQEKYME9EXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001392", "BENEFICIARIO": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "FECHA_PAGO": "2027-03-31", "FECHA_EMISION": null, "IMPORTE": 13193866.72, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "O172VG776JD2KJ3", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001395", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2027-04-08", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "LMDN3KKDKOKNE7R", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001396", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2027-04-12", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "G7V95XXGXXDNEMP", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001397", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2027-04-15", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "W612EEEGEEL2GXY", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001398", "BENEFICIARIO": "SINEC SA", "FECHA_PAGO": "2027-04-21", "FECHA_EMISION": null, "IMPORTE": 5000000.0, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "MKX9R88Y8812O6W", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}, {"N_CHEQUE": "00001315", "BENEFICIARIO": "AMPARAR S.R.L.", "FECHA_PAGO": "2027-04-30", "FECHA_EMISION": null, "IMPORTE": 3326410.76, "ESTADO_BANCO": "Aceptado", "ESTADO": "pendiente", "BANCO": "BANCO DE GALICIA Y BUENOS AIRES S.A.U.", "ID_CHEQUE": "RZP90RO81VY2EGJ", "CUENTA_LIBRADORA": "00000049049", "ARCHIVO_ORIGEN": "ListadoChequesEmitidos - 2026-12-22T124422.620.csv", "TIPO": "emitido"}], "saldos": [{"FECHA": "2026-07-01", "CUENTA": "principal", "SALDO": 0.0, "NOTAS": "Base cero - ver saldo real en Galicia", "ARCHIVO_ORIGEN": "saldos.csv"}], "gastos": [], "inversiones": [], "movimientos": [], "points30": [{"date": "2026-12-22", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-23", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-24", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-25", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-26", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-27", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-28", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-29", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-30", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-31", "balance": -257021491.09, "inflow": 0, "outflow": 210940415.59, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "amount": 4149724.68, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ASOCIACION DE CLINICAS DEL NORTE PAMI", "amount": 5966938.6, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "PROMET S.R.L.", "amount": 949312.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CIDI SA", "amount": 897801.23, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "GRUPO OPTICO S.A.", "amount": 328680.06, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "UNIVERSIDAD NACIONAL DE CORDOBA", "amount": 169701.95, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "COLEGIO DE PSICOLOGOS DE LA PROVINCIA DE", "amount": 245616.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "PABLO GABRIEL MIGLIERINI", "amount": 9972000.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CE MO SA", "amount": 365509.44, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO DEL SALVADOR PRIVADO SA", "amount": 3153432.09, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "amount": 7780252.89, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA CARAFFA SRL", "amount": 8680721.53, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "amount": 7136798.41, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "RESONANCIA MAGNETI", "amount": 651432.21, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "PABLO GABRIEL MIGLIERINI", "amount": 4986000.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "POLICLINICO PRIVADO SAN LUCAS SA", "amount": 1259464.21, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "GPAL BIOQUIMICA CLINICA SAS", "amount": 844622.62, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "FIDEICOMISO CHUTRO", "amount": 131392.58, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "amount": 8060000.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "amount": 1131819.74, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "AMPARAR S.R.L.", "amount": 1819516.44, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ECCO SA", "amount": 3972058.5, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CE MO SA", "amount": 1106316.92, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO PARQUE S.A", "amount": 5711116.35, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CIPREM S.R.L.", "amount": 12273281.36, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CIPREM S.R.L.", "amount": 5013861.3, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO PARQUE S.A", "amount": 5711116.36, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA DE ESPECIALIDADES DE VIL", "amount": 1173606.49, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ECCO SA", "amount": 4001874.25, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "FIDEICOMISO CHUTRO", "amount": 2022816.97, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CIRCULO MEDICO REG RIO III", "amount": 1846270.6, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA DE LA CIUDAD SRL", "amount": 312918.29, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CAMARA DE ENTIDADES DE SALUD", "amount": 7732557.53, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "amount": 1312533.77, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "IMAGENES MEDICAS SRL", "amount": 820536.95, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "UROLIT S.A.", "amount": 652842.5, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "UNIDAD DIGESTIVA BAISTROCCHI S.R.L.", "amount": 1646740.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO MORRA SA", "amount": 561022.59, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "amount": 4257331.85, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SERVICIOS MEDICOS SRL", "amount": 19077881.77, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "amount": 4755125.4, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "amount": 11294197.39, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SOLBO SAS", "amount": 1918512.65, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "EL JUNCO SERVICIOS SOCIALES S.A.", "amount": 829263.36, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA SANTA MARIA S.A", "amount": 1218088.83, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "amount": 7800000.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "NEPHROS SRL", "amount": 3986666.67, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "INSTITUTO PRIVADO DE RADIOTERAPIA", "amount": 2389250.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "PARQUE SALUD S.A", "amount": 223200.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "L.A.C.E. SA", "amount": 257978.98, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA DEL SOL SA", "amount": 2755960.09, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "RESONANCIA MAGNETI", "amount": 2300164.88, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "COSEME SA", "amount": 279295.88, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "amount": 14512988.13, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "amount": 2449607.71, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ASOCIACION DE MEDICOS PATOLOGOS Y CITOPA", "amount": 224179.2, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA JESUS MARIA DR. A.VIALE", "amount": 653095.06, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO DEL SALVADOR PRIVADO SA", "amount": 2473485.69, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CENTRO PRIVADO TOMOGRAFIA COMPUTADA CORD", "amount": 2731934.64, "sign": -1}]}, {"date": "2027-01-01", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-02", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-03", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-04", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-05", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-06", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-07", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-08", "balance": -258283537.65, "inflow": 0, "outflow": 1262046.56, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "TOMAS FRANCISCO RAMOS", "amount": 1262046.56, "sign": -1}]}, {"date": "2027-01-09", "balance": -258283537.65, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-10", "balance": -263898065.3, "inflow": 0, "outflow": 5614527.65, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "SCM MEDICAS SA", "amount": 519844.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "COLEGIO MED REG DEL SUR DE CBA", "amount": 1432214.11, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA COAT SRL", "amount": 430862.6, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ASOCIACION DE BIOQUIMICOS DEL DEPARTAMEN", "amount": 3231606.94, "sign": -1}]}, {"date": "2027-01-11", "balance": -264068675.3, "inflow": 0, "outflow": 170610.0, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "INSTRUMED SAS", "amount": 170610.0, "sign": -1}]}, {"date": "2027-01-12", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-13", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-14", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-15", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-16", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-17", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-18", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-19", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-20", "balance": -278830033.49, "inflow": 0, "outflow": 14761358.190000001, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "INSTITUTO CONCI CARPINELLA SRL", "amount": 4583464.88, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "G M AGRUPACION DE COLABORACION", "amount": 10177893.31, "sign": -1}]}, {"date": "2027-01-21", "balance": -278830033.49, "inflow": 0, "outflow": 0, "events": []}], "points90": [{"date": "2026-12-22", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-23", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-24", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-25", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-26", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-27", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-28", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-29", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-30", "balance": -46081075.5, "inflow": 0, "outflow": 0, "events": []}, {"date": "2026-12-31", "balance": -257021491.09, "inflow": 0, "outflow": 210940415.59, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "amount": 4149724.68, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ASOCIACION DE CLINICAS DEL NORTE PAMI", "amount": 5966938.6, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "PROMET S.R.L.", "amount": 949312.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CIDI SA", "amount": 897801.23, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "GRUPO OPTICO S.A.", "amount": 328680.06, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "UNIVERSIDAD NACIONAL DE CORDOBA", "amount": 169701.95, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "COLEGIO DE PSICOLOGOS DE LA PROVINCIA DE", "amount": 245616.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "PABLO GABRIEL MIGLIERINI", "amount": 9972000.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CE MO SA", "amount": 365509.44, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO DEL SALVADOR PRIVADO SA", "amount": 3153432.09, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "amount": 7780252.89, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA CARAFFA SRL", "amount": 8680721.53, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "amount": 7136798.41, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "RESONANCIA MAGNETI", "amount": 651432.21, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "PABLO GABRIEL MIGLIERINI", "amount": 4986000.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "POLICLINICO PRIVADO SAN LUCAS SA", "amount": 1259464.21, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "GPAL BIOQUIMICA CLINICA SAS", "amount": 844622.62, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "FIDEICOMISO CHUTRO", "amount": 131392.58, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "amount": 8060000.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "amount": 1131819.74, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "AMPARAR S.R.L.", "amount": 1819516.44, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ECCO SA", "amount": 3972058.5, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CE MO SA", "amount": 1106316.92, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO PARQUE S.A", "amount": 5711116.35, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CIPREM S.R.L.", "amount": 12273281.36, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CIPREM S.R.L.", "amount": 5013861.3, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO PARQUE S.A", "amount": 5711116.36, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA DE ESPECIALIDADES DE VIL", "amount": 1173606.49, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ECCO SA", "amount": 4001874.25, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "FIDEICOMISO CHUTRO", "amount": 2022816.97, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CIRCULO MEDICO REG RIO III", "amount": 1846270.6, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA DE LA CIUDAD SRL", "amount": 312918.29, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CAMARA DE ENTIDADES DE SALUD", "amount": 7732557.53, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "amount": 1312533.77, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "IMAGENES MEDICAS SRL", "amount": 820536.95, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "UROLIT S.A.", "amount": 652842.5, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "UNIDAD DIGESTIVA BAISTROCCHI S.R.L.", "amount": 1646740.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO MORRA SA", "amount": 561022.59, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "amount": 4257331.85, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SERVICIOS MEDICOS SRL", "amount": 19077881.77, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "amount": 4755125.4, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "amount": 11294197.39, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SOLBO SAS", "amount": 1918512.65, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "EL JUNCO SERVICIOS SOCIALES S.A.", "amount": 829263.36, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA SANTA MARIA S.A", "amount": 1218088.83, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "amount": 7800000.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "NEPHROS SRL", "amount": 3986666.67, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "INSTITUTO PRIVADO DE RADIOTERAPIA", "amount": 2389250.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "PARQUE SALUD S.A", "amount": 223200.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "L.A.C.E. SA", "amount": 257978.98, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA DEL SOL SA", "amount": 2755960.09, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "RESONANCIA MAGNETI", "amount": 2300164.88, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "COSEME SA", "amount": 279295.88, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "amount": 14512988.13, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "amount": 2449607.71, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ASOCIACION DE MEDICOS PATOLOGOS Y CITOPA", "amount": 224179.2, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA JESUS MARIA DR. A.VIALE", "amount": 653095.06, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO DEL SALVADOR PRIVADO SA", "amount": 2473485.69, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CENTRO PRIVADO TOMOGRAFIA COMPUTADA CORD", "amount": 2731934.64, "sign": -1}]}, {"date": "2027-01-01", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-02", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-03", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-04", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-05", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-06", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-07", "balance": -257021491.09, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-08", "balance": -258283537.65, "inflow": 0, "outflow": 1262046.56, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "TOMAS FRANCISCO RAMOS", "amount": 1262046.56, "sign": -1}]}, {"date": "2027-01-09", "balance": -258283537.65, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-10", "balance": -263898065.3, "inflow": 0, "outflow": 5614527.65, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "SCM MEDICAS SA", "amount": 519844.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "COLEGIO MED REG DEL SUR DE CBA", "amount": 1432214.11, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA COAT SRL", "amount": 430862.6, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ASOCIACION DE BIOQUIMICOS DEL DEPARTAMEN", "amount": 3231606.94, "sign": -1}]}, {"date": "2027-01-11", "balance": -264068675.3, "inflow": 0, "outflow": 170610.0, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "INSTRUMED SAS", "amount": 170610.0, "sign": -1}]}, {"date": "2027-01-12", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-13", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-14", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-15", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-16", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-17", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-18", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-19", "balance": -264068675.3, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-20", "balance": -278830033.49, "inflow": 0, "outflow": 14761358.190000001, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "INSTITUTO CONCI CARPINELLA SRL", "amount": 4583464.88, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "G M AGRUPACION DE COLABORACION", "amount": 10177893.31, "sign": -1}]}, {"date": "2027-01-21", "balance": -278830033.49, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-22", "balance": -278830033.49, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-23", "balance": -278830033.49, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-24", "balance": -278830033.49, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-25", "balance": -278830033.49, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-26", "balance": -278830033.49, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-27", "balance": -278830033.49, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-28", "balance": -278830033.49, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-29", "balance": -278830033.49, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-30", "balance": -278830033.49, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-01-31", "balance": -419904656.69, "inflow": 0, "outflow": 141074623.2, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "IMAGENES MEDICAS SRL", "amount": 2057173.35, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SOLBO SAS", "amount": 2423384.88, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ECCO SA", "amount": 4001874.25, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "INTERNATIONAL HEALTH SERVICES ARGENTINA", "amount": 446832.15, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "AMPARAR S.R.L.", "amount": 2010712.28, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CIRCULO MEDICO REG RIO III", "amount": 593063.5, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "NEPHROS SRL", "amount": 3986666.67, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CAMARA DE ENTIDADES DE SALUD", "amount": 9495454.34, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "UROLIT S.A.", "amount": 1088841.56, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "UNIVERSIDAD NACIONAL DE CORDOBA", "amount": 686156.66, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "amount": 2449607.71, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "amount": 4257331.85, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "UNIDAD DIGESTIVA BAISTROCCHI S.R.L.", "amount": 1272529.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA DE LA CIUDAD SRL", "amount": 241202.53, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "FUNDACION FECUNDART", "amount": 621108.8, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "GPAL BIOQUIMICA CLINICA SAS", "amount": 1174059.14, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "amount": 11548242.2, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA JESUS MARIA DR. A.VIALE", "amount": 1551924.47, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "PABLO GABRIEL MIGLIERINI", "amount": 4986000.01, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CIPREM S.R.L.", "amount": 12273281.36, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "amount": 655814.8, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "FIDEICOMISO CHUTRO", "amount": 2022816.97, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "amount": 8060000.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "INDUSMED SAS", "amount": 1245000.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "AMPARAR S.R.L.", "amount": 1819516.45, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "amount": 1131819.73, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO DEL SALVADOR PRIVADO SA", "amount": 3675862.41, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ASOCIACION DE MEDICOS PATOLOGOS Y CITOPA", "amount": 133044.4, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "BARIATRICA S.A.", "amount": 183996.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "amount": 4755125.31, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "amount": 4149724.68, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "RESONANCIA MAGNETI", "amount": 651432.2, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SERVICIOS MEDICOS SRL", "amount": 19077881.77, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CLINICA PRIVADA CARAFFA SRL", "amount": 8680721.53, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO DEL SALVADOR PRIVADO SA", "amount": 3153432.09, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "amount": 14512988.15, "sign": -1}]}, {"date": "2027-02-01", "balance": -419904656.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-02", "balance": -419904656.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-03", "balance": -419904656.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-04", "balance": -419904656.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-05", "balance": -419904656.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-06", "balance": -419904656.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-07", "balance": -419904656.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-08", "balance": -419904656.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-09", "balance": -419904656.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-10", "balance": -420075266.69, "inflow": 0, "outflow": 170610.0, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "INSTRUMED SAS", "amount": 170610.0, "sign": -1}]}, {"date": "2027-02-11", "balance": -420075266.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-12", "balance": -420075266.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-13", "balance": -420075266.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-14", "balance": -420075266.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-15", "balance": -420075266.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-16", "balance": -420075266.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-17", "balance": -420075266.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-18", "balance": -420075266.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-19", "balance": -420075266.69, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-20", "balance": -424658731.56, "inflow": 0, "outflow": 4583464.87, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "INSTITUTO CONCI CARPINELLA SRL", "amount": 4583464.87, "sign": -1}]}, {"date": "2027-02-21", "balance": -424658731.56, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-22", "balance": -424658731.56, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-23", "balance": -424658731.56, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-24", "balance": -424658731.56, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-25", "balance": -424658731.56, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-26", "balance": -424658731.56, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-27", "balance": -424658731.56, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-02-28", "balance": -484619179.28, "inflow": 0, "outflow": 59960447.72, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "AMPARAR S.R.L.", "amount": 3326410.74, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "AMPARAR S.R.L.", "amount": 2010712.29, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO DEL SALVADOR PRIVADO SA", "amount": 3675862.41, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "INDUSMED SAS", "amount": 1245000.0, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "GPAL BIOQUIMICA CLINICA SAS", "amount": 1595556.03, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "amount": 655814.81, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CIPREM S.R.L.", "amount": 12273281.36, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "amount": 4149724.68, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SANATORIO DEL SALVADOR PRIVADO SA", "amount": 3153432.08, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "CIPREM S.R.L.", "amount": 6331530.45, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "NEPHROS SRL", "amount": 3986666.66, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "amount": 13193866.72, "sign": -1}, {"kind": "cheque", "type": "Cheque emitido", "concept": "ECCO SA", "amount": 4362589.49, "sign": -1}]}, {"date": "2027-03-01", "balance": -484619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-02", "balance": -484619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-03", "balance": -489619179.28, "inflow": 0, "outflow": 5000000.0, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "SINEC SA", "amount": 5000000.0, "sign": -1}]}, {"date": "2027-03-04", "balance": -489619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-05", "balance": -494619179.28, "inflow": 0, "outflow": 5000000.0, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "SINEC SA", "amount": 5000000.0, "sign": -1}]}, {"date": "2027-03-06", "balance": -494619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-07", "balance": -494619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-08", "balance": -494619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-09", "balance": -499619179.28, "inflow": 0, "outflow": 5000000.0, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "SINEC SA", "amount": 5000000.0, "sign": -1}]}, {"date": "2027-03-10", "balance": -499619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-11", "balance": -499619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-12", "balance": -504619179.28, "inflow": 0, "outflow": 5000000.0, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "SINEC SA", "amount": 5000000.0, "sign": -1}]}, {"date": "2027-03-13", "balance": -509619179.28, "inflow": 0, "outflow": 5000000.0, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "SINEC SA", "amount": 5000000.0, "sign": -1}]}, {"date": "2027-03-14", "balance": -509619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-15", "balance": -509619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-16", "balance": -509619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-17", "balance": -509619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-18", "balance": -509619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-19", "balance": -514619179.28, "inflow": 0, "outflow": 5000000.0, "events": [{"kind": "cheque", "type": "Cheque emitido", "concept": "SINEC SA", "amount": 5000000.0, "sign": -1}]}, {"date": "2027-03-20", "balance": -514619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-21", "balance": -514619179.28, "inflow": 0, "outflow": 0, "events": []}, {"date": "2027-03-22", "balance": -514619179.28, "inflow": 0, "outflow": 0, "events": []}], "shortfalls": [{"date": "2026-12-22", "deficit": 46081075.5, "balance": -46081075.5}, {"date": "2026-12-23", "deficit": 46081075.5, "balance": -46081075.5}, {"date": "2026-12-24", "deficit": 46081075.5, "balance": -46081075.5}, {"date": "2026-12-25", "deficit": 46081075.5, "balance": -46081075.5}, {"date": "2026-12-26", "deficit": 46081075.5, "balance": -46081075.5}, {"date": "2026-12-27", "deficit": 46081075.5, "balance": -46081075.5}, {"date": "2026-12-28", "deficit": 46081075.5, "balance": -46081075.5}, {"date": "2026-12-29", "deficit": 46081075.5, "balance": -46081075.5}, {"date": "2026-12-30", "deficit": 46081075.5, "balance": -46081075.5}, {"date": "2026-12-31", "deficit": 257021491.09, "balance": -257021491.09}, {"date": "2027-01-01", "deficit": 257021491.09, "balance": -257021491.09}, {"date": "2027-01-02", "deficit": 257021491.09, "balance": -257021491.09}, {"date": "2027-01-03", "deficit": 257021491.09, "balance": -257021491.09}, {"date": "2027-01-04", "deficit": 257021491.09, "balance": -257021491.09}, {"date": "2027-01-05", "deficit": 257021491.09, "balance": -257021491.09}, {"date": "2027-01-06", "deficit": 257021491.09, "balance": -257021491.09}, {"date": "2027-01-07", "deficit": 257021491.09, "balance": -257021491.09}, {"date": "2027-01-08", "deficit": 258283537.65, "balance": -258283537.65}, {"date": "2027-01-09", "deficit": 258283537.65, "balance": -258283537.65}, {"date": "2027-01-10", "deficit": 263898065.3, "balance": -263898065.3}, {"date": "2027-01-11", "deficit": 264068675.3, "balance": -264068675.3}, {"date": "2027-01-12", "deficit": 264068675.3, "balance": -264068675.3}, {"date": "2027-01-13", "deficit": 264068675.3, "balance": -264068675.3}, {"date": "2027-01-14", "deficit": 264068675.3, "balance": -264068675.3}, {"date": "2027-01-15", "deficit": 264068675.3, "balance": -264068675.3}, {"date": "2027-01-16", "deficit": 264068675.3, "balance": -264068675.3}, {"date": "2027-01-17", "deficit": 264068675.3, "balance": -264068675.3}, {"date": "2027-01-18", "deficit": 264068675.3, "balance": -264068675.3}, {"date": "2027-01-19", "deficit": 264068675.3, "balance": -264068675.3}, {"date": "2027-01-20", "deficit": 278830033.49, "balance": -278830033.49}, {"date": "2027-01-21", "deficit": 278830033.49, "balance": -278830033.49}], "surplus_windows": [], "info_corrida": {"fecha": "22/12/2026 13:46", "saldos": 1, "cheques": 251, "gastos": 0, "inversiones": 0, "movimientos": 0, "shortfalls": 31, "surplus_windows": 0}, "today": "2026-12-22", "status_labels": {"pendiente": "Pendiente", "en_proceso_deposito": "En proceso depósito", "acreditado": "Acreditado", "rechazado": "Rechazado", "anulado": "Anulado"}, "cash_flow": {"facturas": [{"fecha": "2026-05-01", "numero": "55", "cliente": "OSSURRBAC", "concepto": "Error Monto - Servicios prestacionales", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-01", "numero": "612", "cliente": "AMSURRBAC", "concepto": "Capita correspondiente al mes de", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": "2026-06-15", "cobrada": true, "monto_efectivo": 2827915.2}, {"fecha": "2026-05-01", "numero": "613", "cliente": "AMSURRBAC", "concepto": "Capita correspondiente al mes de", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-01", "numero": "614", "cliente": "OSPEVIC", "concepto": "Capitas mensuales periodo Abril 2026", "total": 198672293.4, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 198672293.4}, {"fecha": "2026-05-01", "numero": "615", "cliente": "OSSURRBAC", "concepto": "Servicios prestacionales ecografo Abril", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-01", "numero": "616", "cliente": "OSSURRBAC", "concepto": "Capita correspondiente al mes de Abril", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-01", "numero": "617", "cliente": "OSPLYF", "concepto": "Capita correspondiente al mes de Abril", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-01", "numero": "618", "cliente": "OSPLYF", "concepto": "Capita correspondiente al mes de Abril", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-01", "numero": "619", "cliente": "UOM", "concepto": "Servicios medico prestacionales", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-01", "numero": "620", "cliente": "OSSURRBAC", "concepto": "Servicios prestacionales", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-01", "numero": "621", "cliente": "OSSURRBAC", "concepto": "Servicios prestacionales", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-05", "numero": "56", "cliente": "OSPLYF", "concepto": "Extra Capita_ OSPLYFC Andrada", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-05", "numero": "78", "cliente": "OSPIF", "concepto": "Extra Capita_OSPIF CEBALLOS Nahir", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-05", "numero": "79", "cliente": "OSPIF", "concepto": "EXTRA CAPITA OSPIF_RODRIGUEZ ANALIA", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-05", "numero": "622", "cliente": "OSPLYF", "concepto": "Extra capita prestaciones", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-05", "numero": "623", "cliente": "OSPEVIC", "concepto": "Extra Capita. SEGOVIA JOSE", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-05", "numero": "624", "cliente": "OSPLYF", "concepto": "Extra Capita_ OSPLYFC Andrada", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-05", "numero": "625", "cliente": "OSPLYF", "concepto": "Extra Capita_ OSPLYFC Andrada", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-05", "numero": "626", "cliente": "OSPLYF", "concepto": "Honorarios por servicio de auditoria de", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-10", "numero": "627", "cliente": "OSPEVIC", "concepto": "Refuerzo de capita correspondiente al", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-10", "numero": "628", "cliente": "OSPEVIC", "concepto": "Refuerzo de capita correspondiente al", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-10", "numero": "80", "cliente": "OSPIF", "concepto": "Servicios prestacionales y de auditoria medica", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-10", "numero": "81", "cliente": "OSPIF", "concepto": "Servicios prestacionales y de auditoria medica", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-11", "numero": "82", "cliente": "OSPIF", "concepto": "Servicios medico asistenciales correspondientes", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-18", "numero": "8", "cliente": "OSPIF", "concepto": "Extra Capita OSPIF HEMODIALISIS PAZ JUAN", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-18", "numero": "9", "cliente": "OSPIF", "concepto": "Extra Capita OSPIF GARCIA FERNANDA", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-18", "numero": "85", "cliente": "OSPIF", "concepto": "Extra Capita_OSPIF HEMODIALISIS PAZ JUAN", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-18", "numero": "86", "cliente": "OSPIF", "concepto": "Extra Capita OSPIF GARCIA FERNANDA", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-21", "numero": "87", "cliente": "OSPIF", "concepto": "Extra Capita OSPIF_Ceballos Nahir", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-21", "numero": "89", "cliente": "OSPIF", "concepto": "Extra Capita OSPIF HEMODIALISIS PAZ JUAN", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-21", "numero": "90", "cliente": "OSPIF", "concepto": "Extra Capita OSPIF GARCIA FERNANDA", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-11", "numero": "7", "cliente": "OSPIF", "concepto": "Adherente - 29045931- Garcia Karina Andrea -", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-11", "numero": "83", "cliente": "OSPIF", "concepto": "Servicios medico asistenciales correspondientes", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-11", "numero": "84", "cliente": "OSPIF", "concepto": "Honorarios por caso 1: DIAZ Juan Bautista //", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-11", "numero": "629", "cliente": "FUNDACION BIENESTAR SIRELYF", "concepto": "Servicios prestacionales", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-15", "numero": "630", "cliente": "FUNDACION BIENESTAR SIRELYF", "concepto": "Servicios Prestacionales", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-18", "numero": "631", "cliente": "OSPLYF", "concepto": "Extra Capita - Atencion PROMET SRL", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-18", "numero": "632", "cliente": "OSSURRBAC", "concepto": "Extra Capita - Atencion PROMET SRL", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-19", "numero": "57", "cliente": "OSPEVIC", "concepto": "Extra Capita Lujan Gabriel Ricardo -", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-19", "numero": "58", "cliente": "OSPEVIC", "concepto": "Extra Capita internacion - MOYANO", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-05-21", "numero": "88", "cliente": "OSPIF", "concepto": "Extra Capita OSPIF_Pellegrini Aldo", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-21", "numero": "91", "cliente": "OSPIF", "concepto": "Capita correspondiente al mes de Marzo de", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-05-25", "numero": "92", "cliente": "OSPIF", "concepto": "Capita correspondiente al mes de Abril de 2026.", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "59", "cliente": "AMSURRBAC", "concepto": "Capita correspondiente al mes de", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "60", "cliente": "AMSURRBAC", "concepto": "Capita correspondiente al mes de", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "633", "cliente": "OSPLYF", "concepto": "Capita correspondiente al mes de", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "634", "cliente": "OSSURRBAC", "concepto": "Capita correspondiente al mes de", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "635", "cliente": "OSSURRBAC", "concepto": "Servicios prestacionales ecografo", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "636", "cliente": "OSPEVIC", "concepto": "Capitas mensuales periodo Mayo", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "637", "cliente": "AMSURRBAC", "concepto": "Capita correspondiente al mes de", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "638", "cliente": "AMSURRBAC", "concepto": "Capita correspondiente al mes de", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "639", "cliente": "AMSURRBAC", "concepto": "Capita correspondiente al mes de", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "640", "cliente": "AMSURRBAC", "concepto": "Capita correspondiente al mes de", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "641", "cliente": "OSPLYF", "concepto": "Honorarios por servicio de auditoria de", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "642", "cliente": "OSPEVIC", "concepto": "Capitas mensuales periodo Mayo", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "93", "cliente": "OSPIF", "concepto": "Servicios medico asistenciales correspondientes", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "94", "cliente": "OSPIF", "concepto": "Honorarios por caso 1: DIAZ Juan Bautista //", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "95", "cliente": "OSPIF", "concepto": "Servicios medico asistenciales correspondientes", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "643", "cliente": "OSSURRBAC", "concepto": "Servicios prestacionales", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-01", "numero": "644", "cliente": "UOM", "concepto": "Servicios medico prestacionales", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-03", "numero": "645", "cliente": "OSPLYF", "concepto": "Extra Capita prestaciones", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-03", "numero": "646", "cliente": "OBRA SOCIAL DEL PERSONAL MOSAI", "concepto": "Servicios prestacionales", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-03", "numero": "647", "cliente": "OSPLYF", "concepto": "Servicios prestacionales Telemedicina", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-05", "numero": "649", "cliente": "OSSURRBAC", "concepto": "Extra Capita - Laguna Pablo", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-05", "numero": "650", "cliente": "OSPEVIC", "concepto": "Extra Capita. GUZMAN ALEX", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-05", "numero": "98", "cliente": "OSPIF", "concepto": "Extra Capita OSPIF HEMODIALISIS PAZ JUAN", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-10", "numero": "651", "cliente": "OSPEVIC", "concepto": "Refuerzo de capita correspondiente al", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-10", "numero": "652", "cliente": "OSPEVIC", "concepto": "Refuerzo de capita correspondiente al", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-16", "numero": "653", "cliente": "FUNDACION BIENESTAR SIRELYF", "concepto": "Servicios prestacionales", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-17", "numero": "99", "cliente": "OSPIF", "concepto": "Extra Capita OSPIF_BRITOS DYLAN GABRIEL", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-17", "numero": "100", "cliente": "OSPIF", "concepto": "Extra Capita OSPIF_ACUNA RAMONA-", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-17", "numero": "101", "cliente": "OSPIF", "concepto": "Capita correspondiente al mes de Mayo de", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-17", "numero": "654", "cliente": "OSPLYF", "concepto": "Extra Capita - Sanatorio Allende", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-17", "numero": "655", "cliente": "OSPLYF", "concepto": "Extra Capita - TRASLADO POR", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-18", "numero": "102", "cliente": "OSPIF", "concepto": "Extra Capita OSPIF_RIOS SCHEFER", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-18", "numero": "656", "cliente": "COLEGIO DE FARMACEUTICOS DE LA", "concepto": "Servicios prestacionales", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-18", "numero": "657", "cliente": "COLEGIO DE FARMACEUTICOS DE LA", "concepto": "Servicios prestacionales", "total": 0.0, "estado_cobro": "Cobrada", "fecha_cobro": null, "cobrada": true, "monto_efectivo": 0.0}, {"fecha": "2026-06-25", "numero": "103", "cliente": "OSPIF", "concepto": "Extra Capita OSPIF_RICHET CLAUDIA", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-26", "numero": "658", "cliente": "OSPLYF", "concepto": "Extra Capita OSPLYFC_LAZOS JUAN", "total": 0.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 0.0}, {"fecha": "2026-06-30", "numero": "104", "cliente": "OSPIF", "concepto": "", "total": 59036504.54, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 59036504.54}, {"fecha": "2026-07-01", "numero": "105", "cliente": "OSPIF", "concepto": "", "total": 108307602.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 108307602.0}, {"fecha": "2026-07-01", "numero": "659", "cliente": "OSPLYF", "concepto": "", "total": 19942181.04, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 19942181.04}, {"fecha": "2026-07-01", "numero": "664", "cliente": "OSPEVIC", "concepto": "", "total": 202044030.23, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 202044030.23}, {"fecha": "2026-07-01", "numero": "660", "cliente": "OSSURRBAC", "concepto": "", "total": 7322835.15, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 7322835.15}, {"fecha": "2026-07-01", "numero": "661", "cliente": "OSSURRBAC", "concepto": "", "total": 4492890.86, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 4492890.86}, {"fecha": "2026-07-01", "numero": "662", "cliente": "AMSURRBAC", "concepto": "", "total": 3167247.6, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 3167247.6}, {"fecha": "2026-07-01", "numero": "663", "cliente": "AMSURRBAC", "concepto": "", "total": 3321537.12, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 3321537.12}, {"fecha": "2026-07-01", "numero": "665", "cliente": "OSPLYF", "concepto": "", "total": 2925766.88, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 2925766.88}, {"fecha": "2026-07-02", "numero": "110", "cliente": "OSPIF", "concepto": "", "total": 4947281.06, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 4947281.06}, {"fecha": "2026-07-02", "numero": "106", "cliente": "OSPIF", "concepto": "", "total": 7347422.75, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 7347422.75}, {"fecha": "2026-07-02", "numero": "107", "cliente": "OSPIF", "concepto": "", "total": 7347422.75, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 7347422.75}, {"fecha": "2026-07-02", "numero": "108", "cliente": "OSPIF", "concepto": "", "total": 5600000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 5600000.0}, {"fecha": "2026-07-02", "numero": "109", "cliente": "OSPIF", "concepto": "", "total": 8977254.16, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 8977254.16}, {"fecha": "2026-07-02", "numero": "666", "cliente": "UOM", "concepto": "", "total": 7374506.62, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 7374506.62}, {"fecha": "2026-07-06", "numero": "667", "cliente": "OSPLYF", "concepto": "", "total": 12480000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 12480000.0}, {"fecha": "2026-07-10", "numero": "668", "cliente": "OSSURRBAC", "concepto": "", "total": 3250000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 3250000.0}, {"fecha": "2026-07-10", "numero": "669", "cliente": "OSPEVIC", "concepto": "", "total": 6000000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 6000000.0}, {"fecha": "2026-07-10", "numero": "670", "cliente": "OSPEVIC", "concepto": "", "total": 6000000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 6000000.0}, {"fecha": "2026-07-15", "numero": "111", "cliente": "OSPIF", "concepto": "", "total": 517500.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 517500.0}, {"fecha": "2026-07-17", "numero": "112", "cliente": "OSPIF", "concepto": "", "total": 3887000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 3887000.0}, {"fecha": "2026-07-17", "numero": "671", "cliente": "OBRA SOCIAL DEL PERSONAL MOSAI", "concepto": "", "total": 11845329.66, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 11845329.66}, {"fecha": "2026-07-20", "numero": "113", "cliente": "PUNTO ESTETICA S. A.", "concepto": "", "total": 2690100.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 2690100.0}, {"fecha": "2026-07-21", "numero": "673", "cliente": "OSPLYF", "concepto": "", "total": 3262200.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 3262200.0}, {"fecha": "2026-07-21", "numero": "672", "cliente": "OSPLYF", "concepto": "", "total": 283075.42, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 283075.42}, {"fecha": "2026-07-21", "numero": "674", "cliente": "OSPLYF", "concepto": "", "total": 3262200.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 3262200.0}, {"fecha": "2026-07-22", "numero": "675", "cliente": "FUNDACION BIENESTAR SIRELYF", "concepto": "", "total": 17000000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 17000000.0}, {"fecha": "2026-07-23", "numero": "114", "cliente": "OSPIF", "concepto": "", "total": 51943736.07, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 51943736.07}, {"fecha": "2026-07-29", "numero": "676", "cliente": "OSSURRBAC", "concepto": "", "total": 287500.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 287500.0}, {"fecha": "2026-07-31", "numero": "2", "cliente": "MVA S.A.", "concepto": "", "total": 10.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 10.0}, {"fecha": "2026-07-31", "numero": "1", "cliente": "MVA S.A.", "concepto": "", "total": 10.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 10.0}, {"fecha": "2026-07-31", "numero": "1", "cliente": "MVA S.A.", "concepto": "", "total": 10.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 10.0}, {"fecha": "2026-07-31", "numero": "2", "cliente": "MVA S.A.", "concepto": "", "total": 10.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 10.0}, {"fecha": "2026-08-01", "numero": "679", "cliente": "OSPEVIC", "concepto": "", "total": 7685000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 7685000.0}, {"fecha": "2026-08-01", "numero": "680", "cliente": "OSPEVIC", "concepto": "", "total": 11998436.45, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 11998436.45}, {"fecha": "2026-08-01", "numero": "681", "cliente": "OSPEVIC", "concepto": "", "total": 1367260.99, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 1367260.99}, {"fecha": "2026-08-01", "numero": "677", "cliente": "OSPLYF", "concepto": "", "total": 20364394.56, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 20364394.56}, {"fecha": "2026-08-01", "numero": "682", "cliente": "OSPEVIC", "concepto": "", "total": 7081521.29, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 7081521.29}, {"fecha": "2026-08-01", "numero": "683", "cliente": "OSPEVIC", "concepto": "", "total": 199609463.9, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 199609463.9}, {"fecha": "2026-08-01", "numero": "678", "cliente": "OSPEVIC", "concepto": "", "total": 907972.71, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 907972.71}, {"fecha": "2026-08-01", "numero": "689", "cliente": "OSSURRBAC", "concepto": "", "total": 4856815.02, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 4856815.02}, {"fecha": "2026-08-01", "numero": "690", "cliente": "UOM", "concepto": "", "total": 7374506.62, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 7374506.62}, {"fecha": "2026-08-01", "numero": "684", "cliente": "OSPLYF", "concepto": "", "total": 3262200.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 3262200.0}, {"fecha": "2026-08-01", "numero": "685", "cliente": "OSPLYF", "concepto": "", "total": 3262200.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 3262200.0}, {"fecha": "2026-08-01", "numero": "686", "cliente": "AMSURRBAC", "concepto": "", "total": 3167247.6, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 3167247.6}, {"fecha": "2026-08-01", "numero": "688", "cliente": "OSSURRBAC", "concepto": "", "total": 7099426.62, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 7099426.62}, {"fecha": "2026-08-01", "numero": "687", "cliente": "AMSURRBAC", "concepto": "", "total": 3321537.12, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 3321537.12}, {"fecha": "2026-08-01", "numero": "61", "cliente": "OSPEVIC", "concepto": "", "total": 7685000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 7685000.0}, {"fecha": "2026-08-01", "numero": "62", "cliente": "OSPEVIC", "concepto": "", "total": 5070510.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 5070510.0}, {"fecha": "2026-08-03", "numero": "691", "cliente": "OSPEVIC", "concepto": "", "total": 5070510.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 5070510.0}, {"fecha": "2026-08-03", "numero": "693", "cliente": "OSPEVIC", "concepto": "", "total": 4783500.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 4783500.0}, {"fecha": "2026-08-03", "numero": "694", "cliente": "OSSURRBAC", "concepto": "", "total": 3250000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 3250000.0}, {"fecha": "2026-08-03", "numero": "692", "cliente": "OSPEVIC", "concepto": "", "total": 7250000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 7250000.0}, {"fecha": "2026-08-04", "numero": "116", "cliente": "OSPIF", "concepto": "", "total": 8977254.16, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 8977254.16}, {"fecha": "2026-08-04", "numero": "119", "cliente": "OSPIF", "concepto": "", "total": 71756.88, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 71756.88}, {"fecha": "2026-08-04", "numero": "120", "cliente": "OSPIF", "concepto": "", "total": 154905.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 154905.0}, {"fecha": "2026-08-04", "numero": "117", "cliente": "OSPIF", "concepto": "", "total": 910644.88, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 910644.88}, {"fecha": "2026-08-04", "numero": "118", "cliente": "OSPIF", "concepto": "", "total": 258750.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 258750.0}, {"fecha": "2026-08-04", "numero": "115", "cliente": "OSPIF", "concepto": "", "total": 5600000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 5600000.0}, {"fecha": "2026-08-05", "numero": "695", "cliente": "COLEGIO DE FARMACEUTICOS DE LA", "concepto": "", "total": 6335194.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 6335194.0}, {"fecha": "2026-08-05", "numero": "696", "cliente": "COLEGIO DE FARMACEUTICOS DE LA", "concepto": "", "total": 6397186.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 6397186.0}, {"fecha": "2026-08-05", "numero": "697", "cliente": "COLEGIO DE FARMACEUTICOS DE LA", "concepto": "", "total": 7637446.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 7637446.0}, {"fecha": "2026-08-05", "numero": "698", "cliente": "COLEGIO DE FARMACEUTICOS DE LA", "concepto": "", "total": 6796949.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 6796949.0}, {"fecha": "2026-08-05", "numero": "699", "cliente": "OSPLYF", "concepto": "", "total": 2098862.44, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 2098862.44}, {"fecha": "2026-08-05", "numero": "700", "cliente": "OSPLYF", "concepto": "", "total": 12480000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 12480000.0}, {"fecha": "2026-08-07", "numero": "4", "cliente": "OSPIF", "concepto": "", "total": 5181327.3, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 5181327.3}, {"fecha": "2026-08-07", "numero": "5", "cliente": "OSPIF", "concepto": "", "total": 4186000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 4186000.0}, {"fecha": "2026-08-07", "numero": "3", "cliente": "OSPIF", "concepto": "", "total": 11868526.98, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 11868526.98}, {"fecha": "2026-08-07", "numero": "6", "cliente": "OSPIF", "concepto": "", "total": 104967720.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 104967720.0}, {"fecha": "2026-08-08", "numero": "701", "cliente": "FUNDACION BIENESTAR SIRELYF", "concepto": "", "total": 11000000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 11000000.0}, {"fecha": "2026-08-10", "numero": "704", "cliente": "OSPEVIC", "concepto": "", "total": 6000000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 6000000.0}, {"fecha": "2026-08-10", "numero": "702", "cliente": "OSPLYF", "concepto": "", "total": 283075.42, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 283075.42}, {"fecha": "2026-08-10", "numero": "703", "cliente": "OSPEVIC", "concepto": "", "total": 6000000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 6000000.0}, {"fecha": "2026-08-10", "numero": "705", "cliente": "OBRA SOCIAL DEL PERSONAL MOSAI", "concepto": "", "total": 10829115.38, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 10829115.38}, {"fecha": "2026-08-14", "numero": "7", "cliente": "OSPIF", "concepto": "", "total": 1203935.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 1203935.0}, {"fecha": "2026-08-14", "numero": "3", "cliente": "FUNDACION BIENESTAR SIRELYF", "concepto": "", "total": 17000000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 17000000.0}, {"fecha": "2026-08-14", "numero": "4", "cliente": "OSPLYF", "concepto": "", "total": 2987339.8, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 2987339.8}, {"fecha": "2026-08-14", "numero": "2", "cliente": "OSPLYF", "concepto": "", "total": 2597686.78, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 2597686.78}, {"fecha": "2026-08-14", "numero": "1", "cliente": "OSPLYF", "concepto": "", "total": 155063.24, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 155063.24}, {"fecha": "2026-08-20", "numero": "706", "cliente": "FUNDACION BIENESTAR SIRELYF", "concepto": "", "total": 17000000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 17000000.0}, {"fecha": "2026-08-20", "numero": "2", "cliente": "FUNDACION BIENESTAR SIRELYF", "concepto": "", "total": 17000000.0, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 17000000.0}, {"fecha": "2026-08-20", "numero": "1", "cliente": "OSPLYF", "concepto": "", "total": 2597686.78, "estado_cobro": "Pendiente", "fecha_cobro": null, "cobrada": false, "monto_efectivo": 2597686.78}], "costos_fijos": [], "costos_extras": [{"descripcion": "Alquiler oficina", "fecha": "2026-09-01", "monto": 850000.0, "tipo": "Fijo", "notas": "Vence el 1ro de cada mes"}, {"descripcion": "Compra equipamiento", "fecha": "2026-09-15", "monto": 2500000.0, "tipo": "Variable", "notas": "Compra puntual"}, {"descripcion": "Alquiler oficina", "fecha": "2026-10-01", "monto": 850000.0, "tipo": "Fijo", "notas": ""}, {"descripcion": "Alquiler oficina", "fecha": "2026-11-01", "monto": 850000.0, "tipo": "Fijo", "notas": ""}], "ingresos_extras": [{"descripcion": "OSPEVIC", "fecha": "2026-09-10", "monto": 170000000.0, "confirmado": true, "notas": "Monto aproximado — dividir en el tablero si cobra en partes"}, {"descripcion": "OSPIF", "fecha": "2026-09-10", "monto": 100000000.0, "confirmado": true, "notas": "OSPIF pago 1 (corregido)"}, {"descripcion": "OSPIF", "fecha": "2026-09-10", "monto": 21000000.0, "confirmado": true, "notas": "OSPIF pago 2"}, {"descripcion": "OSSURRBAC", "fecha": "2026-09-10", "monto": 12000000.0, "confirmado": true, "notas": "Estimado"}, {"descripcion": "AMSURRBAC", "fecha": "2026-09-01", "monto": 6400000.0, "confirmado": true, "notas": "Estimado"}, {"descripcion": "OSPLYF", "fecha": "2026-09-01", "monto": 20000000.0, "confirmado": true, "notas": "Estimado"}], "cheques_futuros": [{"fecha": "2026-12-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 4149724.68, "estado": "pendiente", "n_cheque": "00001284"}, {"fecha": "2026-12-31", "emitido_a": "ASOCIACION DE CLINICAS DEL NORTE PAMI", "monto": 5966938.6, "estado": "pendiente", "n_cheque": "00001311"}, {"fecha": "2026-12-31", "emitido_a": "PROMET S.R.L.", "monto": 949312.0, "estado": "pendiente", "n_cheque": "00001368"}, {"fecha": "2026-12-31", "emitido_a": "CIDI SA", "monto": 897801.23, "estado": "pendiente", "n_cheque": "00001363"}, {"fecha": "2026-12-31", "emitido_a": "GRUPO OPTICO S.A.", "monto": 328680.06, "estado": "pendiente", "n_cheque": "00001351"}, {"fecha": "2026-12-31", "emitido_a": "UNIVERSIDAD NACIONAL DE CORDOBA", "monto": 169701.95, "estado": "pendiente", "n_cheque": "00001289"}, {"fecha": "2026-12-31", "emitido_a": "COLEGIO DE PSICOLOGOS DE LA PROVINCIA DE", "monto": 245616.0, "estado": "pendiente", "n_cheque": "00001337"}, {"fecha": "2026-12-31", "emitido_a": "PABLO GABRIEL MIGLIERINI", "monto": 9972000.0, "estado": "pendiente", "n_cheque": "00001300"}, {"fecha": "2026-12-31", "emitido_a": "CE MO SA", "monto": 365509.44, "estado": "pendiente", "n_cheque": "00001320"}, {"fecha": "2026-12-31", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 3153432.09, "estado": "pendiente", "n_cheque": "00001275"}, {"fecha": "2026-12-31", "emitido_a": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "monto": 7780252.89, "estado": "pendiente", "n_cheque": "00001304"}, {"fecha": "2026-12-31", "emitido_a": "CLINICA PRIVADA CARAFFA SRL", "monto": 8680721.53, "estado": "pendiente", "n_cheque": "00001307"}, {"fecha": "2026-12-31", "emitido_a": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "monto": 7136798.41, "estado": "pendiente", "n_cheque": "00001274"}, {"fecha": "2026-12-31", "emitido_a": "RESONANCIA MAGNETI", "monto": 651432.21, "estado": "pendiente", "n_cheque": "00001346"}, {"fecha": "2026-12-31", "emitido_a": "PABLO GABRIEL MIGLIERINI", "monto": 4986000.0, "estado": "pendiente", "n_cheque": "00001171"}, {"fecha": "2026-12-31", "emitido_a": "POLICLINICO PRIVADO SAN LUCAS SA", "monto": 1259464.21, "estado": "pendiente", "n_cheque": "00001367"}, {"fecha": "2026-12-31", "emitido_a": "GPAL BIOQUIMICA CLINICA SAS", "monto": 844622.62, "estado": "pendiente", "n_cheque": "00001130"}, {"fecha": "2026-12-31", "emitido_a": "FIDEICOMISO CHUTRO", "monto": 131392.58, "estado": "pendiente", "n_cheque": "00001330"}, {"fecha": "2026-12-31", "emitido_a": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "monto": 8060000.0, "estado": "pendiente", "n_cheque": "00001309"}, {"fecha": "2026-12-31", "emitido_a": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "monto": 1131819.74, "estado": "pendiente", "n_cheque": "00001343"}, {"fecha": "2026-12-31", "emitido_a": "AMPARAR S.R.L.", "monto": 1819516.44, "estado": "pendiente", "n_cheque": "00001090"}, {"fecha": "2026-12-31", "emitido_a": "ECCO SA", "monto": 3972058.5, "estado": "pendiente", "n_cheque": "00001126"}, {"fecha": "2026-12-31", "emitido_a": "CE MO SA", "monto": 1106316.92, "estado": "pendiente", "n_cheque": "00001098"}, {"fecha": "2026-12-31", "emitido_a": "SANATORIO PARQUE S.A", "monto": 5711116.35, "estado": "pendiente", "n_cheque": "00001388"}, {"fecha": "2026-12-31", "emitido_a": "CIPREM S.R.L.", "monto": 12273281.36, "estado": "pendiente", "n_cheque": "00001278"}, {"fecha": "2026-12-31", "emitido_a": "CIPREM S.R.L.", "monto": 5013861.3, "estado": "pendiente", "n_cheque": "00001106"}, {"fecha": "2026-12-31", "emitido_a": "SANATORIO PARQUE S.A", "monto": 5711116.36, "estado": "pendiente", "n_cheque": "00001377"}, {"fecha": "2026-12-31", "emitido_a": "CLINICA PRIVADA DE ESPECIALIDADES DE VIL", "monto": 1173606.49, "estado": "pendiente", "n_cheque": "00001331"}, {"fecha": "2026-12-31", "emitido_a": "ECCO SA", "monto": 4001874.25, "estado": "pendiente", "n_cheque": "00001251"}, {"fecha": "2026-12-31", "emitido_a": "FIDEICOMISO CHUTRO", "monto": 2022816.97, "estado": "pendiente", "n_cheque": "00001261"}, {"fecha": "2026-12-31", "emitido_a": "CIRCULO MEDICO REG RIO III", "monto": 1846270.6, "estado": "pendiente", "n_cheque": "00001236"}, {"fecha": "2026-12-31", "emitido_a": "CLINICA PRIVADA DE LA CIUDAD SRL", "monto": 312918.29, "estado": "pendiente", "n_cheque": "00001239"}, {"fecha": "2026-12-31", "emitido_a": "CAMARA DE ENTIDADES DE SALUD", "monto": 7732557.53, "estado": "pendiente", "n_cheque": "00001230"}, {"fecha": "2026-12-31", "emitido_a": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "monto": 1312533.77, "estado": "pendiente", "n_cheque": "00001255"}, {"fecha": "2026-12-31", "emitido_a": "IMAGENES MEDICAS SRL", "monto": 820536.95, "estado": "pendiente", "n_cheque": "00001264"}, {"fecha": "2026-12-31", "emitido_a": "UROLIT S.A.", "monto": 652842.5, "estado": "pendiente", "n_cheque": "00001290"}, {"fecha": "2026-12-31", "emitido_a": "UNIDAD DIGESTIVA BAISTROCCHI S.R.L.", "monto": 1646740.0, "estado": "pendiente", "n_cheque": "00001288"}, {"fecha": "2026-12-31", "emitido_a": "SANATORIO MORRA SA", "monto": 561022.59, "estado": "pendiente", "n_cheque": "00001376"}, {"fecha": "2026-12-31", "emitido_a": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "monto": 4257331.85, "estado": "pendiente", "n_cheque": "00001371"}, {"fecha": "2026-12-31", "emitido_a": "SERVICIOS MEDICOS SRL", "monto": 19077881.77, "estado": "pendiente", "n_cheque": "00001305"}, {"fecha": "2026-12-31", "emitido_a": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "monto": 4755125.4, "estado": "pendiente", "n_cheque": "00001364"}, {"fecha": "2026-12-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 11294197.39, "estado": "pendiente", "n_cheque": "00001079"}, {"fecha": "2026-12-31", "emitido_a": "SOLBO SAS", "monto": 1918512.65, "estado": "pendiente", "n_cheque": "00001287"}, {"fecha": "2026-12-31", "emitido_a": "EL JUNCO SERVICIOS SOCIALES S.A.", "monto": 829263.36, "estado": "pendiente", "n_cheque": "00001319"}, {"fecha": "2026-12-31", "emitido_a": "CLINICA PRIVADA SANTA MARIA S.A", "monto": 1218088.83, "estado": "pendiente", "n_cheque": "00001335"}, {"fecha": "2026-12-31", "emitido_a": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "monto": 7800000.0, "estado": "pendiente", "n_cheque": "00001228"}, {"fecha": "2026-12-31", "emitido_a": "NEPHROS SRL", "monto": 3986666.67, "estado": "pendiente", "n_cheque": "00001327"}, {"fecha": "2026-12-31", "emitido_a": "INSTITUTO PRIVADO DE RADIOTERAPIA", "monto": 2389250.0, "estado": "pendiente", "n_cheque": "00001258"}, {"fecha": "2026-12-31", "emitido_a": "PARQUE SALUD S.A", "monto": 223200.0, "estado": "pendiente", "n_cheque": "00001366"}, {"fecha": "2026-12-31", "emitido_a": "L.A.C.E. SA", "monto": 257978.98, "estado": "pendiente", "n_cheque": "00001362"}, {"fecha": "2026-12-31", "emitido_a": "CLINICA PRIVADA DEL SOL SA", "monto": 2755960.09, "estado": "pendiente", "n_cheque": "00001241"}, {"fecha": "2026-12-31", "emitido_a": "RESONANCIA MAGNETI", "monto": 2300164.88, "estado": "pendiente", "n_cheque": "00001270"}, {"fecha": "2026-12-31", "emitido_a": "COSEME SA", "monto": 279295.88, "estado": "pendiente", "n_cheque": "00001312"}, {"fecha": "2026-12-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 14512988.13, "estado": "pendiente", "n_cheque": "00001155"}, {"fecha": "2026-12-31", "emitido_a": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "monto": 2449607.71, "estado": "pendiente", "n_cheque": "00001249"}, {"fecha": "2026-12-31", "emitido_a": "ASOCIACION DE MEDICOS PATOLOGOS Y CITOPA", "monto": 224179.2, "estado": "pendiente", "n_cheque": "00001293"}, {"fecha": "2026-12-31", "emitido_a": "CLINICA PRIVADA JESUS MARIA DR. A.VIALE", "monto": 653095.06, "estado": "pendiente", "n_cheque": "00001244"}, {"fecha": "2026-12-31", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 2473485.69, "estado": "pendiente", "n_cheque": "00001142"}, {"fecha": "2026-12-31", "emitido_a": "CENTRO PRIVADO TOMOGRAFIA COMPUTADA CORD", "monto": 2731934.64, "estado": "pendiente", "n_cheque": "00001358"}, {"fecha": "2027-01-08", "emitido_a": "TOMAS FRANCISCO RAMOS", "monto": 1262046.56, "estado": "pendiente", "n_cheque": "00001389"}, {"fecha": "2027-01-10", "emitido_a": "SCM MEDICAS SA", "monto": 519844.0, "estado": "pendiente", "n_cheque": "00001381"}, {"fecha": "2027-01-10", "emitido_a": "COLEGIO MED REG DEL SUR DE CBA", "monto": 1432214.11, "estado": "pendiente", "n_cheque": "00001338"}, {"fecha": "2027-01-10", "emitido_a": "CLINICA PRIVADA COAT SRL", "monto": 430862.6, "estado": "pendiente", "n_cheque": "00001336"}, {"fecha": "2027-01-10", "emitido_a": "ASOCIACION DE BIOQUIMICOS DEL DEPARTAMEN", "monto": 3231606.94, "estado": "pendiente", "n_cheque": "00001317"}, {"fecha": "2027-01-11", "emitido_a": "INSTRUMED SAS", "monto": 170610.0, "estado": "pendiente", "n_cheque": "00001401"}, {"fecha": "2027-01-20", "emitido_a": "INSTITUTO CONCI CARPINELLA SRL", "monto": 4583464.88, "estado": "pendiente", "n_cheque": "00001356"}, {"fecha": "2027-01-20", "emitido_a": "G M AGRUPACION DE COLABORACION", "monto": 10177893.31, "estado": "pendiente", "n_cheque": "00001387"}, {"fecha": "2027-01-31", "emitido_a": "IMAGENES MEDICAS SRL", "monto": 2057173.35, "estado": "pendiente", "n_cheque": "00001353"}, {"fecha": "2027-01-31", "emitido_a": "SOLBO SAS", "monto": 2423384.88, "estado": "pendiente", "n_cheque": "00001382"}, {"fecha": "2027-01-31", "emitido_a": "ECCO SA", "monto": 4001874.25, "estado": "pendiente", "n_cheque": "00001252"}, {"fecha": "2027-01-31", "emitido_a": "INTERNATIONAL HEALTH SERVICES ARGENTINA", "monto": 446832.15, "estado": "pendiente", "n_cheque": "00001359"}, {"fecha": "2027-01-31", "emitido_a": "AMPARAR S.R.L.", "monto": 2010712.28, "estado": "pendiente", "n_cheque": "00001222"}, {"fecha": "2027-01-31", "emitido_a": "CIRCULO MEDICO REG RIO III", "monto": 593063.5, "estado": "pendiente", "n_cheque": "00001326"}, {"fecha": "2027-01-31", "emitido_a": "NEPHROS SRL", "monto": 3986666.67, "estado": "pendiente", "n_cheque": "00001328"}, {"fecha": "2027-01-31", "emitido_a": "CAMARA DE ENTIDADES DE SALUD", "monto": 9495454.34, "estado": "pendiente", "n_cheque": "00001322"}, {"fecha": "2027-01-31", "emitido_a": "UROLIT S.A.", "monto": 1088841.56, "estado": "pendiente", "n_cheque": "00001384"}, {"fecha": "2027-01-31", "emitido_a": "UNIVERSIDAD NACIONAL DE CORDOBA", "monto": 686156.66, "estado": "pendiente", "n_cheque": "00001352"}, {"fecha": "2027-01-31", "emitido_a": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "monto": 2449607.71, "estado": "pendiente", "n_cheque": "00001250"}, {"fecha": "2027-01-31", "emitido_a": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "monto": 4257331.85, "estado": "pendiente", "n_cheque": "00001372"}, {"fecha": "2027-01-31", "emitido_a": "UNIDAD DIGESTIVA BAISTROCCHI S.R.L.", "monto": 1272529.0, "estado": "pendiente", "n_cheque": "00001383"}, {"fecha": "2027-01-31", "emitido_a": "CLINICA PRIVADA DE LA CIUDAD SRL", "monto": 241202.53, "estado": "pendiente", "n_cheque": "00001332"}, {"fecha": "2027-01-31", "emitido_a": "FUNDACION FECUNDART", "monto": 621108.8, "estado": "pendiente", "n_cheque": "00001345"}, {"fecha": "2027-01-31", "emitido_a": "GPAL BIOQUIMICA CLINICA SAS", "monto": 1174059.14, "estado": "pendiente", "n_cheque": "00001260"}, {"fecha": "2027-01-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 11548242.2, "estado": "pendiente", "n_cheque": "00001390"}, {"fecha": "2027-01-31", "emitido_a": "CLINICA PRIVADA JESUS MARIA DR. A.VIALE", "monto": 1551924.47, "estado": "pendiente", "n_cheque": "00001333"}, {"fecha": "2027-01-31", "emitido_a": "PABLO GABRIEL MIGLIERINI", "monto": 4986000.01, "estado": "pendiente", "n_cheque": "00001301"}, {"fecha": "2027-01-31", "emitido_a": "CIPREM S.R.L.", "monto": 12273281.36, "estado": "pendiente", "n_cheque": "00001279"}, {"fecha": "2027-01-31", "emitido_a": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "monto": 655814.8, "estado": "pendiente", "n_cheque": "00001379"}, {"fecha": "2027-01-31", "emitido_a": "FIDEICOMISO CHUTRO", "monto": 2022816.97, "estado": "pendiente", "n_cheque": "00001262"}, {"fecha": "2027-01-31", "emitido_a": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "monto": 8060000.0, "estado": "pendiente", "n_cheque": "00001310"}, {"fecha": "2027-01-31", "emitido_a": "INDUSMED SAS", "monto": 1245000.0, "estado": "pendiente", "n_cheque": "00001354"}, {"fecha": "2027-01-31", "emitido_a": "AMPARAR S.R.L.", "monto": 1819516.45, "estado": "pendiente", "n_cheque": "00001091"}, {"fecha": "2027-01-31", "emitido_a": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "monto": 1131819.73, "estado": "pendiente", "n_cheque": "00001344"}, {"fecha": "2027-01-31", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 3675862.41, "estado": "pendiente", "n_cheque": "00001373"}, {"fecha": "2027-01-31", "emitido_a": "ASOCIACION DE MEDICOS PATOLOGOS Y CITOPA", "monto": 133044.4, "estado": "pendiente", "n_cheque": "00001316"}, {"fecha": "2027-01-31", "emitido_a": "BARIATRICA S.A.", "monto": 183996.0, "estado": "pendiente", "n_cheque": "00001318"}, {"fecha": "2027-01-31", "emitido_a": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "monto": 4755125.31, "estado": "pendiente", "n_cheque": "00001365"}, {"fecha": "2027-01-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 4149724.68, "estado": "pendiente", "n_cheque": "00001285"}, {"fecha": "2027-01-31", "emitido_a": "RESONANCIA MAGNETI", "monto": 651432.2, "estado": "pendiente", "n_cheque": "00001347"}, {"fecha": "2027-01-31", "emitido_a": "SERVICIOS MEDICOS SRL", "monto": 19077881.77, "estado": "pendiente", "n_cheque": "00001306"}, {"fecha": "2027-01-31", "emitido_a": "CLINICA PRIVADA CARAFFA SRL", "monto": 8680721.53, "estado": "pendiente", "n_cheque": "00001308"}, {"fecha": "2027-01-31", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 3153432.09, "estado": "pendiente", "n_cheque": "00001276"}, {"fecha": "2027-01-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 14512988.15, "estado": "pendiente", "n_cheque": "00001156"}, {"fecha": "2027-02-10", "emitido_a": "INSTRUMED SAS", "monto": 170610.0, "estado": "pendiente", "n_cheque": "00001402"}, {"fecha": "2027-02-20", "emitido_a": "INSTITUTO CONCI CARPINELLA SRL", "monto": 4583464.87, "estado": "pendiente", "n_cheque": "00001357"}, {"fecha": "2027-02-28", "emitido_a": "AMPARAR S.R.L.", "monto": 3326410.74, "estado": "pendiente", "n_cheque": "00001313"}, {"fecha": "2027-02-28", "emitido_a": "AMPARAR S.R.L.", "monto": 2010712.29, "estado": "pendiente", "n_cheque": "00001223"}, {"fecha": "2027-02-28", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 3675862.41, "estado": "pendiente", "n_cheque": "00001374"}, {"fecha": "2027-02-28", "emitido_a": "INDUSMED SAS", "monto": 1245000.0, "estado": "pendiente", "n_cheque": "00001355"}, {"fecha": "2027-02-28", "emitido_a": "GPAL BIOQUIMICA CLINICA SAS", "monto": 1595556.03, "estado": "pendiente", "n_cheque": "00001361"}, {"fecha": "2027-02-28", "emitido_a": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "monto": 655814.81, "estado": "pendiente", "n_cheque": "00001380"}, {"fecha": "2027-02-28", "emitido_a": "CIPREM S.R.L.", "monto": 12273281.36, "estado": "pendiente", "n_cheque": "00001280"}, {"fecha": "2027-02-28", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 4149724.68, "estado": "pendiente", "n_cheque": "00001286"}, {"fecha": "2027-02-28", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 3153432.08, "estado": "pendiente", "n_cheque": "00001277"}, {"fecha": "2027-02-28", "emitido_a": "CIPREM S.R.L.", "monto": 6331530.45, "estado": "pendiente", "n_cheque": "00001323"}, {"fecha": "2027-02-28", "emitido_a": "NEPHROS SRL", "monto": 3986666.66, "estado": "pendiente", "n_cheque": "00001329"}, {"fecha": "2027-02-28", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 13193866.72, "estado": "pendiente", "n_cheque": "00001391"}, {"fecha": "2027-02-28", "emitido_a": "ECCO SA", "monto": 4362589.49, "estado": "pendiente", "n_cheque": "00001340"}, {"fecha": "2027-03-03", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001177"}, {"fecha": "2027-03-05", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001178"}, {"fecha": "2027-03-09", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001179"}, {"fecha": "2027-03-12", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001180"}, {"fecha": "2027-03-13", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001393"}, {"fecha": "2027-03-19", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001394"}, {"fecha": "2027-03-31", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 3675862.41, "estado": "pendiente", "n_cheque": "00001375"}, {"fecha": "2027-03-31", "emitido_a": "AMPARAR S.R.L.", "monto": 3326410.74, "estado": "pendiente", "n_cheque": "00001314"}, {"fecha": "2027-03-31", "emitido_a": "CIPREM S.R.L.", "monto": 6331530.44, "estado": "pendiente", "n_cheque": "00001324"}, {"fecha": "2027-03-31", "emitido_a": "ECCO SA", "monto": 4362589.49, "estado": "pendiente", "n_cheque": "00001341"}, {"fecha": "2027-03-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 13193866.72, "estado": "pendiente", "n_cheque": "00001392"}, {"fecha": "2027-04-08", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001395"}, {"fecha": "2027-04-12", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001396"}, {"fecha": "2027-04-15", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001397"}, {"fecha": "2027-04-21", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001398"}, {"fecha": "2027-04-30", "emitido_a": "AMPARAR S.R.L.", "monto": 3326410.76, "estado": "pendiente", "n_cheque": "00001315"}], "semanas": [{"week_start": "2026-12-21", "week_end": "2026-12-27", "label": "21/12 – 27/12", "mes": "December 2026", "cheques": [], "facturas_ing": [], "costos": [], "ingresos_extras": [], "total_egr": 0, "total_ing": 0, "net": 0}, {"week_start": "2026-12-28", "week_end": "2027-01-03", "label": "28/12 – 03/01", "mes": "December 2026", "cheques": [{"fecha": "2026-12-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 4149724.68, "estado": "pendiente", "n_cheque": "00001284"}, {"fecha": "2026-12-31", "emitido_a": "ASOCIACION DE CLINICAS DEL NORTE PAMI", "monto": 5966938.6, "estado": "pendiente", "n_cheque": "00001311"}, {"fecha": "2026-12-31", "emitido_a": "PROMET S.R.L.", "monto": 949312.0, "estado": "pendiente", "n_cheque": "00001368"}, {"fecha": "2026-12-31", "emitido_a": "CIDI SA", "monto": 897801.23, "estado": "pendiente", "n_cheque": "00001363"}, {"fecha": "2026-12-31", "emitido_a": "GRUPO OPTICO S.A.", "monto": 328680.06, "estado": "pendiente", "n_cheque": "00001351"}, {"fecha": "2026-12-31", "emitido_a": "UNIVERSIDAD NACIONAL DE CORDOBA", "monto": 169701.95, "estado": "pendiente", "n_cheque": "00001289"}, {"fecha": "2026-12-31", "emitido_a": "COLEGIO DE PSICOLOGOS DE LA PROVINCIA DE", "monto": 245616.0, "estado": "pendiente", "n_cheque": "00001337"}, {"fecha": "2026-12-31", "emitido_a": "PABLO GABRIEL MIGLIERINI", "monto": 9972000.0, "estado": "pendiente", "n_cheque": "00001300"}, {"fecha": "2026-12-31", "emitido_a": "CE MO SA", "monto": 365509.44, "estado": "pendiente", "n_cheque": "00001320"}, {"fecha": "2026-12-31", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 3153432.09, "estado": "pendiente", "n_cheque": "00001275"}, {"fecha": "2026-12-31", "emitido_a": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "monto": 7780252.89, "estado": "pendiente", "n_cheque": "00001304"}, {"fecha": "2026-12-31", "emitido_a": "CLINICA PRIVADA CARAFFA SRL", "monto": 8680721.53, "estado": "pendiente", "n_cheque": "00001307"}, {"fecha": "2026-12-31", "emitido_a": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "monto": 7136798.41, "estado": "pendiente", "n_cheque": "00001274"}, {"fecha": "2026-12-31", "emitido_a": "RESONANCIA MAGNETI", "monto": 651432.21, "estado": "pendiente", "n_cheque": "00001346"}, {"fecha": "2026-12-31", "emitido_a": "PABLO GABRIEL MIGLIERINI", "monto": 4986000.0, "estado": "pendiente", "n_cheque": "00001171"}, {"fecha": "2026-12-31", "emitido_a": "POLICLINICO PRIVADO SAN LUCAS SA", "monto": 1259464.21, "estado": "pendiente", "n_cheque": "00001367"}, {"fecha": "2026-12-31", "emitido_a": "GPAL BIOQUIMICA CLINICA SAS", "monto": 844622.62, "estado": "pendiente", "n_cheque": "00001130"}, {"fecha": "2026-12-31", "emitido_a": "FIDEICOMISO CHUTRO", "monto": 131392.58, "estado": "pendiente", "n_cheque": "00001330"}, {"fecha": "2026-12-31", "emitido_a": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "monto": 8060000.0, "estado": "pendiente", "n_cheque": "00001309"}, {"fecha": "2026-12-31", "emitido_a": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "monto": 1131819.74, "estado": "pendiente", "n_cheque": "00001343"}, {"fecha": "2026-12-31", "emitido_a": "AMPARAR S.R.L.", "monto": 1819516.44, "estado": "pendiente", "n_cheque": "00001090"}, {"fecha": "2026-12-31", "emitido_a": "ECCO SA", "monto": 3972058.5, "estado": "pendiente", "n_cheque": "00001126"}, {"fecha": "2026-12-31", "emitido_a": "CE MO SA", "monto": 1106316.92, "estado": "pendiente", "n_cheque": "00001098"}, {"fecha": "2026-12-31", "emitido_a": "SANATORIO PARQUE S.A", "monto": 5711116.35, "estado": "pendiente", "n_cheque": "00001388"}, {"fecha": "2026-12-31", "emitido_a": "CIPREM S.R.L.", "monto": 12273281.36, "estado": "pendiente", "n_cheque": "00001278"}, {"fecha": "2026-12-31", "emitido_a": "CIPREM S.R.L.", "monto": 5013861.3, "estado": "pendiente", "n_cheque": "00001106"}, {"fecha": "2026-12-31", "emitido_a": "SANATORIO PARQUE S.A", "monto": 5711116.36, "estado": "pendiente", "n_cheque": "00001377"}, {"fecha": "2026-12-31", "emitido_a": "CLINICA PRIVADA DE ESPECIALIDADES DE VIL", "monto": 1173606.49, "estado": "pendiente", "n_cheque": "00001331"}, {"fecha": "2026-12-31", "emitido_a": "ECCO SA", "monto": 4001874.25, "estado": "pendiente", "n_cheque": "00001251"}, {"fecha": "2026-12-31", "emitido_a": "FIDEICOMISO CHUTRO", "monto": 2022816.97, "estado": "pendiente", "n_cheque": "00001261"}, {"fecha": "2026-12-31", "emitido_a": "CIRCULO MEDICO REG RIO III", "monto": 1846270.6, "estado": "pendiente", "n_cheque": "00001236"}, {"fecha": "2026-12-31", "emitido_a": "CLINICA PRIVADA DE LA CIUDAD SRL", "monto": 312918.29, "estado": "pendiente", "n_cheque": "00001239"}, {"fecha": "2026-12-31", "emitido_a": "CAMARA DE ENTIDADES DE SALUD", "monto": 7732557.53, "estado": "pendiente", "n_cheque": "00001230"}, {"fecha": "2026-12-31", "emitido_a": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "monto": 1312533.77, "estado": "pendiente", "n_cheque": "00001255"}, {"fecha": "2026-12-31", "emitido_a": "IMAGENES MEDICAS SRL", "monto": 820536.95, "estado": "pendiente", "n_cheque": "00001264"}, {"fecha": "2026-12-31", "emitido_a": "UROLIT S.A.", "monto": 652842.5, "estado": "pendiente", "n_cheque": "00001290"}, {"fecha": "2026-12-31", "emitido_a": "UNIDAD DIGESTIVA BAISTROCCHI S.R.L.", "monto": 1646740.0, "estado": "pendiente", "n_cheque": "00001288"}, {"fecha": "2026-12-31", "emitido_a": "SANATORIO MORRA SA", "monto": 561022.59, "estado": "pendiente", "n_cheque": "00001376"}, {"fecha": "2026-12-31", "emitido_a": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "monto": 4257331.85, "estado": "pendiente", "n_cheque": "00001371"}, {"fecha": "2026-12-31", "emitido_a": "SERVICIOS MEDICOS SRL", "monto": 19077881.77, "estado": "pendiente", "n_cheque": "00001305"}, {"fecha": "2026-12-31", "emitido_a": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "monto": 4755125.4, "estado": "pendiente", "n_cheque": "00001364"}, {"fecha": "2026-12-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 11294197.39, "estado": "pendiente", "n_cheque": "00001079"}, {"fecha": "2026-12-31", "emitido_a": "SOLBO SAS", "monto": 1918512.65, "estado": "pendiente", "n_cheque": "00001287"}, {"fecha": "2026-12-31", "emitido_a": "EL JUNCO SERVICIOS SOCIALES S.A.", "monto": 829263.36, "estado": "pendiente", "n_cheque": "00001319"}, {"fecha": "2026-12-31", "emitido_a": "CLINICA PRIVADA SANTA MARIA S.A", "monto": 1218088.83, "estado": "pendiente", "n_cheque": "00001335"}, {"fecha": "2026-12-31", "emitido_a": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "monto": 7800000.0, "estado": "pendiente", "n_cheque": "00001228"}, {"fecha": "2026-12-31", "emitido_a": "NEPHROS SRL", "monto": 3986666.67, "estado": "pendiente", "n_cheque": "00001327"}, {"fecha": "2026-12-31", "emitido_a": "INSTITUTO PRIVADO DE RADIOTERAPIA", "monto": 2389250.0, "estado": "pendiente", "n_cheque": "00001258"}, {"fecha": "2026-12-31", "emitido_a": "PARQUE SALUD S.A", "monto": 223200.0, "estado": "pendiente", "n_cheque": "00001366"}, {"fecha": "2026-12-31", "emitido_a": "L.A.C.E. SA", "monto": 257978.98, "estado": "pendiente", "n_cheque": "00001362"}, {"fecha": "2026-12-31", "emitido_a": "CLINICA PRIVADA DEL SOL SA", "monto": 2755960.09, "estado": "pendiente", "n_cheque": "00001241"}, {"fecha": "2026-12-31", "emitido_a": "RESONANCIA MAGNETI", "monto": 2300164.88, "estado": "pendiente", "n_cheque": "00001270"}, {"fecha": "2026-12-31", "emitido_a": "COSEME SA", "monto": 279295.88, "estado": "pendiente", "n_cheque": "00001312"}, {"fecha": "2026-12-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 14512988.13, "estado": "pendiente", "n_cheque": "00001155"}, {"fecha": "2026-12-31", "emitido_a": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "monto": 2449607.71, "estado": "pendiente", "n_cheque": "00001249"}, {"fecha": "2026-12-31", "emitido_a": "ASOCIACION DE MEDICOS PATOLOGOS Y CITOPA", "monto": 224179.2, "estado": "pendiente", "n_cheque": "00001293"}, {"fecha": "2026-12-31", "emitido_a": "CLINICA PRIVADA JESUS MARIA DR. A.VIALE", "monto": 653095.06, "estado": "pendiente", "n_cheque": "00001244"}, {"fecha": "2026-12-31", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 2473485.69, "estado": "pendiente", "n_cheque": "00001142"}, {"fecha": "2026-12-31", "emitido_a": "CENTRO PRIVADO TOMOGRAFIA COMPUTADA CORD", "monto": 2731934.64, "estado": "pendiente", "n_cheque": "00001358"}], "facturas_ing": [], "costos": [], "ingresos_extras": [], "total_egr": 210940415.59, "total_ing": 0, "net": -210940415.59}, {"week_start": "2027-01-04", "week_end": "2027-01-10", "label": "04/01 – 10/01", "mes": "January 2027", "cheques": [{"fecha": "2027-01-08", "emitido_a": "TOMAS FRANCISCO RAMOS", "monto": 1262046.56, "estado": "pendiente", "n_cheque": "00001389"}, {"fecha": "2027-01-10", "emitido_a": "SCM MEDICAS SA", "monto": 519844.0, "estado": "pendiente", "n_cheque": "00001381"}, {"fecha": "2027-01-10", "emitido_a": "COLEGIO MED REG DEL SUR DE CBA", "monto": 1432214.11, "estado": "pendiente", "n_cheque": "00001338"}, {"fecha": "2027-01-10", "emitido_a": "CLINICA PRIVADA COAT SRL", "monto": 430862.6, "estado": "pendiente", "n_cheque": "00001336"}, {"fecha": "2027-01-10", "emitido_a": "ASOCIACION DE BIOQUIMICOS DEL DEPARTAMEN", "monto": 3231606.94, "estado": "pendiente", "n_cheque": "00001317"}], "facturas_ing": [], "costos": [], "ingresos_extras": [], "total_egr": 6876574.21, "total_ing": 0, "net": -6876574.21}, {"week_start": "2027-01-11", "week_end": "2027-01-17", "label": "11/01 – 17/01", "mes": "January 2027", "cheques": [{"fecha": "2027-01-11", "emitido_a": "INSTRUMED SAS", "monto": 170610.0, "estado": "pendiente", "n_cheque": "00001401"}], "facturas_ing": [], "costos": [], "ingresos_extras": [], "total_egr": 170610.0, "total_ing": 0, "net": -170610.0}, {"week_start": "2027-01-18", "week_end": "2027-01-24", "label": "18/01 – 24/01", "mes": "January 2027", "cheques": [{"fecha": "2027-01-20", "emitido_a": "INSTITUTO CONCI CARPINELLA SRL", "monto": 4583464.88, "estado": "pendiente", "n_cheque": "00001356"}, {"fecha": "2027-01-20", "emitido_a": "G M AGRUPACION DE COLABORACION", "monto": 10177893.31, "estado": "pendiente", "n_cheque": "00001387"}], "facturas_ing": [], "costos": [], "ingresos_extras": [], "total_egr": 14761358.190000001, "total_ing": 0, "net": -14761358.190000001}, {"week_start": "2027-01-25", "week_end": "2027-01-31", "label": "25/01 – 31/01", "mes": "January 2027", "cheques": [{"fecha": "2027-01-31", "emitido_a": "IMAGENES MEDICAS SRL", "monto": 2057173.35, "estado": "pendiente", "n_cheque": "00001353"}, {"fecha": "2027-01-31", "emitido_a": "SOLBO SAS", "monto": 2423384.88, "estado": "pendiente", "n_cheque": "00001382"}, {"fecha": "2027-01-31", "emitido_a": "ECCO SA", "monto": 4001874.25, "estado": "pendiente", "n_cheque": "00001252"}, {"fecha": "2027-01-31", "emitido_a": "INTERNATIONAL HEALTH SERVICES ARGENTINA", "monto": 446832.15, "estado": "pendiente", "n_cheque": "00001359"}, {"fecha": "2027-01-31", "emitido_a": "AMPARAR S.R.L.", "monto": 2010712.28, "estado": "pendiente", "n_cheque": "00001222"}, {"fecha": "2027-01-31", "emitido_a": "CIRCULO MEDICO REG RIO III", "monto": 593063.5, "estado": "pendiente", "n_cheque": "00001326"}, {"fecha": "2027-01-31", "emitido_a": "NEPHROS SRL", "monto": 3986666.67, "estado": "pendiente", "n_cheque": "00001328"}, {"fecha": "2027-01-31", "emitido_a": "CAMARA DE ENTIDADES DE SALUD", "monto": 9495454.34, "estado": "pendiente", "n_cheque": "00001322"}, {"fecha": "2027-01-31", "emitido_a": "UROLIT S.A.", "monto": 1088841.56, "estado": "pendiente", "n_cheque": "00001384"}, {"fecha": "2027-01-31", "emitido_a": "UNIVERSIDAD NACIONAL DE CORDOBA", "monto": 686156.66, "estado": "pendiente", "n_cheque": "00001352"}, {"fecha": "2027-01-31", "emitido_a": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "monto": 2449607.71, "estado": "pendiente", "n_cheque": "00001250"}, {"fecha": "2027-01-31", "emitido_a": "SAN FRANCISCO SALUD - CONSORCIO DE COOPE", "monto": 4257331.85, "estado": "pendiente", "n_cheque": "00001372"}, {"fecha": "2027-01-31", "emitido_a": "UNIDAD DIGESTIVA BAISTROCCHI S.R.L.", "monto": 1272529.0, "estado": "pendiente", "n_cheque": "00001383"}, {"fecha": "2027-01-31", "emitido_a": "CLINICA PRIVADA DE LA CIUDAD SRL", "monto": 241202.53, "estado": "pendiente", "n_cheque": "00001332"}, {"fecha": "2027-01-31", "emitido_a": "FUNDACION FECUNDART", "monto": 621108.8, "estado": "pendiente", "n_cheque": "00001345"}, {"fecha": "2027-01-31", "emitido_a": "GPAL BIOQUIMICA CLINICA SAS", "monto": 1174059.14, "estado": "pendiente", "n_cheque": "00001260"}, {"fecha": "2027-01-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 11548242.2, "estado": "pendiente", "n_cheque": "00001390"}, {"fecha": "2027-01-31", "emitido_a": "CLINICA PRIVADA JESUS MARIA DR. A.VIALE", "monto": 1551924.47, "estado": "pendiente", "n_cheque": "00001333"}, {"fecha": "2027-01-31", "emitido_a": "PABLO GABRIEL MIGLIERINI", "monto": 4986000.01, "estado": "pendiente", "n_cheque": "00001301"}, {"fecha": "2027-01-31", "emitido_a": "CIPREM S.R.L.", "monto": 12273281.36, "estado": "pendiente", "n_cheque": "00001279"}, {"fecha": "2027-01-31", "emitido_a": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "monto": 655814.8, "estado": "pendiente", "n_cheque": "00001379"}, {"fecha": "2027-01-31", "emitido_a": "FIDEICOMISO CHUTRO", "monto": 2022816.97, "estado": "pendiente", "n_cheque": "00001262"}, {"fecha": "2027-01-31", "emitido_a": "ASOCIACION PRESTADORES DE HEMODIALISIS Y", "monto": 8060000.0, "estado": "pendiente", "n_cheque": "00001310"}, {"fecha": "2027-01-31", "emitido_a": "INDUSMED SAS", "monto": 1245000.0, "estado": "pendiente", "n_cheque": "00001354"}, {"fecha": "2027-01-31", "emitido_a": "AMPARAR S.R.L.", "monto": 1819516.45, "estado": "pendiente", "n_cheque": "00001091"}, {"fecha": "2027-01-31", "emitido_a": "FEDERACION DE BIOQUIMICOS DE LA PCIA DE", "monto": 1131819.73, "estado": "pendiente", "n_cheque": "00001344"}, {"fecha": "2027-01-31", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 3675862.41, "estado": "pendiente", "n_cheque": "00001373"}, {"fecha": "2027-01-31", "emitido_a": "ASOCIACION DE MEDICOS PATOLOGOS Y CITOPA", "monto": 133044.4, "estado": "pendiente", "n_cheque": "00001316"}, {"fecha": "2027-01-31", "emitido_a": "BARIATRICA S.A.", "monto": 183996.0, "estado": "pendiente", "n_cheque": "00001318"}, {"fecha": "2027-01-31", "emitido_a": "INSTITUTO PRIVADO DE NEONATOLOGIA Y PEDI", "monto": 4755125.31, "estado": "pendiente", "n_cheque": "00001365"}, {"fecha": "2027-01-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 4149724.68, "estado": "pendiente", "n_cheque": "00001285"}, {"fecha": "2027-01-31", "emitido_a": "RESONANCIA MAGNETI", "monto": 651432.2, "estado": "pendiente", "n_cheque": "00001347"}, {"fecha": "2027-01-31", "emitido_a": "SERVICIOS MEDICOS SRL", "monto": 19077881.77, "estado": "pendiente", "n_cheque": "00001306"}, {"fecha": "2027-01-31", "emitido_a": "CLINICA PRIVADA CARAFFA SRL", "monto": 8680721.53, "estado": "pendiente", "n_cheque": "00001308"}, {"fecha": "2027-01-31", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 3153432.09, "estado": "pendiente", "n_cheque": "00001276"}, {"fecha": "2027-01-31", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 14512988.15, "estado": "pendiente", "n_cheque": "00001156"}], "facturas_ing": [], "costos": [], "ingresos_extras": [], "total_egr": 141074623.2, "total_ing": 0, "net": -141074623.2}, {"week_start": "2027-02-01", "week_end": "2027-02-07", "label": "01/02 – 07/02", "mes": "February 2027", "cheques": [], "facturas_ing": [], "costos": [], "ingresos_extras": [], "total_egr": 0, "total_ing": 0, "net": 0}, {"week_start": "2027-02-08", "week_end": "2027-02-14", "label": "08/02 – 14/02", "mes": "February 2027", "cheques": [{"fecha": "2027-02-10", "emitido_a": "INSTRUMED SAS", "monto": 170610.0, "estado": "pendiente", "n_cheque": "00001402"}], "facturas_ing": [], "costos": [], "ingresos_extras": [], "total_egr": 170610.0, "total_ing": 0, "net": -170610.0}, {"week_start": "2027-02-15", "week_end": "2027-02-21", "label": "15/02 – 21/02", "mes": "February 2027", "cheques": [{"fecha": "2027-02-20", "emitido_a": "INSTITUTO CONCI CARPINELLA SRL", "monto": 4583464.87, "estado": "pendiente", "n_cheque": "00001357"}], "facturas_ing": [], "costos": [], "ingresos_extras": [], "total_egr": 4583464.87, "total_ing": 0, "net": -4583464.87}, {"week_start": "2027-02-22", "week_end": "2027-02-28", "label": "22/02 – 28/02", "mes": "February 2027", "cheques": [{"fecha": "2027-02-28", "emitido_a": "AMPARAR S.R.L.", "monto": 3326410.74, "estado": "pendiente", "n_cheque": "00001313"}, {"fecha": "2027-02-28", "emitido_a": "AMPARAR S.R.L.", "monto": 2010712.29, "estado": "pendiente", "n_cheque": "00001223"}, {"fecha": "2027-02-28", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 3675862.41, "estado": "pendiente", "n_cheque": "00001374"}, {"fecha": "2027-02-28", "emitido_a": "INDUSMED SAS", "monto": 1245000.0, "estado": "pendiente", "n_cheque": "00001355"}, {"fecha": "2027-02-28", "emitido_a": "GPAL BIOQUIMICA CLINICA SAS", "monto": 1595556.03, "estado": "pendiente", "n_cheque": "00001361"}, {"fecha": "2027-02-28", "emitido_a": "DE LA VILLA SERVICIOS ASISTENCIALES S.A", "monto": 655814.81, "estado": "pendiente", "n_cheque": "00001380"}, {"fecha": "2027-02-28", "emitido_a": "CIPREM S.R.L.", "monto": 12273281.36, "estado": "pendiente", "n_cheque": "00001280"}, {"fecha": "2027-02-28", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 4149724.68, "estado": "pendiente", "n_cheque": "00001286"}, {"fecha": "2027-02-28", "emitido_a": "SANATORIO DEL SALVADOR PRIVADO SA", "monto": 3153432.08, "estado": "pendiente", "n_cheque": "00001277"}, {"fecha": "2027-02-28", "emitido_a": "CIPREM S.R.L.", "monto": 6331530.45, "estado": "pendiente", "n_cheque": "00001323"}, {"fecha": "2027-02-28", "emitido_a": "NEPHROS SRL", "monto": 3986666.66, "estado": "pendiente", "n_cheque": "00001329"}, {"fecha": "2027-02-28", "emitido_a": "SOCIEDAD DE BENEFICENCIA HOSPITAL ITALIA", "monto": 13193866.72, "estado": "pendiente", "n_cheque": "00001391"}, {"fecha": "2027-02-28", "emitido_a": "ECCO SA", "monto": 4362589.49, "estado": "pendiente", "n_cheque": "00001340"}], "facturas_ing": [], "costos": [], "ingresos_extras": [], "total_egr": 59960447.72, "total_ing": 0, "net": -59960447.72}, {"week_start": "2027-03-01", "week_end": "2027-03-07", "label": "01/03 – 07/03", "mes": "March 2027", "cheques": [{"fecha": "2027-03-03", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001177"}, {"fecha": "2027-03-05", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001178"}], "facturas_ing": [], "costos": [], "ingresos_extras": [], "total_egr": 10000000.0, "total_ing": 0, "net": -10000000.0}, {"week_start": "2027-03-08", "week_end": "2027-03-14", "label": "08/03 – 14/03", "mes": "March 2027", "cheques": [{"fecha": "2027-03-09", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001179"}, {"fecha": "2027-03-12", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001180"}, {"fecha": "2027-03-13", "emitido_a": "SINEC SA", "monto": 5000000.0, "estado": "pendiente", "n_cheque": "00001393"}], "facturas_ing": [], "costos": [], "ingresos_extras": [], "total_egr": 15000000.0, "total_ing": 0, "net": -15000000.0}]}}</script>
<script>
const STATE = JSON.parse(document.getElementById("state-data").textContent);
const STATUS_LABELS = STATE.status_labels;
const ACTIVE = ["pendiente", "en_proceso_deposito"];
const BRAND = { primary: "#1a1ac7", accent: "#22c4ec", danger: "#c0392b", success: "#0a8a5e" };
const fmtARS = new Intl.NumberFormat("es-AR", {style:"currency", currency:"ARS", maximumFractionDigits:0});
const fmtN = new Intl.NumberFormat("es-AR", {maximumFractionDigits:0});
const fmtPct = (n) => (n==null||isNaN(n))?"—":new Intl.NumberFormat("es-AR",{minimumFractionDigits:2,maximumFractionDigits:2}).format(n)+"%";
function fmtDate(iso) { if(!iso) return "—"; const [y,m,d]=iso.split("-"); return `${d}/${m}/${y}`; }
function fmtDateShort(iso) { if(!iso) return "—"; const [,m,d]=iso.split("-"); return `${d}/${m}`; }
function escapeHtml(s) { if(s==null) return ""; return String(s).replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c])); }
function todayISO() { return STATE.today; }
function addDays(iso, n) { const d=new Date(iso+"T12:00:00"); d.setDate(d.getDate()+n); return d.toISOString().slice(0,10); }
function diffDays(a,b) { return Math.round((new Date(b+"T12:00:00")-new Date(a+"T12:00:00"))/86400000); }
window.toggleCollapse = (id) => document.getElementById(id).classList.toggle("expanded");
function activateTab(tabId) {
  document.querySelectorAll(".tab").forEach(x => x.classList.remove("active"));
  document.querySelectorAll("section").forEach(x => x.classList.remove("active"));
  const btn = document.querySelector(`.tab[data-tab="${tabId}"]`);
  const sec = document.getElementById(tabId);
  if (btn) btn.classList.add("active");
  if (sec) sec.classList.add("active");
}
document.querySelectorAll(".tab").forEach(t => t.addEventListener("click", () => activateTab(t.dataset.tab)));
// Auto-activar pestaña si viene desde INICIO.php (Cash Flow card)
(function() {
  const stored = sessionStorage.getItem("fb_tab");
  if (stored) { sessionStorage.removeItem("fb_tab"); activateTab(stored); }
  else if (location.hash === "#cashflow") { activateTab("cashflow"); }
})();

function statusChipClass(s) {
  if (s==="acreditado") return "success";
  if (s==="rechazado") return "danger";
  if (s==="anulado") return "warn";
  if (s==="en_proceso_deposito") return "accent";
  return "primary";
}

const MESES_ES = ["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
function mesLabel(ym) { const [y,m]=ym.split("-"); return MESES_ES[+m-1]+" "+y; }
function populateCheckMonths() {
  const sel = document.getElementById("check-month");
  const cur = sel.value;
  const by = {};
  STATE.cheques.forEach(c => { if (c.FECHA_PAGO) { const k=c.FECHA_PAGO.slice(0,7); (by[k]=by[k]||{n:0,t:0}); by[k].n++; by[k].t+=(+c.IMPORTE||0); } });
  const keys = Object.keys(by).sort();
  sel.innerHTML = `<option value="">Todos los meses</option>` + keys.map(k => `<option value="${k}">${mesLabel(k)} (${by[k].n} cheques)</option>`).join("");
  if (keys.includes(cur)) sel.value = cur;
}
function getChequesFiltrados() {
  const filter = document.getElementById("check-filter").value;
  const month = document.getElementById("check-month").value;
  const search = document.getElementById("check-search").value.toLowerCase().trim();
  let list = STATE.cheques.slice();
  if (filter !== "all") list = list.filter(c => c.ESTADO === filter);
  if (month) list = list.filter(c => (c.FECHA_PAGO||"").slice(0,7) === month);
  if (search) list = list.filter(c =>
    (c.BENEFICIARIO||"").toLowerCase().includes(search) ||
    (c.N_CHEQUE||"").toLowerCase().includes(search) ||
    (c.BANCO||"").toLowerCase().includes(search));
  list.sort((a,b) => (a.FECHA_PAGO||"").localeCompare(b.FECHA_PAGO||""));
  return list;
}
function descargarChequesExcel() {
  const list = getChequesFiltrados();
  if (!list.length) { alert("No hay cheques para descargar con estos filtros."); return; }
  if (typeof XLSX === "undefined") { alert("No se pudo cargar la libreria de Excel (se necesita internet). Reintenta."); return; }
  const month = document.getElementById("check-month").value;
  const filtro = document.getElementById("check-filter");
  const r0 = v => Math.round(+v||0);
  const total = list.reduce((s,c)=>s+(+c.IMPORTE||0),0);
  const por = {};
  list.forEach(c => { const k=STATUS_LABELS[c.ESTADO]||c.ESTADO||"Sin estado"; (por[k]=por[k]||{n:0,t:0}); por[k].n++; por[k].t+=(+c.IMPORTE||0); });
  const res = [["Cheques por vencimiento - " + (month ? mesLabel(month) : "Todos los meses")],
               ["Estado filtrado: " + filtro.options[filtro.selectedIndex].text + (document.getElementById("check-search").value ? " | Busqueda: " + document.getElementById("check-search").value : "")],
               [], ["Estado","Cantidad","Importe"]];
  Object.keys(por).forEach(k => res.push([k, por[k].n, r0(por[k].t)]));
  res.push(["TOTAL", list.length, r0(total)]);
  if (!month) {
    res.push([], ["Mes de vencimiento","Cantidad","Importe"]);
    const bm = {};
    list.forEach(c => { const k=(c.FECHA_PAGO||"Sin fecha").slice(0,7); (bm[k]=bm[k]||{n:0,t:0}); bm[k].n++; bm[k].t+=(+c.IMPORTE||0); });
    Object.keys(bm).sort().forEach(k => res.push([k==="Sin fecha"?k:mesLabel(k), bm[k].n, r0(bm[k].t)]));
  }
  const det = [["Nº cheque","Banco","Beneficiario","Fecha de pago (vencimiento)","Importe","Estado","Estado banco"]];
  list.forEach(c => det.push([c.N_CHEQUE||"", c.BANCO||"", c.BENEFICIARIO||"", fmtDate(c.FECHA_PAGO), r0(c.IMPORTE), STATUS_LABELS[c.ESTADO]||c.ESTADO||"", c.ESTADO_BANCO||""]));
  det.push([]); det.push(["","","TOTAL","", r0(total), list.length+" cheques",""]);
  const w1 = XLSX.utils.aoa_to_sheet(res); w1["!cols"]=[{wch:34},{wch:12},{wch:20}];
  const w2 = XLSX.utils.aoa_to_sheet(det); w2["!cols"]=[{wch:12},{wch:38},{wch:44},{wch:26},{wch:16},{wch:16},{wch:16}];
  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, w1, "Resumen");
  XLSX.utils.book_append_sheet(wb, w2, "Cheques");
  XLSX.writeFile(wb, "Cheques_" + (month || "todos-los-meses") + ".xlsx");
}
function renderCheques() {
  if (!window._checkMonthsInit) { populateCheckMonths(); window._checkMonthsInit = true; }
  const list = getChequesFiltrados();
  const tb = document.getElementById("check-totalbar");
  if (!list.length) {
    tb.innerHTML = `<div class="item"><div class="lbl">Sin resultados</div></div>`;
  } else {
    const total = list.reduce((s,c) => s+(+c.IMPORTE||0), 0);
    const pend = list.filter(c => c.ESTADO==="pendiente");
    const ep = list.filter(c => c.ESTADO==="en_proceso_deposito");
    const acr = list.filter(c => c.ESTADO==="acreditado");
    let parts = [`<div class="item"><div class="lbl">${list.length} cheques</div><div class="val">${fmtARS.format(total)}</div></div>`];
    if (pend.length) parts.push(`<div class="sep"></div><div class="item"><div class="lbl">Pendientes</div><div class="val danger">${pend.length} · ${fmtARS.format(pend.reduce((s,c)=>s+(+c.IMPORTE||0),0))}</div></div>`);
    if (ep.length) parts.push(`<div class="sep"></div><div class="item"><div class="lbl">En depósito</div><div class="val accent">${ep.length} · ${fmtARS.format(ep.reduce((s,c)=>s+(+c.IMPORTE||0),0))}</div></div>`);
    if (acr.length) parts.push(`<div class="sep"></div><div class="item"><div class="lbl">Acreditados</div><div class="val success">${acr.length} · ${fmtARS.format(acr.reduce((s,c)=>s+(+c.IMPORTE||0),0))}</div></div>`);
    tb.innerHTML = parts.join("");
  }
  const tbody = document.querySelector("#check-table tbody");
  if (!list.length) { tbody.innerHTML = `<tr><td colspan="7" class="empty">Sin cheques.</td></tr>`; return; }
  tbody.innerHTML = list.map(c => {
    const sCl = statusChipClass(c.ESTADO);
    return `<tr><td>${escapeHtml(c.N_CHEQUE)}</td><td>${escapeHtml(c.BANCO||"—")}</td><td>${escapeHtml(c.BENEFICIARIO||"—")}</td><td>${fmtDate(c.FECHA_PAGO)}</td><td class="num">${fmtARS.format(+c.IMPORTE||0)}</td><td><span class="chip ${sCl}">${STATUS_LABELS[c.ESTADO]||c.ESTADO}</span></td><td><span class="chip">${escapeHtml(c.ESTADO_BANCO||"")}</span></td></tr>`;
  }).join("");
}
document.getElementById("check-filter").addEventListener("change", renderCheques);
document.getElementById("check-month").addEventListener("change", renderCheques);
document.getElementById("btn-check-xls").addEventListener("click", descargarChequesExcel);
document.getElementById("check-search").addEventListener("input", renderCheques);
document.getElementById("btn-check-reset").addEventListener("click", () => {
  document.getElementById("check-filter").value = "all";
  document.getElementById("check-month").value = "";
  document.getElementById("check-search").value = "";
  renderCheques();
});

function renderGastos() {
  const fM = document.getElementById("expense-filter-method").value;
  const fS = document.getElementById("expense-filter-status").value;
  let list = STATE.gastos.slice();
  if (fM !== "all") list = list.filter(x => x.METODO === fM);
  if (fS !== "all") list = list.filter(x => x.ESTADO === fS);
  list.sort((a,b) => (a.FECHA||"").localeCompare(b.FECHA||""));
  document.getElementById("expense-count").textContent = `${list.length} gastos`;
  const tbody = document.querySelector("#expense-table tbody");
  if (!list.length) { tbody.innerHTML = `<tr><td colspan="6" class="empty">Sin gastos.</td></tr>`; return; }
  tbody.innerHTML = list.map(x => {
    const sCh = x.ESTADO === "pagado" ? `<span class="chip success">Pagado</span>` : `<span class="chip warn">Proyectado</span>`;
    return `<tr><td>${fmtDate(x.FECHA)}</td><td>${escapeHtml(x.CONCEPTO)}</td><td><span class="chip">${escapeHtml(x.METODO)}</span></td><td><span class="chip">${escapeHtml(x.CATEGORIA)}</span></td><td class="num" style="color:var(--danger)">−${fmtARS.format(+x.MONTO||0)}</td><td>${sCh}</td></tr>`;
  }).join("");
  const today = todayISO(); const horizon = addDays(today, 30);
  const upc = STATE.gastos.filter(x => x.ESTADO==="proyectado" && x.FECHA>=today && x.FECHA<=horizon);
  const byMethod = {}; let totalUpc = 0;
  upc.forEach(x => { byMethod[x.METODO] = (byMethod[x.METODO]||0)+(+x.MONTO||0); totalUpc += (+x.MONTO||0); });
  const cs = document.getElementById("expense-summary");
  if (!upc.length) { cs.innerHTML = `<div class="mini-card"><div class="label">Sin gastos próximos</div><div class="value">—</div></div>`; }
  else {
    const t = `<div class="mini-card danger"><div class="label">Total 30 días</div><div class="value">${fmtARS.format(totalUpc)}</div></div>`;
    cs.innerHTML = t + Object.entries(byMethod).map(([m,v]) => `<div class="mini-card"><div class="label">${escapeHtml(m)}</div><div class="value">${fmtARS.format(v)}</div></div>`).join("");
  }
}
function buildExpenseFilterOptions() {
  const sel = document.getElementById("expense-filter-method");
  const metodos = [...new Set(STATE.gastos.map(g => g.METODO))].filter(Boolean).sort();
  sel.innerHTML = `<option value="all">Todos los métodos</option>` + metodos.map(m => `<option value="${escapeHtml(m)}">${escapeHtml(m)}</option>`).join("");
}
document.getElementById("expense-filter-method").addEventListener("change", renderGastos);
document.getElementById("expense-filter-status").addEventListener("change", renderGastos);

function renderInversiones() {
  const today = todayISO();
  const list = STATE.inversiones.slice().sort((a,b) => (a.FECHA_VTO||"").localeCompare(b.FECHA_VTO||""));
  const active = list.filter(i => i.FECHA_VTO >= today).length;
  document.getElementById("invest-count").textContent = `${active} activas / ${list.length} total`;
  const tbody = document.querySelector("#invest-table tbody");
  if (!list.length) { tbody.innerHTML = `<tr><td colspan="8" class="empty">Sin inversiones.</td></tr>`; return; }
  tbody.innerHTML = list.map(inv => {
    const isActive = inv.FECHA_VTO >= today;
    const dias = inv.FECHA_INICIO ? diffDays(inv.FECHA_INICIO, inv.FECHA_VTO) : 0;
    const monto = +inv.MONTO || 0;
    const tna = +inv.TNA || 0;
    const est = (tna>0 && dias>0) ? monto * (1 + (tna/100)*(dias/365)) : monto;
    return `<tr><td><span class="chip accent">${escapeHtml(inv.TIPO)}</span></td><td>${escapeHtml(inv.PLATAFORMA||"—")}</td><td>${fmtDate(inv.FECHA_INICIO)}</td><td>${fmtDate(inv.FECHA_VTO)}</td><td class="num">${fmtARS.format(monto)}</td><td class="num">${tna?fmtPct(tna):"—"}</td><td class="num">${fmtARS.format(est)}</td><td><span class="chip ${isActive?"success":""}">${isActive?"Activa":"Vencida"}</span></td></tr>`;
  }).join("");
}

function renderMovimientos() {
  const list = STATE.movimientos.slice().sort((a,b) => (a.FECHA||"").localeCompare(b.FECHA||""));
  document.getElementById("movement-count").textContent = `${list.length} movimientos`;
  const tbody = document.querySelector("#movement-table tbody");
  if (!list.length) { tbody.innerHTML = `<tr><td colspan="4" class="empty">Sin movimientos.</td></tr>`; return; }
  tbody.innerHTML = list.map(m => {
    const ch = m.TIPO === "ingreso" ? `<span class="chip success">Ingreso</span>` : `<span class="chip warn">Egreso</span>`;
    return `<tr><td>${fmtDate(m.FECHA)}</td><td>${ch}</td><td>${escapeHtml(m.CONCEPTO)}</td><td class="num">${fmtARS.format(+m.MONTO||0)}</td></tr>`;
  }).join("");
}

// === Buffer de saldos pendientes (cambios in-memory que aun no se guardaron al CSV) ===
let saldosPendientes = [];

function renderSaldos() {
  const combined = STATE.saldos.slice();
  saldosPendientes.forEach(p => {
    const idx = combined.findIndex(s => s.FECHA === p.FECHA && s.CUENTA === p.CUENTA);
    if (idx >= 0) combined[idx] = { ...combined[idx], ...p, _pendiente: true };
    else combined.push({ ...p, _pendiente: true });
  });
  combined.sort((a,b) => (b.FECHA||"").localeCompare(a.FECHA||""));
  document.getElementById("balance-count").textContent = `${combined.length} registros`;
  const tbody = document.querySelector("#balance-table tbody");
  if (!combined.length) { tbody.innerHTML = `<tr><td colspan="5" class="empty">Sin saldos cargados. Usá el formulario de arriba.</td></tr>`; return; }
  tbody.innerHTML = combined.slice(0,100).map(b => {
    const origen = b._pendiente
      ? `<span class="chip warn">Pendiente</span>`
      : `<span class="chip">${escapeHtml(b.ARCHIVO_ORIGEN||"csv")}</span>`;
    return `<tr><td>${fmtDate(b.FECHA)}</td><td>${escapeHtml(b.CUENTA)}</td><td class="num">${fmtARS.format(+b.SALDO||0)}</td><td>${escapeHtml(b.NOTAS||"")}</td><td>${origen}</td></tr>`;
  }).join("");
  const pendBlock = document.getElementById("saldo-pending");
  if (saldosPendientes.length > 0) {
    pendBlock.style.display = "block";
    document.getElementById("saldo-pending-count").textContent = saldosPendientes.length;
  } else {
    pendBlock.style.display = "none";
  }
}

function buildSaldoCuentas() {
  const sel = document.getElementById("saldo-cuenta");
  sel.innerHTML = STATE.cuentas.map(c =>
    `<option value="${escapeHtml(c.id)}">${escapeHtml(c.nombre)}${c.banco ? " - " + escapeHtml(c.banco) : ""}</option>`
  ).join("");
  document.getElementById("saldo-fecha").value = STATE.today;
}

document.getElementById("form-saldo").addEventListener("submit", (e) => {
  e.preventDefault();
  const fecha = document.getElementById("saldo-fecha").value;
  const cuenta = document.getElementById("saldo-cuenta").value;
  const monto = parseFloat(document.getElementById("saldo-monto").value);
  const notas = document.getElementById("saldo-notas").value.trim();
  if (!fecha || isNaN(monto)) { alert("Falta fecha o monto"); return; }
  saldosPendientes = saldosPendientes.filter(p => !(p.FECHA === fecha && p.CUENTA === cuenta));
  saldosPendientes.push({ FECHA: fecha, CUENTA: cuenta, SALDO: monto, NOTAS: notas });
  document.getElementById("form-saldo").reset();
  document.getElementById("saldo-fecha").value = STATE.today;
  renderSaldos();
});

document.getElementById("btn-descartar-cambios").addEventListener("click", () => {
  if (!confirm("¿Descartar los cambios pendientes?")) return;
  saldosPendientes = [];
  renderSaldos();
});

document.getElementById("btn-descargar-saldos").addEventListener("click", () => {
  const map = {};
  STATE.saldos.forEach(s => { map[`${s.FECHA}|${s.CUENTA}`] = s; });
  saldosPendientes.forEach(p => { map[`${p.FECHA}|${p.CUENTA}`] = p; });
  const all = Object.values(map).sort((a,b) => (a.FECHA||"").localeCompare(b.FECHA||""));
  const lines = ["fecha,cuenta,saldo_apertura,notas"];
  all.forEach(s => {
    const fecha = s.FECHA || "";
    const cuenta = (s.CUENTA || "").replace(/,/g, " ");
    const saldo = (+s.SALDO || 0);
    const notas = (s.NOTAS || "").replace(/,/g, " ").replace(/\r?\n/g, " ");
    lines.push(`${fecha},${cuenta},${saldo},${notas}`);
  });
  const csv = lines.join("\n");
  const blob = new Blob([csv], { type: "text/csv;charset=utf-8" });
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = "saldos.csv";
  a.click();
  URL.revokeObjectURL(url);
  alert("Descargado.\n\n1) Movelo a 1_inputs/saldos/ (reemplaza el viejo).\n2) Doble clic en actualizar.bat.");
});

let chart30, chart90;
function getMinBalanceTotal() { return STATE.cuentas.reduce((s,a) => s + (a.min_balance||0), 0); }
function suggestInvestment(days, amount) {
  if (days<=0) return null;
  let s = "Caución 1-7 días";
  if (days>=180) s = "LECAP larga o bono corto";
  else if (days>=90) s = "LECAP corta o plazo fijo pre-cancelable";
  else if (days>=30) s = "Plazo fijo 30 días o caución renovable";
  else if (days>=7) s = "Caución 7-30 días";
  const diff = ((STATE.params.caucionRate||0)-(STATE.params.fciRate||0))/100;
  return { suggestion: s, extra: amount*diff*(days/365) };
}

function renderDashboard() {
  const today = todayISO();
  const apertura = STATE.points30.length ? STATE.points30[0].balance - (STATE.points30[0].inflow||0) + (STATE.points30[0].outflow||0) : 0;
  const sortedB = STATE.saldos.slice().sort((a,b) => (b.FECHA||"").localeCompare(a.FECHA||""));
  const latestDate = sortedB.length ? sortedB[0].FECHA : null;
  document.getElementById("kpi-balance").textContent = fmtARS.format(apertura);
  document.getElementById("kpi-balance-sub").textContent = latestDate ? `Apertura desde ${fmtDate(latestDate)}` : "Sin saldos";
  document.getElementById("projection-hint").textContent = latestDate ? `Última carga: ${fmtDate(latestDate)}` : "Cargá un saldo en la pestaña Saldos";

  const activeInv = STATE.inversiones.filter(i => i.FECHA_VTO >= today);
  const invTotal = activeInv.reduce((s,i) => s+(+i.MONTO||0), 0);
  document.getElementById("kpi-invest").textContent = fmtARS.format(invTotal);
  document.getElementById("kpi-invest-sub").textContent = `${activeInv.length} posiciones`;

  const active = STATE.cheques.filter(c => ACTIVE.includes(c.ESTADO));
  const cR = active.filter(c => c.TIPO==="recibido").reduce((s,c) => s+(+c.IMPORTE||0), 0);
  const cE = active.filter(c => c.TIPO==="emitido").reduce((s,c) => s+(+c.IMPORTE||0), 0);
  document.getElementById("kpi-checks").textContent = fmtARS.format(cR-cE);
  document.getElementById("kpi-checks-sub").textContent = `+${fmtARS.format(cR)} / −${fmtARS.format(cE)}`;

  const horizon = addDays(today, 30);
  const upcExp = STATE.gastos.filter(x => x.ESTADO==="proyectado" && x.FECHA>=today && x.FECHA<=horizon);
  const eT = upcExp.reduce((s,x) => s+(+x.MONTO||0), 0);
  document.getElementById("kpi-expenses").textContent = fmtARS.format(eT);
  document.getElementById("kpi-expenses-sub").textContent = `${upcExp.length} gastos`;
  document.getElementById("kpi-total").textContent = fmtARS.format(apertura + invTotal + (cR-cE));

  drawChart30();
  drawChart90();
  renderAlerts();
  renderUpcoming();
  renderSimulador();

  document.getElementById("last-update").textContent = STATE.info_corrida.fecha ? `Generado: ${STATE.info_corrida.fecha}` : "";
}

function drawChart30() {
  const ctx = document.getElementById("chart-30");
  const labels = STATE.points30.map(p => fmtDateShort(p.date));
  const min = getMinBalanceTotal();
  const buffer = STATE.params.buffer || 0;
  if (chart30) chart30.destroy();
  const cctx = ctx.getContext("2d");
  const grad = cctx.createLinearGradient(0,0,0,320);
  grad.addColorStop(0,"rgba(26,26,199,0.20)"); grad.addColorStop(1,"rgba(34,196,236,0.05)");
  chart30 = new Chart(ctx, { type:"line", data: {
    labels,
    datasets: [
      { label:"Saldo cierre", data: STATE.points30.map(p => p.balance), borderColor: BRAND.primary, backgroundColor: grad, fill:true, tension:0.25, pointRadius:2, pointBackgroundColor: BRAND.primary, borderWidth:2.5 },
      { label:"Mínimo", data: STATE.points30.map(() => min), borderColor: BRAND.danger, borderDash:[4,4], pointRadius:0, borderWidth:1.5, fill:false },
      { label:"Umbral", data: STATE.points30.map(() => min+buffer), borderColor: BRAND.success, borderDash:[2,4], pointRadius:0, borderWidth:1.5, fill:false }
    ]
  }, options: { responsive:true, maintainAspectRatio:false,
    plugins: { legend:{display:false}, tooltip:{callbacks:{label:c=>c.dataset.label+": "+fmtARS.format(c.raw)}} },
    scales: { y:{ticks:{callback:v=>fmtN.format(v),color:"#5b6385"},grid:{color:"rgba(17,22,61,0.06)"}}, x:{ticks:{maxRotation:0,autoSkip:true,maxTicksLimit:12,color:"#5b6385"},grid:{display:false}} }
  }});
}
function drawChart90() {
  const weeks = [];
  for (let i=0;i<STATE.points90.length;i+=7) {
    const slice = STATE.points90.slice(i, i+7); if (!slice.length) continue;
    weeks.push({ label: fmtDateShort(slice[0].date), avg: slice.reduce((s,p) => s+p.balance, 0)/slice.length, min: Math.min(...slice.map(p=>p.balance)), max: Math.max(...slice.map(p=>p.balance)) });
  }
  const ctx = document.getElementById("chart-90"); if (chart90) chart90.destroy();
  const min = getMinBalanceTotal();
  chart90 = new Chart(ctx, { type:"bar", data: {
    labels: weeks.map(w => w.label),
    datasets: [
      { type:"line", label:"Mín. ref", data: weeks.map(() => min), borderColor: BRAND.danger, borderDash:[4,4], pointRadius:0, borderWidth:1.5, fill:false },
      { label:"Mín semana", data: weeks.map(w => w.min), backgroundColor:"rgba(192,57,43,0.55)", borderRadius:3 },
      { label:"Promedio", data: weeks.map(w => w.avg), backgroundColor:"rgba(26,26,199,0.75)", borderRadius:3 },
      { label:"Máx semana", data: weeks.map(w => w.max), backgroundColor:"rgba(34,196,236,0.75)", borderRadius:3 }
    ]
  }, options: { responsive:true, maintainAspectRatio:false,
    plugins: { legend:{position:"bottom", labels:{boxWidth:10,font:{size:11},color:"#5b6385"}}, tooltip:{callbacks:{label:c=>c.dataset.label+": "+fmtARS.format(c.raw)}} },
    scales: { y:{ticks:{callback:v=>fmtN.format(v),color:"#5b6385"},grid:{color:"rgba(17,22,61,0.06)"}}, x:{ticks:{color:"#5b6385"},grid:{display:false}} }
  }});
}

function renderAlerts() {
  const c = document.getElementById("alerts-container");
  const summary = document.getElementById("alerts-summary");
  const panel = document.getElementById("alerts-panel");
  if (!STATE.saldos.length) {
    c.innerHTML = `<div class="alert info"><span class="icon">i</span><div>No hay saldos cargados. Cargá uno en la pestaña <strong>Saldos</strong> o pegá un CSV en <code>1_inputs/saldos/</code>.</div></div>`;
    summary.innerHTML = `<span class="badge info">setup pendiente</span>`;
    panel.classList.add("expanded"); return;
  }
  const items = []; let dangerCount=0, warnCount=0, successCount=0, infoCount=0;
  if (STATE.shortfalls && STATE.shortfalls.length) {
    const first = STATE.shortfalls[0]; const tot = Math.max(...STATE.shortfalls.map(s => s.deficit)); dangerCount++;
    items.push(`<div class="alert danger"><span class="icon">▼</span><div><strong>Necesidad de fondeo</strong> el ${fmtDate(first.date)}: faltarían <strong>${fmtARS.format(tot)}</strong>. ${STATE.shortfalls.length>1?`(${STATE.shortfalls.length} días con déficit)`:""}</div></div>`);
  }
  (STATE.surplus_windows||[]).forEach(w => {
    if (w.days < 2) return; successCount++;
    const sug = suggestInvestment(w.days, w.min_surplus);
    const extra = sug && sug.extra > 0 ? ` Sobre FCI ~<strong>${fmtARS.format(sug.extra)}</strong> extra.` : "";
    items.push(`<div class="alert success"><span class="icon">▲</span><div><strong>Excedente</strong> ${fmtDate(w.start)} a ${fmtDate(w.end)} (<strong>${w.days}d</strong>): <strong>${fmtARS.format(w.min_surplus)}</strong> → <strong>${sug.suggestion}</strong>.${extra}</div></div>`);
  });
  const today = todayISO();
  STATE.inversiones.filter(i => i.FECHA_VTO >= today && i.FECHA_VTO <= addDays(today,7)).forEach(inv => {
    infoCount++;
    items.push(`<div class="alert info"><span class="icon">●</span><div><strong>Vence ${escapeHtml(inv.TIPO)}</strong> el ${fmtDate(inv.FECHA_VTO)} por ${fmtARS.format(+inv.MONTO||0)}.</div></div>`);
  });
  STATE.cheques.filter(c => ACTIVE.includes(c.ESTADO) && c.FECHA_PAGO >= today && c.FECHA_PAGO <= addDays(today,3) && c.TIPO==="emitido").forEach(c => {
    warnCount++;
    items.push(`<div class="alert warn"><span class="icon">✎</span><div><strong>Cheque ${c.ESTADO==="en_proceso_deposito"?"en depósito":"emitido"}</strong> a ${escapeHtml(c.BENEFICIARIO||c.N_CHEQUE)} se debita el ${fmtDate(c.FECHA_PAGO)} por ${fmtARS.format(+c.IMPORTE||0)}.</div></div>`);
  });
  STATE.gastos.filter(x => x.ESTADO==="proyectado" && x.FECHA >= today && x.FECHA <= addDays(today,7)).sort((a,b) => (+b.MONTO||0)-(+a.MONTO||0)).slice(0,3).forEach(x => {
    warnCount++;
    items.push(`<div class="alert warn"><span class="icon">↓</span><div><strong>Gasto próximo</strong>: ${escapeHtml(x.CONCEPTO)} (${escapeHtml(x.METODO)}) el ${fmtDate(x.FECHA)} por ${fmtARS.format(+x.MONTO||0)}.</div></div>`);
  });
  if (!items.length) { items.push(`<div class="alert success"><span class="icon">✓</span><div>Sin alertas.</div></div>`); successCount++; }
  c.innerHTML = items.join("");
  const chips = [];
  if (dangerCount) chips.push(`<span class="badge danger">${dangerCount} crítica${dangerCount>1?"s":""}</span>`);
  if (warnCount) chips.push(`<span class="badge warn">${warnCount} aviso${warnCount>1?"s":""}</span>`);
  if (successCount && !dangerCount) chips.push(`<span class="badge success">${successCount} oportunidad${successCount>1?"es":""}</span>`);
  if (infoCount) chips.push(`<span class="badge info">${infoCount} info</span>`);
  if (!chips.length) chips.push(`<span class="badge success">todo OK</span>`);
  summary.innerHTML = chips.join(" ");
  if (dangerCount > 0) panel.classList.add("expanded");
}

function renderUpcoming() {
  const fromDate = document.getElementById("upcoming-from").value;
  const toDate = document.getElementById("upcoming-to").value;
  const typeF = document.getElementById("upcoming-type").value;
  const search = document.getElementById("upcoming-search").value.toLowerCase().trim();
  const rows = [];
  STATE.points30.forEach(p => p.events.forEach((ev,i) => rows.push({
    date:p.date, kind:ev.kind, type:ev.type, concept:ev.concept,
    amount:ev.sign*ev.amount, balance:p.balance, _ord:i
  })));
  let filtered = rows;
  if (fromDate) filtered = filtered.filter(r => r.date >= fromDate);
  if (toDate) filtered = filtered.filter(r => r.date <= toDate);
  if (typeF !== "all") {
    if (typeF === "ingresos") filtered = filtered.filter(r => r.amount > 0);
    else if (typeF === "egresos") filtered = filtered.filter(r => r.amount < 0);
    else filtered = filtered.filter(r => r.kind === typeF);
  }
  if (search) filtered = filtered.filter(r => (r.concept||"").toLowerCase().includes(search) || (r.type||"").toLowerCase().includes(search));
  // Ordenar por fecha y orden original dentro del dia
  filtered.sort((a,b) => a.date < b.date ? -1 : a.date > b.date ? 1 : a._ord - b._ord);
  document.getElementById("upcoming-count").textContent = `${filtered.length} eventos`;
  document.getElementById("upcoming-hint").textContent = (fromDate||toDate) ? `${fromDate?fmtDate(fromDate):"—"} a ${toDate?fmtDate(toDate):"—"}` : "próximos 30 días";
  // Totalizador del rango filtrado
  const tot_in = filtered.filter(r => r.amount > 0).reduce((s,r) => s+r.amount, 0);
  const tot_eg = filtered.filter(r => r.amount < 0).reduce((s,r) => s+r.amount, 0);
  const tot_nt = tot_in + tot_eg;
  document.getElementById("upcoming-totals").innerHTML =
    `<span style="color:var(--success)">+${fmtARS.format(tot_in)}</span>` +
    ` <span style="color:var(--muted)">·</span> ` +
    `<span style="color:var(--danger)">${fmtARS.format(tot_eg)}</span>` +
    ` <span style="color:var(--muted)">·</span> ` +
    `<span style="color:${tot_nt>=0?'var(--success)':'var(--danger)'};">Neto ${fmtARS.format(tot_nt)}</span>`;

  // ---- SALDO INICIAL: balance del día anterior al primer dia del rango ----
  // Si hay fromDate: tomamos el balance del último punto previo a fromDate.
  //                  Si no hay punto previo (fromDate <= primer punto), restamos
  //                  los movimientos del fromDate al balance de ese día.
  // Si no hay fromDate: usamos el balance del día anterior al primer evento.
  let saldoInicial = 0;
  let fechaInicial = null;
  if (filtered.length) {
    const firstD = fromDate || filtered[0].date;
    // Punto previo
    const prev = STATE.points30.filter(p => p.date < firstD)
                                .sort((a,b) => b.date.localeCompare(a.date))[0];
    if (prev) {
      saldoInicial = prev.balance;
      fechaInicial = prev.date;
    } else {
      // No hay punto previo: usar balance del primer dia del rango menos sus movimientos
      const sameDay = STATE.points30.find(p => p.date === firstD);
      if (sameDay) {
        const mov = sameDay.events.reduce((s,ev) => s + ev.sign*ev.amount, 0);
        saldoInicial = sameDay.balance - mov;
        fechaInicial = firstD; // representa el inicio del día (antes de movimientos)
      }
    }
  }

  // Acumular saldo evento por evento
  let acum = saldoInicial;
  filtered.forEach(r => { acum += r.amount; r._saldoAcum = acum; });

  const tbody = document.querySelector("#upcoming-table tbody");
  if (!filtered.length) { tbody.innerHTML = `<tr><td colspan="5" class="empty">Sin eventos.</td></tr>`; return; }
  // Fila destacada de saldo inicial
  const lblIni = fechaInicial
    ? `Saldo inicial al cierre ${fmtDate(fechaInicial)}`
    : `Saldo inicial`;
  let rowsHtml = `<tr style="background:#eef2ff;font-weight:600;">`
    + `<td>—</td>`
    + `<td><span class="chip" style="background:#dbe1ff;color:var(--primary);">SI</span></td>`
    + `<td>${lblIni}</td>`
    + `<td class="num" style="color:var(--muted);">—</td>`
    + `<td class="num" style="color:${saldoInicial>=0?'var(--primary)':'var(--danger)'};">${fmtARS.format(saldoInicial)}</td>`
    + `</tr>`;
  rowsHtml += filtered.map(r => {
    const cl = r.amount >= 0 ? "success" : "danger"; const sg = r.amount >= 0 ? "+" : "";
    const acColor = r._saldoAcum >= 0 ? "var(--primary)" : "var(--danger)";
    return `<tr><td>${fmtDate(r.date)}</td><td><span class="chip ${cl}">${escapeHtml(r.type)}</span></td><td>${escapeHtml(r.concept)}</td><td class="num" style="color:${r.amount>=0?'var(--success)':'var(--danger)'}">${sg}${fmtARS.format(r.amount)}</td><td class="num" style="color:${acColor};font-weight:600;">${fmtARS.format(r._saldoAcum)}</td></tr>`;
  }).join("");
  tbody.innerHTML = rowsHtml;
}
["upcoming-from","upcoming-to","upcoming-type","upcoming-search"].forEach(id => {
  document.getElementById(id).addEventListener("input", renderUpcoming);
  document.getElementById(id).addEventListener("change", renderUpcoming);
});
document.getElementById("btn-upcoming-reset").addEventListener("click", () => {
  document.getElementById("upcoming-from").value = "";
  document.getElementById("upcoming-to").value = "";
  document.getElementById("upcoming-type").value = "all";
  document.getElementById("upcoming-search").value = "";
  renderUpcoming();
});

/* ================== SIMULADOR DE FONDEO ================== */
function fmtNumAR(n) {
  if (n === null || n === undefined || n === "" || isNaN(n)) return "";
  return new Intl.NumberFormat("es-AR", {maximumFractionDigits:2}).format(+n);
}
function parseNumAR(s) {
  if (typeof s !== "string") return parseFloat(s) || 0;
  // Saca puntos de miles y deja coma decimal -> punto
  s = s.replace(/\./g, "").replace(",", ".").trim();
  return parseFloat(s) || 0;
}

const SIM_K_ING = "flujo_sim_ingresos";
const SIM_K_EXT = "flujo_sim_extras";
const SIM_K_FECHA = "flujo_sim_fecha";

function simReadList(key, def) {
  try { return JSON.parse(localStorage.getItem(key) || def); } catch(e) { return JSON.parse(def); }
}
function simSaveList(key, list) {
  try { localStorage.setItem(key, JSON.stringify(list)); } catch(e) {}
}

function simGetFechaHasta() {
  let v = document.getElementById("sim-fecha-hasta").value;
  if (!v) {
    v = localStorage.getItem(SIM_K_FECHA) || addDays(todayISO(), 30);
    document.getElementById("sim-fecha-hasta").value = v;
  }
  return v;
}

function simChequesAlDia(hasta) {
  const inclEP = document.getElementById("sim-chk-ep")?.checked;
  const today = todayISO();

  // Pendientes siempre incluidos
  const pendientes = STATE.cheques.filter(c =>
    c.ESTADO === "pendiente" && c.FECHA_PAGO && c.FECHA_PAGO <= hasta);
  // En proceso: solo si el checkbox está tildado
  const enProceso = STATE.cheques.filter(c =>
    c.ESTADO === "en_proceso_deposito" && c.FECHA_PAGO && c.FECHA_PAGO <= hasta);

  const lista = inclEP ? [...pendientes, ...enProceso] : pendientes;
  const tot = lista.reduce((s,c) => s + (+c.IMPORTE || 0), 0);

  // Detalle: vencidos vs futuros
  const vencidos = lista.filter(c => c.FECHA_PAGO < today);
  const futuros  = lista.filter(c => c.FECHA_PAGO >= today);
  const txtDet   = `${vencidos.length} ya vencidos (${fmtARS.format(vencidos.reduce((s,c)=>s+(+c.IMPORTE||0),0))}) · ${futuros.length} futuros (${fmtARS.format(futuros.reduce((s,c)=>s+(+c.IMPORTE||0),0))})`;
  const detEl = document.getElementById("sim-cheques-detalle");
  if (detEl) detEl.textContent = txtDet;

  // Info en proceso
  const epTot = enProceso.reduce((s,c) => s + (+c.IMPORTE || 0), 0);
  const epEl = document.getElementById("sim-ep-monto");
  if (epEl) {
    if (inclEP && epTot > 0) {
      epEl.textContent = `(incl. ${fmtARS.format(epTot)} en proceso · ${enProceso.length} chq)`;
    } else if (!inclEP && epTot > 0) {
      epEl.textContent = `+ ${fmtARS.format(epTot)} en proceso (no incluido)`;
    } else {
      epEl.textContent = "";
    }
  }

  return { lista, total: tot };
}
function simCarteraTotal() {
  return STATE.cheques.filter(c =>
    ACTIVE.includes(c.ESTADO) && c.TIPO === "recibido")
    .reduce((s,c) => s + (+c.IMPORTE || 0), 0);
}
function simSaldoMinimoEnRango(hasta) {
  const today = todayISO();
  const slice = STATE.points30.filter(p => p.date >= today && p.date <= hasta);
  if (!slice.length) return { val: null, fecha: null };
  let m = slice[0];
  slice.forEach(p => { if (p.balance < m.balance) m = p; });
  return { val: m.balance, fecha: m.date };
}

function simRenderTabla(tblId, key, ingreso) {
  const list = simReadList(key, "[]");
  const tbody = document.querySelector("#"+tblId+" tbody");
  if (!list.length) {
    tbody.innerHTML = `<tr><td colspan="3" class="muted" style="text-align:center;padding:10px;font-size:11.5px;">Sin filas. Click en "+ Agregar" para sumar ${ingreso?"un ingreso":"un recurso"}.</td></tr>`;
    return 0;
  }
  let tot = 0;
  tbody.innerHTML = list.map((r,i) => {
    tot += (+r.m || 0);
    return `<tr data-i="${i}">
      <td style="padding:3px 6px;"><input class="sim-c" data-k="${key}" data-i="${i}" type="text" value="${escapeHtml(r.c||"")}" placeholder="concepto" style="width:100%;border:1px solid var(--line);border-radius:5px;padding:4px 6px;font-size:12px;"></td>
      <td style="padding:3px 6px;text-align:right;"><input class="sim-m" data-k="${key}" data-i="${i}" type="text" inputmode="decimal" value="${fmtNumAR(r.m||0)}" style="width:140px;border:1px solid var(--line);border-radius:5px;padding:4px 6px;font-size:12px;text-align:right;"></td>
      <td style="padding:3px 0;width:24px;text-align:center;"><button class="sim-x" data-k="${key}" data-i="${i}" title="Eliminar" style="border:none;background:none;cursor:pointer;color:var(--danger);font-size:14px;">×</button></td>
    </tr>`;
  }).join("");
  return tot;
}

function renderSimulador() {
  const hasta = simGetFechaHasta();
  localStorage.setItem(SIM_K_FECHA, hasta);

  // Cheques al dia
  const chq = simChequesAlDia(hasta);
  document.getElementById("sim-cheques-total").textContent = "−" + fmtARS.format(chq.total);
  document.getElementById("sim-cheques-cant").textContent = `${chq.lista.length} cheques · al ${fmtDate(hasta)}`;

  // Ingresos
  const totIng = simRenderTabla("sim-ingresos-tbl", SIM_K_ING, true);
  document.getElementById("sim-ingresos-total").textContent = fmtARS.format(totIng);

  // Recursos adicionales
  const totExt = simRenderTabla("sim-extras-tbl", SIM_K_EXT, false);
  const cartera = simCarteraTotal();
  document.getElementById("sim-cartera-total").textContent = fmtARS.format(cartera);
  document.getElementById("sim-extras-total").textContent = fmtARS.format(cartera + totExt);

  // Necesidad de fondeo (sin extras)
  const fondeo = totIng - chq.total;  // negativo = falta plata
  const fondMonto = document.getElementById("sim-fondeo-monto");
  const fondBlock = document.getElementById("sim-fondeo-block");
  if (fondeo < 0) {
    fondMonto.textContent = fmtARS.format(fondeo);
    fondMonto.style.color = "var(--danger)";
    fondBlock.style.background = "#fff7f7";
    fondBlock.style.borderColor = "#f0c0c0";
    document.getElementById("sim-fondeo-desc").textContent = "Te falta esta plata para cubrir los cheques";
  } else {
    fondMonto.textContent = "+" + fmtARS.format(fondeo);
    fondMonto.style.color = "var(--success)";
    fondBlock.style.background = "#f3faf6";
    fondBlock.style.borderColor = "#bfe6cf";
    document.getElementById("sim-fondeo-desc").textContent = "Te sobra esta plata después de los cheques";
  }

  // Cobertura
  const cob = chq.total > 0 ? (totIng / chq.total * 100) : 0;
  document.getElementById("sim-cobertura").textContent = chq.total > 0 ? `${cob.toFixed(1)}%` : "—";

  // Saldo mínimo
  const sm = simSaldoMinimoEnRango(hasta);
  document.getElementById("sim-saldo-min").textContent = sm.val !== null
    ? `${fmtARS.format(sm.val)} (${fmtDate(sm.fecha)})`
    : "—";

  // Saldo final escenario = fondeo + cartera + extras
  const finalSaldo = fondeo + cartera + totExt;
  const finalEl = document.getElementById("sim-saldo-final");
  finalEl.textContent = (finalSaldo >= 0 ? "+" : "") + fmtARS.format(finalSaldo);
  finalEl.style.color = finalSaldo >= 0 ? "var(--success)" : "var(--danger)";
}

/* Handlers del simulador */
function simAddRow(key) {
  const list = simReadList(key, "[]");
  list.push({c:"", m:0});
  simSaveList(key, list);
  renderSimulador();
}
function simDelRow(key, i) {
  const list = simReadList(key, "[]");
  list.splice(i, 1);
  simSaveList(key, list);
  renderSimulador();
}
function simEditRow(key, i, field, val) {
  const list = simReadList(key, "[]");
  if (i >= list.length) return;
  if (field === "c") list[i].c = val;
  else if (field === "m") list[i].m = parseFloat(val) || 0;
  simSaveList(key, list);
}

document.getElementById("sim-fecha-hasta").addEventListener("change", renderSimulador);
document.getElementById("sim-btn-hoy").addEventListener("click", () => {
  document.getElementById("sim-fecha-hasta").value = addDays(todayISO(), 30);
  renderSimulador();
});
document.getElementById("sim-btn-fin-mes").addEventListener("click", () => {
  const t = new Date();
  const last = new Date(t.getFullYear(), t.getMonth()+1, 0);
  const iso = last.toISOString().slice(0,10);
  document.getElementById("sim-fecha-hasta").value = iso;
  renderSimulador();
});
document.getElementById("sim-add-ingreso").addEventListener("click", () => simAddRow(SIM_K_ING));
document.getElementById("sim-add-extra").addEventListener("click", () => simAddRow(SIM_K_EXT));
document.getElementById("sim-chk-ep").addEventListener("change", renderSimulador);
document.getElementById("sim-btn-reset").addEventListener("click", () => {
  if (!confirm("Resetear el simulador? Se borran los ingresos y extras que cargaste.")) return;
  localStorage.removeItem(SIM_K_ING);
  localStorage.removeItem(SIM_K_EXT);
  renderSimulador();
});
document.getElementById("sim-btn-copy").addEventListener("click", () => {
  const hasta = simGetFechaHasta();
  const chq = simChequesAlDia(hasta);
  const ing = simReadList(SIM_K_ING, "[]");
  const ext = simReadList(SIM_K_EXT, "[]");
  const totIng = ing.reduce((s,r) => s+(+r.m||0), 0);
  const cartera = simCarteraTotal();
  const totExt = ext.reduce((s,r) => s+(+r.m||0), 0);
  const fondeo = totIng - chq.total;
  const finalSaldo = fondeo + cartera + totExt;
  let txt = `ESCENARIO DE FONDEO - al ${fmtDate(hasta)}\n`;
  txt += `─────────────────────────────────\n`;
  txt += `Total Cheques    ${fmtARS.format(-chq.total)}\n\n`;
  ing.forEach(r => { txt += `${(r.c||"(sin concepto)").padEnd(20)} ${fmtARS.format(+r.m||0)}\n`; });
  txt += `\nTOTAL INGRESOS   ${fmtARS.format(totIng)}\n`;
  txt += `─────────────────────────────────\n`;
  txt += `NECESIDAD FONDEO ${fmtARS.format(fondeo)}\n\n`;
  ext.forEach(r => { txt += `${(r.c||"(sin concepto)").padEnd(20)} ${fmtARS.format(+r.m||0)}\n`; });
  txt += `CHEQUES EN CARTERA  ${fmtARS.format(cartera)}\n`;
  txt += `─────────────────────────────────\n`;
  txt += `SALDO FINAL      ${fmtARS.format(finalSaldo)}\n`;
  const ta = document.getElementById("sim-clipboard");
  ta.value = txt; ta.select(); document.execCommand("copy");
  alert("Escenario copiado al portapapeles. Pegalo donde quieras.");
});

// Eventos en las tablas editables del simulador
["sim-ingresos-tbl","sim-extras-tbl"].forEach(id => {
  const tbl = document.getElementById(id);
  tbl.addEventListener("input", ev => {
    const t = ev.target;
    if (t.classList.contains("sim-c")) {
      simEditRow(t.dataset.k, parseInt(t.dataset.i,10), "c", t.value);
    } else if (t.classList.contains("sim-m")) {
      // Permitir tipear sin perder foco. Parsear con formato AR.
      simEditRow(t.dataset.k, parseInt(t.dataset.i,10), "m",
                 parseNumAR(t.value));
    } else { return; }
    // SOLO recalculamos totales (no re-renderizamos tabla, asi no se pierde el foco)
    recalcSimulador();
  });
  // Al SALIR del input de monto, lo reformateamos con puntos de miles
  tbl.addEventListener("focusout", ev => {
    const t = ev.target;
    if (t.classList.contains("sim-m")) {
      t.value = fmtNumAR(parseNumAR(t.value));
    }
  });
  // Al ENTRAR (foco) en el input de monto, mostramos el numero "limpio" para editar
  tbl.addEventListener("focusin", ev => {
    const t = ev.target;
    if (t.classList.contains("sim-m")) {
      const v = parseNumAR(t.value);
      t.value = v ? String(v) : "";
      t.select();
    }
  });
  tbl.addEventListener("click", ev => {
    const b = ev.target.closest(".sim-x");
    if (b) simDelRow(b.dataset.k, parseInt(b.dataset.i,10));
  });
});

// Recalcula SOLO totales y KPIs, sin tocar las tablas (mantiene el foco)
function recalcSimulador() {
  const hasta = simGetFechaHasta();
  localStorage.setItem(SIM_K_FECHA, hasta);
  const chq = simChequesAlDia(hasta);
  const ingList = simReadList(SIM_K_ING, "[]");
  const extList = simReadList(SIM_K_EXT, "[]");
  const totIng = ingList.reduce((s,r) => s + (+r.m || 0), 0);
  const totExt = extList.reduce((s,r) => s + (+r.m || 0), 0);
  const cartera = simCarteraTotal();
  document.getElementById("sim-cheques-total").textContent = "−" + fmtARS.format(chq.total);
  document.getElementById("sim-cheques-cant").textContent = `${chq.lista.length} cheques · al ${fmtDate(hasta)}`;
  document.getElementById("sim-ingresos-total").textContent = fmtARS.format(totIng);
  document.getElementById("sim-cartera-total").textContent = fmtARS.format(cartera);
  document.getElementById("sim-extras-total").textContent = fmtARS.format(cartera + totExt);
  const fondeo = totIng - chq.total;
  const fondMonto = document.getElementById("sim-fondeo-monto");
  const fondBlock = document.getElementById("sim-fondeo-block");
  if (fondeo < 0) {
    fondMonto.textContent = fmtARS.format(fondeo);
    fondMonto.style.color = "var(--danger)";
    fondBlock.style.background = "#fff7f7";
    fondBlock.style.borderColor = "#f0c0c0";
    document.getElementById("sim-fondeo-desc").textContent = "Te falta esta plata para cubrir los cheques";
  } else {
    fondMonto.textContent = "+" + fmtARS.format(fondeo);
    fondMonto.style.color = "var(--success)";
    fondBlock.style.background = "#f3faf6";
    fondBlock.style.borderColor = "#bfe6cf";
    document.getElementById("sim-fondeo-desc").textContent = "Te sobra esta plata después de los cheques";
  }
  const cob = chq.total > 0 ? (totIng / chq.total * 100) : 0;
  document.getElementById("sim-cobertura").textContent = chq.total > 0 ? `${cob.toFixed(1)}%` : "—";
  const sm = simSaldoMinimoEnRango(hasta);
  document.getElementById("sim-saldo-min").textContent = sm.val !== null
    ? `${fmtARS.format(sm.val)} (${fmtDate(sm.fecha)})`
    : "—";
  const finalSaldo = fondeo + cartera + totExt;
  const finalEl = document.getElementById("sim-saldo-final");
  finalEl.textContent = (finalSaldo >= 0 ? "+" : "") + fmtARS.format(finalSaldo);
  finalEl.style.color = finalSaldo >= 0 ? "var(--success)" : "var(--danger)";
}

/* ============== FIN SIMULADOR ================ */

buildExpenseFilterOptions();
buildSaldoCuentas();
renderCheques();
renderGastos();
renderInversiones();
renderMovimientos();
renderSaldos();
renderDashboard();

/* ============================================================
   CASH FLOW TAB — versión simple
   ============================================================ */

// Estado del Cash Flow (mes seleccionado + entradas locales de la sesión)
const CF_STATE = {
  mes: null,
  ingresosLocales: [],  // {cliente, monto, fecha, id}
  chqProyLocales: [],   // {beneficiario, monto, fecha, id}
  nextId: 1,
  overrides: {},        // keyed by excel row index: {excluido, montoOvr, fechaOvr}
};

function cfMesISO(d) { return d.toISOString().slice(0,7); }  // "2026-09"
function cfMesLabel(d) {
  const MESES = ["Enero","Febrero","Marzo","Abril","Mayo","Junio",
                 "Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
  return MESES[d.getMonth()] + " " + d.getFullYear();
}
function cfInMes(isoDate, mesDate) {
  if (!isoDate) return false;
  return isoDate.slice(0,7) === cfMesISO(mesDate);
}

function cfGetData() {
  const CF = STATE.cash_flow || {};
  const chqEmitidos = CF.cheques_futuros || [];
  const chqProy = CF_STATE.chqProyLocales.map(c=>({
    fecha: c.fecha, emitido_a: c.beneficiario, monto: c.monto, estado:"proyectado", n_cheque:""
  }));
  return {
    cheques: [...chqEmitidos, ...chqProy],
    chqEmitidos,
    chqProy,
    ingEst: (CF.ingresos_extras || [])
      .map((i, idx) => {
        const ovr = CF_STATE.overrides[idx] || {};
        if (ovr.excluido) return null;
        return {
          fecha: ovr.fechaOvr || i.fecha,
          descripcion: i.descripcion || i.cliente || "",
          monto: ovr.montoOvr != null ? ovr.montoOvr : i.monto,
          confirmado: true, notas: "", fuente: "excel"
        };
      })
      .filter(Boolean)
      .concat(CF_STATE.ingresosLocales.map(i=>({
        fecha: i.fecha, descripcion: i.cliente, monto: i.monto, confirmado: true,
        notas: "", fuente: "browser", _lid: i.id
      }))),
    ingReal: (CF.facturas || []).filter(f => f.cobrada && f.fecha_cobro),
  };
}

function cfBuildTimeline(mesDate) {
  const { cheques, ingEst, ingReal } = cfGetData();

  const primerDia = new Date(mesDate.getFullYear(), mesDate.getMonth(), 1);
  const ultimoDia = new Date(mesDate.getFullYear(), mesDate.getMonth()+1, 0);
  const primerISO = primerDia.toISOString().slice(0,10);
  const ultimoISO = ultimoDia.toISOString().slice(0,10);

  // Agrupar por semana lunes-domingo, pero cliqueada al mes actual
  const semanas = [];
  let cur = new Date(primerDia);
  // Retroceder al lunes de la primera semana del mes
  while (cur.getDay() !== 1) cur.setDate(cur.getDate() - 1);

  while (cur <= ultimoDia) {
    const ws = new Date(cur);
    const we = new Date(cur); we.setDate(we.getDate() + 6);
    const wsISO = ws.toISOString().slice(0,10);
    const weISO = we.toISOString().slice(0,10);

    // Clipear al rango del mes: solo días que caen dentro del mes visible
    const rangeFrom = wsISO < primerISO ? primerISO : wsISO;
    const rangeTo   = weISO > ultimoISO ? ultimoISO : weISO;

    // Si el rango clipeado no tiene días en el mes, saltar
    if (rangeFrom > ultimoISO || rangeTo < primerISO) {
      cur.setDate(cur.getDate()+7); continue;
    }

    // Filtrar eventos solo dentro del rango clipeado del mes
    const chqW  = cheques.filter(c=>c.fecha >= rangeFrom && c.fecha <= rangeTo);
    const estW  = ingEst.filter(i=>i.fecha >= rangeFrom && i.fecha <= rangeTo);
    const realW = ingReal.filter(i=>{
      const f = i.fecha_cobro || i.fecha; return f >= rangeFrom && f <= rangeTo;
    });

    // Label: muestra el rango clipeado para que quede claro cuántos días cubre
    const dFrom = new Date(rangeFrom + "T12:00:00");
    const dTo   = new Date(rangeTo   + "T12:00:00");
    const fmtD  = d => d.getDate().toString().padStart(2,'0') + "/" + (d.getMonth()+1).toString().padStart(2,'0');
    const label = rangeFrom === rangeTo ? fmtD(dFrom) : `${fmtD(dFrom)} – ${fmtD(dTo)}`;

    semanas.push({
      label,
      egr:     chqW.reduce((s,c)=>s+c.monto, 0),
      ingEst:  estW.reduce((s,i)=>s+i.monto, 0),
      ingReal: realW.reduce((s,i)=>s+(i.monto_efectivo||i.total||0), 0),
      chqW, estW, realW,
    });
    cur.setDate(cur.getDate()+7);
  }
  return semanas;
}

function cfRenderMes() {
  const mes = CF_STATE.mes;
  document.getElementById("cf-mes-label").textContent = cfMesLabel(mes);
  document.getElementById("cf-timeline-hint").textContent = cfMesLabel(mes);

  const { cheques, ingEst, ingReal } = cfGetData();
  const semanas = cfBuildTimeline(mes);
  const mesISO = cfMesISO(mes);

  // KPIs
  const totalEgr  = semanas.reduce((s,w)=>s+w.egr,0);
  const totalEst  = semanas.reduce((s,w)=>s+w.ingEst,0);
  const totalReal = semanas.reduce((s,w)=>s+w.ingReal,0);
  const bal = totalEst + totalReal - totalEgr;

  document.getElementById("cf-kpi-egr").textContent = fmtARS.format(totalEgr);
  document.getElementById("cf-kpi-ing-est").textContent = fmtARS.format(totalEst);
  document.getElementById("cf-kpi-ing-real").textContent = fmtARS.format(totalReal);
  const balEl = document.getElementById("cf-kpi-bal");
  balEl.textContent = (bal>=0?"+":"") + fmtARS.format(bal);
  balEl.style.color = bal>=0?"var(--success)":"var(--danger)";
  document.getElementById("cf-bal-card").className = "card " + (bal>=0?"success":"danger");

  // Timeline
  const tbody = document.getElementById("cf-tl-body");
  const tfoot = document.getElementById("cf-tl-foot");
  let acum = 0;
  tbody.innerHTML = semanas.map(w=>{
    const net = w.ingEst + w.ingReal - w.egr;
    acum += net;
    const netColor = net>=0?"var(--success)":"var(--danger)";
    const acumColor = acum>=0?"var(--success)":"var(--danger)";
    return `<tr>
      <td style="font-weight:600;">${w.label}</td>
      <td class="num" style="color:#c0392b;">${w.egr ? fmtARS.format(w.egr) : "<span class='muted'>—</span>"}</td>
      <td class="num" style="color:#0a8a5e;">${w.ingEst ? fmtARS.format(w.ingEst) : "<span class='muted'>—</span>"}</td>
      <td class="num" style="color:#1A2D9C;">${w.ingReal ? fmtARS.format(w.ingReal) : "<span class='muted'>—</span>"}</td>
      <td class="num" style="color:${netColor};font-weight:700;">${(net>=0?"+":"")}${fmtARS.format(net)}</td>
      <td class="num" style="color:${acumColor};font-weight:700;">${(acum>=0?"+":"")}${fmtARS.format(acum)}</td>
    </tr>`;
  }).join("");

  tfoot.innerHTML = `<tr style="background:var(--primary-soft);font-weight:700;">
    <td>TOTAL ${cfMesLabel(mes).toUpperCase()}</td>
    <td class="num" style="color:#c0392b;">${fmtARS.format(totalEgr)}</td>
    <td class="num" style="color:#0a8a5e;">${fmtARS.format(totalEst)}</td>
    <td class="num" style="color:#1A2D9C;">${fmtARS.format(totalReal)}</td>
    <td class="num" style="color:${bal>=0?"var(--success)":"var(--danger)"};">${(bal>=0?"+":"")}${fmtARS.format(bal)}</td>
    <td class="num" style="color:${bal>=0?"var(--success)":"var(--danger)"};">${(bal>=0?"+":"")}${fmtARS.format(bal)}</td>
  </tr>`;

  // Cheques emitidos del mes → 2 columnas por quincena
  const { chqEmitidos, chqProy } = cfGetData();
  const chqMes = chqEmitidos.filter(c=>c.fecha && c.fecha.slice(0,7)===mesISO)
                             .sort((a,b)=>a.fecha.localeCompare(b.fecha));
  const chq1 = chqMes.filter(c=>parseInt(c.fecha.slice(8,10))<=15);
  const chq2 = chqMes.filter(c=>parseInt(c.fecha.slice(8,10))>15);
  const renderChqHalf = (items, tbodyId, totalId) => {
    const tbody = document.querySelector(`#${tbodyId} tbody`);
    tbody.innerHTML = items.length ? items.map(c=>`<tr>
      <td style="white-space:nowrap;">${fmtDateShort(c.fecha)}</td>
      <td style="max-width:110px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="${escapeHtml(c.emitido_a)}">${escapeHtml(c.emitido_a)}</td>
      <td class="num" style="color:#c0392b;font-weight:600;">${fmtARS.format(c.monto)}</td>
    </tr>`).join("") : '<tr><td colspan="3" class="empty" style="font-size:11px;">Sin cheques</td></tr>';
    const total = items.reduce((s,c)=>s+c.monto,0);
    document.getElementById(totalId).textContent = total ? "Total: " + fmtARS.format(total) : "";
  };
  renderChqHalf(chq1, "cf-chq-1-15", "cf-chq-1-15-total");
  renderChqHalf(chq2, "cf-chq-16-fin", "cf-chq-16-fin-total");

  // Cheques proyectados (agregados en browser)
  const projTbl = document.querySelector("#cf-chq-proj-tbl tbody");
  const chqProjMes = chqProy.filter(c=>c.fecha && c.fecha.slice(0,7)===mesISO);
  projTbl.innerHTML = chqProjMes.length ? chqProjMes.map(c=>`<tr>
    <td>${escapeHtml(c.emitido_a)}</td>
    <td>${fmtDate(c.fecha)}</td>
    <td class="num" style="color:#c0392b;font-weight:600;">${fmtARS.format(c.monto)}</td>
    <td><button onclick="cfDeleteChqProy(${c._lid})" style="color:#c0392b;border:none;background:none;cursor:pointer;">✕</button></td>
  </tr>`).join("") : '<tr><td colspan="4" class="empty" style="font-size:11px;">Sin cheques proyectados agregados</td></tr>';

  // Tabla ingresos esperados (Excel + browser)
  cfRenderIngTable();

  // Ingresos reales del mes
  const realMes = ingReal.filter(f=>{
    const fc = f.fecha_cobro || f.fecha;
    return fc && fc.slice(0,7)===mesISO;
  }).sort((a,b)=>(a.fecha_cobro||a.fecha).localeCompare(b.fecha_cobro||b.fecha));
  const realTbl = document.querySelector("#cf-real-tbl tbody");
  realTbl.innerHTML = realMes.length ? realMes.map(f=>`<tr>
    <td>${fmtDate(f.fecha_cobro||f.fecha)}</td>
    <td>${escapeHtml(f.numero||"")}</td>
    <td>${escapeHtml(f.cliente)}</td>
    <td class="num" style="color:#1A2D9C;font-weight:600;">${fmtARS.format(f.monto_efectivo||f.total||0)}</td>
  </tr>`).join("") : '<tr><td colspan="4" class="empty">Sin ingresos reales registrados en este mes</td></tr>';
}

function cfRenderIngTable() {
  const mesISO = cfMesISO(CF_STATE.mes);
  const CF = STATE.cash_flow || {};

  // Filas de Excel con overrides aplicados
  const fromExcel = (CF.ingresos_extras || []).map((i, idx) => {
    const ovr = CF_STATE.overrides[idx] || {};
    return {
      cliente: i.descripcion || i.cliente || "",
      montoOrig: i.monto,
      fechaOrig: i.fecha,
      fecha: ovr.fechaOvr || i.fecha,
      monto: ovr.montoOvr != null ? ovr.montoOvr : i.monto,
      excluido: !!ovr.excluido,
      editado: !!(ovr.montoOvr != null || ovr.fechaOvr),
      idx
    };
  }).filter(r => r.fecha && r.fecha.slice(0,7) === mesISO);

  const fromBrowser = CF_STATE.ingresosLocales.filter(i=>i.fecha && i.fecha.slice(0,7)===mesISO);

  const excelRows = fromExcel.map(r => `<tr style="${r.excluido?'opacity:0.4;text-decoration:line-through;':''}">
    <td style="font-weight:600;">${escapeHtml(r.cliente)}</td>
    <td style="white-space:nowrap;">${fmtDate(r.fecha)}${r.editado&&(CF_STATE.overrides[r.idx]||{}).fechaOvr?' <span style="color:#e67e22;font-size:10px;">✎</span>':''}</td>
    <td class="num" style="color:#0a8a5e;font-weight:700;" title="Original: ${fmtARS.format(r.montoOrig)}">${fmtARS.format(r.monto)}${r.editado?' <span style="color:#e67e22;font-size:10px;">✎</span>':''}</td>
    <td><span class="chip" style="font-size:10px;">Excel</span>${r.editado?' <span class="chip warn" style="font-size:9px;">mod</span>':''}</td>
    <td style="white-space:nowrap;">${r.excluido
      ? `<button onclick="cfReactivarIng(${r.idx})" style="color:#0a8a5e;border:none;background:none;cursor:pointer;font-size:13px;" title="Reactivar">↩</button>`
      : `<button onclick="cfEditarIng(${r.idx})" style="color:#555;border:none;background:none;cursor:pointer;font-size:13px;" title="Editar monto/fecha">✏</button>
         <button onclick="cfExcluirIng(${r.idx})" style="color:#c0392b;border:none;background:none;cursor:pointer;font-size:13px;" title="Excluir del cálculo">✕</button>`
    }</td>
  </tr>`).join("");

  const browserRows = fromBrowser.map(r => `<tr>
    <td style="font-weight:600;">${escapeHtml(r.cliente)}</td>
    <td style="white-space:nowrap;">${fmtDate(r.fecha)}</td>
    <td class="num" style="color:#0a8a5e;font-weight:700;">${fmtARS.format(r.monto)}</td>
    <td><span class="chip warn" style="font-size:10px;">Sesión</span></td>
    <td><button onclick="cfDeleteIng(${r.id})" style="color:#c0392b;border:none;background:none;cursor:pointer;">✕</button></td>
  </tr>`).join("");

  const tbody = document.querySelector("#cf-ing-tbl tbody");
  tbody.innerHTML = (excelRows + browserRows) || '<tr><td colspan="5" class="empty" style="font-size:12px;">Sin ingresos para este mes. Agregá arriba o editá CASH_FLOW_MANUAL.xlsx</td></tr>';
}

function cfExcluirIng(idx) {
  CF_STATE.overrides[idx] = { ...(CF_STATE.overrides[idx]||{}), excluido: true };
  cfRenderMes();
}

function cfReactivarIng(idx) {
  if (CF_STATE.overrides[idx]) CF_STATE.overrides[idx].excluido = false;
  cfRenderMes();
}

function cfEditarIng(idx) {
  const CF = STATE.cash_flow || {};
  const orig = (CF.ingresos_extras || [])[idx];
  if (!orig) return;
  const ovr = CF_STATE.overrides[idx] || {};
  const curMonto = ovr.montoOvr != null ? ovr.montoOvr : orig.monto;
  const curFecha = ovr.fechaOvr || orig.fecha;
  const nuevoMonto = prompt("Monto para " + (orig.descripcion||orig.cliente||"") + ":\\n(actual: " + curMonto + ")", curMonto);
  if (nuevoMonto === null) return;
  const nuevaFecha = prompt("Fecha (AAAA-MM-DD):\\n(actual: " + curFecha + ")", curFecha);
  if (nuevaFecha === null) return;
  const m = parseFloat(nuevoMonto);
  if (!isNaN(m) && m > 0) {
    CF_STATE.overrides[idx] = {
      ...(CF_STATE.overrides[idx]||{}),
      montoOvr: m,
      fechaOvr: nuevaFecha && nuevaFecha.match(/^\\d{4}-\\d{2}-\\d{2}$/) ? nuevaFecha : curFecha
    };
    cfRenderMes();
  }
}

function cfDeleteIng(id) {
  CF_STATE.ingresosLocales = CF_STATE.ingresosLocales.filter(i=>i.id!==id);
  cfRenderMes();
}

function cfDeleteChqProy(id) {
  CF_STATE.chqProyLocales = CF_STATE.chqProyLocales.filter(c=>c.id!==id);
  cfRenderMes();
}

function renderCashFlow() {
  // Mes inicial: mes actual
  const hoy = new Date(STATE.today + "T12:00:00");
  CF_STATE.mes = new Date(hoy.getFullYear(), hoy.getMonth(), 1);

  // Navegación de meses
  document.getElementById("cf-mes-prev").onclick = () => {
    CF_STATE.mes = new Date(CF_STATE.mes.getFullYear(), CF_STATE.mes.getMonth()-1, 1);
    cfRenderMes();
  };
  document.getElementById("cf-mes-next").onclick = () => {
    CF_STATE.mes = new Date(CF_STATE.mes.getFullYear(), CF_STATE.mes.getMonth()+1, 1);
    cfRenderMes();
  };

  // Agregar ingreso
  document.getElementById("cf-ing-add").onclick = () => {
    const sel = document.getElementById("cf-ing-cliente").value;
    const nombre = document.getElementById("cf-ing-nombre").value.trim();
    const cliente = sel === "OTRO" ? (nombre || "Otro") : sel;
    const monto = parseFloat(document.getElementById("cf-ing-monto").value);
    const fecha = document.getElementById("cf-ing-fecha").value;
    if (!fecha || !monto || monto <= 0) {
      alert("Completá fecha y monto.");
      return;
    }
    CF_STATE.ingresosLocales.push({ cliente, monto, fecha, id: CF_STATE.nextId++ });
    document.getElementById("cf-ing-monto").value = "";
    document.getElementById("cf-ing-nombre").value = "";
    cfRenderMes();
  };

  // Agregar cheque proyectado
  document.getElementById("cf-chq-add").onclick = () => {
    const benef = document.getElementById("cf-chq-benef").value.trim();
    const monto = parseFloat(document.getElementById("cf-chq-monto").value);
    const fecha = document.getElementById("cf-chq-fecha").value;
    if (!benef || !fecha || !monto || monto <= 0) { alert("Completá beneficiario, monto y fecha."); return; }
    const newId = CF_STATE.nextId++;
    CF_STATE.chqProyLocales.push({ beneficiario: benef, monto, fecha, id: newId, _lid: newId });
    document.getElementById("cf-chq-monto").value = "";
    document.getElementById("cf-chq-benef").value = "";
    cfRenderMes();
  };

  // Descargar CSV
  document.getElementById("cf-ing-download").onclick = () => {
    if (!CF_STATE.ingresosLocales.length) { alert("No hay ingresos cargados en esta sesión para descargar."); return; }
    const lines = ["Cliente,Fecha,Monto,Notas"];
    CF_STATE.ingresosLocales.forEach(i => {
      lines.push(`"${i.cliente}","${i.fecha}","${i.monto}","Cargado en tablero"`);
    });
    const blob = new Blob([lines.join("\n")], {type:"text/csv;charset=utf-8;"});
    const a = document.createElement("a");
    a.href = URL.createObjectURL(blob);
    a.download = "ingresos_cashflow_" + cfMesISO(CF_STATE.mes) + ".csv";
    a.click();
  };

  // Setear fecha del input al primer día del mes visible
  const setFechaDefault = () => {
    const m = CF_STATE.mes;
    document.getElementById("cf-ing-fecha").value =
      m.getFullYear() + "-" + String(m.getMonth()+1).padStart(2,"0") + "-01";
  };
  document.getElementById("cf-mes-prev").addEventListener("click", setFechaDefault);
  document.getElementById("cf-mes-next").addEventListener("click", setFechaDefault);

  setFechaDefault();
  cfRenderMes();
}

renderCashFlow();
</script>
</body>
</html>
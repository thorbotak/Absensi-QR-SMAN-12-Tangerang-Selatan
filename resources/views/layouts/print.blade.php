<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>@yield('title')</title>
   <link href="{{ asset('admintemplate/img/sman12tangsel.png') }}" rel="icon">
   <style>
      @page { size: A4 landscape; margin: 14mm 14mm 16mm; }
      * { box-sizing: border-box; }
      body { margin: 0; font-family: "Times New Roman", Times, serif; color: #000; font-size: 12pt; background: #e9ebee; }
      .sheet { background: #fff; width: 297mm; min-height: 210mm; margin: 16px auto; padding: 14mm; box-shadow: 0 2px 14px rgba(0,0,0,.12); }
      .page-break { page-break-after: always; break-after: page; }
      .kop { display: flex; align-items: center; gap: 18px; }
      .kop img { width: 78px; height: 78px; }
      .kop-text { flex: 1; text-align: center; padding-right: 78px; }
      .kop-school { font-size: 19pt; font-weight: bold; letter-spacing: .02em; }
      .kop-tagline { font-size: 11pt; margin-top: 2px; }
      .kop-rule { border-top: 3px solid #000; border-bottom: 1px solid #000; height: 5px; margin: 10px 0 16px; }
      .doc-title { text-align: center; margin-bottom: 14px; }
      .doc-title h1 { font-size: 14pt; margin: 0; text-transform: uppercase; text-decoration: underline; }
      .doc-title p { margin: 4px 0 0; font-size: 12pt; }
      .meta { margin: 0 0 8px; font-size: 12pt; }
      .meta td { padding: 1px 8px 1px 0; }
      table.data { width: 100%; border-collapse: collapse; font-size: 11pt; }
      table.data th, table.data td { border: 1px solid #000; padding: 5px 8px; vertical-align: top; }
      table.data th { white-space: nowrap; background: #eee; text-align: center; font-weight: bold; }
      table.data td.c { text-align: center; }
      .ttd { width: 260px; margin: 26px 0 0 auto; text-align: center; }
      .ttd .space { height: 70px; }
      .ttd .nama { font-weight: bold; text-decoration: underline; }
      .toolbar-print { text-align: center; padding: 12px; font-family: system-ui, sans-serif; }
      .toolbar-print button { padding: 8px 18px; border-radius: 6px; border: 1px solid #1f2a37; background: #1f2a37; color: #fff; font-size: 14px; cursor: pointer; }
      .empty { text-align: center; padding: 40px; font-style: italic; }
      @media print {
         body { background: #fff; }
         .sheet { width: auto; min-height: 0; margin: 0; padding: 0; box-shadow: none; }
         .toolbar-print { display: none; }
      }
   </style>
</head>
<body>
   <div class="toolbar-print"><button type="button" onclick="window.print()">Cetak</button></div>
   @yield('content')
   <script>window.print();</script>
</body>
</html>

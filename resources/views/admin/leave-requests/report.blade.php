@php
  use Illuminate\Support\Carbon;
  use App\Support\Settings;
  use Illuminate\Support\Facades\Storage;

  $selectedDate = ($date || $week || $month)
      ? Carbon::parse($date ?? ($week ?? $month))->settings(['formatFunction' => 'translatedFormat'])
      : null;

  // Logo instansi: prioritas upload kustom, fallback logo bawaan
  $customLogo = Settings::get('office.logo');
  if ($customLogo && Storage::disk('public')->exists($customLogo)) {
      $logoPath = Storage::disk('public')->path($customLogo);
  } else {
      $logoPath = public_path('Images/logo-mks-tr2.png');
  }
  $hasLogo = file_exists($logoPath);

  // Informasi kantor & kop dinamis
  $kementerian = Settings::get('office.kementerian', 'KEMENTERIAN PEKERJAAN UMUM');
  $eselon1 = Settings::get('office.eselon1', 'BADAN PENGEMBANGAN SUMBER DAYA MANUSIA');
  $namaBalai = Settings::get('office.nama', 'BALAI PENGEMBANGAN KOMPETENSI PU WILAYAH VIII MAKASSAR');
  $alamatKantor = Settings::get('office.alamat', 'Jl. Nuri No.19, Mariso, Kec. Mariso, Kota Makassar, Sulawesi Selatan 90121');
  $kotaDokumen = Settings::get('office.kota', 'Makassar');
  $penandatanganJabatan = Settings::get('office.penandatangan_jabatan', 'Penanggung Jawab / Pembimbing Magang');
  $penandatanganNama = Settings::get('office.penandatangan_nama', '');
  $penandatanganNip = Settings::get('office.penandatangan_nip', '');

  $statusLabels = [
      'pending' => 'Menunggu',
      'approved' => 'Disetujui',
      'rejected' => 'Ditolak',
      'all' => 'Semua Status',
  ];
  $typeLabels = [
      'excused' => 'Izin',
      'sick' => 'Sakit',
      'all' => 'Semua Tipe',
  ];
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Laporan Pengajuan Izin | {{ $date ?? ($week ?? ($month ?? 'Semua Periode')) }}</title>
  <style>
    @page {
      margin: 10mm 10mm 12mm 10mm;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      margin: 0;
      padding: 0;
      color: #0f172a;
      font-size: 10px;
    }

    /* Kop Surat */
    .kop-table {
      width: 100%;
      border-collapse: collapse;
      border-bottom: 2px solid #0f172a;
      margin-bottom: 10px;
      padding-bottom: 6px;
    }

    .kop-table td {
      border: none;
      padding: 0;
    }

    .kop-logo {
      width: 70px;
      text-align: left;
      vertical-align: middle;
    }

    .kop-text {
      text-align: center;
      vertical-align: middle;
    }

    .kop-instansi-1 {
      font-size: 11px;
      font-weight: bold;
      color: #1e293b;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .kop-instansi-2 {
      font-size: 10px;
      font-weight: bold;
      color: #334155;
      text-transform: uppercase;
      margin-top: 1px;
    }

    .kop-instansi-3 {
      font-size: 12px;
      font-weight: bold;
      color: #0f172a;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-top: 1px;
    }

    .kop-alamat {
      font-size: 8px;
      color: #64748b;
      margin-top: 2px;
    }

    /* Judul Laporan */
    .report-header {
      text-align: center;
      margin-bottom: 10px;
    }

    .report-title {
      font-size: 13px;
      font-weight: bold;
      color: #0f172a;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin: 0;
    }

    .report-subtitle {
      font-size: 10px;
      color: #475569;
      margin-top: 2px;
      font-weight: bold;
    }

    /* Meta Info */
    .meta-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 8px;
      font-size: 9px;
      color: #334155;
    }

    .meta-table td {
      border: none;
      padding: 1px 0;
    }

    /* Tabel Utama */
    .report-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 9.5px;
    }

    .report-table th,
    .report-table td {
      border: 1px solid #cbd5e1;
      padding: 5px 5px;
      vertical-align: top;
    }

    .report-table th {
      background-color: #f1f5f9;
      color: #0f172a;
      font-weight: bold;
      text-align: center;
      vertical-align: middle;
    }

    .cell-center {
      text-align: center;
      vertical-align: middle !important;
    }

    .cell-nowrap {
      white-space: nowrap;
    }

    /* Badges */
    .badge-excused {
      color: #1d4ed8;
      font-weight: bold;
    }

    .badge-sick {
      color: #7e22ce;
      font-weight: bold;
    }

    .st-pending {
      color: #b45309;
      font-weight: bold;
    }

    .st-approved {
      color: #15803d;
      font-weight: bold;
    }

    .st-rejected {
      color: #b91c1c;
      font-weight: bold;
    }

    .sub-text {
      font-size: 8px;
      color: #64748b;
      margin-top: 2px;
    }

    /* Footer: Ringkasan & Tanda Tangan */
    .footer-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      page-break-inside: avoid;
    }

    .footer-table td {
      border: none;
      padding: 0;
      vertical-align: top;
    }

    .legend-box {
      border: 1px solid #cbd5e1;
      border-radius: 4px;
      font-size: 8.5px;
      color: #334155;
      width: 100%;
      border-collapse: collapse;
    }

    .legend-box th {
      background-color: #f8fafc;
      font-weight: bold;
      text-align: left;
      padding: 4px 8px;
      border-bottom: 1px solid #cbd5e1;
    }

    .legend-box td {
      padding: 5px 8px;
      border: none;
      vertical-align: top;
    }

    .legend-item {
      margin-bottom: 3px;
    }

    .signature-box {
      width: 100%;
      text-align: center;
      font-size: 9.5px;
    }

    /* Mode Individual Pegawai */
    .emp-info-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 10px;
      border: 1px solid #cbd5e1;
      background-color: #f8fafc;
    }

    .emp-info-table td {
      padding: 4px 8px;
      font-size: 9px;
      border: none;
      vertical-align: top;
    }

    .cal-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 10px;
    }

    .cal-table th {
      background-color: #eef2ff;
      color: #1e293b;
      font-size: 8.5px;
      font-weight: bold;
      text-align: center;
      padding: 4px 2px;
      border: 1px solid #cbd5e1;
    }

    .cal-table td {
      width: 14.28%;
      height: 28px;
      text-align: center;
      vertical-align: middle;
      border: 1px solid #cbd5e1;
      padding: 2px;
      font-size: 8.5px;
    }

    .cal-day-num {
      font-weight: bold;
      font-size: 9.5px;
      display: block;
    }

    .cal-day-code {
      font-size: 7.5px;
      font-weight: bold;
      display: block;
      margin-top: 1px;
    }

    .cal-cell-I { background-color: #dbeafe; color: #1e40af; }
    .cal-cell-S { background-color: #f3e8ff; color: #6b21a8; }
    .cal-cell-pending { background-color: #fef3c7; color: #92400e; }
    .cal-cell-rejected { background-color: #fee2e2; color: #991b1b; }
    .cal-cell-L { background-color: #ffe4e6; color: #be123c; }
    .cal-cell-blank { background-color: #f8fafc; color: #94a3b8; }
    .cal-cell-empty { background-color: #f1f5f9; }
  </style>
</head>

<body>
  <!-- Kop Surat -->
  <table class="kop-table">
    <tr>
      @if ($hasLogo)
        <td class="kop-logo">
          <img src="{{ $logoPath }}" style="width: 55px; height: auto;" />
        </td>
      @endif
      <td class="kop-text">
        <div class="kop-instansi-1">{{ $kementerian }}</div>
        <div class="kop-instansi-2">{{ $eselon1 }}</div>
        <div class="kop-instansi-3">{{ $namaBalai }}</div>
        <div class="kop-alamat">{{ $alamatKantor }}</div>
      </td>
      @if ($hasLogo)
        <td class="kop-logo" style="width: 55px;"></td>
      @endif
    </tr>
  </table>

  <!-- Judul Laporan -->
  <div class="report-header">
    <h2 class="report-title">Laporan Pengajuan Izin &amp; Sakit</h2>
    <div class="report-subtitle">
      @if ($month && $selectedDate)
        Periode: {{ $selectedDate->locale('id')->isoFormat('MMMM Y') }}
      @elseif ($week && $start && $end)
        Periode: {{ $start->locale('id')->isoFormat('D MMMM Y') }} s/d {{ $end->locale('id')->isoFormat('D MMMM Y') }}
      @elseif ($date && $selectedDate)
        Tanggal: {{ $selectedDate->locale('id')->isoFormat('dddd, D MMMM Y') }}
      @else
        Semua Periode
      @endif
    </div>
  </div>

  <!-- Meta Info -->
  <table class="meta-table">
    <tr>
      <td style="width: 65%; vertical-align: top;">
        <span><strong>Status:</strong> {{ $statusLabels[$status ?? 'all'] ?? 'Semua Status' }}</span>
        @if ($type && $type !== 'all')
          &nbsp;|&nbsp; <span><strong>Tipe:</strong> {{ $typeLabels[$type] ?? $type }}</span>
        @endif
        @if ($division)
          &nbsp;|&nbsp; <span><strong>Divisi:</strong> {{ App\Models\Division::find($division)?->name ?? '-' }}</span>
        @endif
        @if ($jobTitle)
          &nbsp;|&nbsp; <span><strong>Jabatan:</strong> {{ App\Models\JobTitle::find($jobTitle)?->name ?? '-' }}</span>
        @endif
        @if ($search)
          &nbsp;|&nbsp; <span><strong>Pencarian:</strong> "{{ $search }}"</span>
        @endif
      </td>
      <td style="width: 35%; text-align: right; vertical-align: bottom;">
        <em>Dicetak pada: {{ now()->locale('id')->isoFormat('D MMMM Y, HH:mm') }} WITA</em>
      </td>
    </tr>
  </table>

  @if (!empty($selectedUser) && !empty($calendarData))
    @php
      $calStart = $calendarData['start'];
      $calEnd = $calendarData['end'];
      $calDates = $calendarData['dates'];
      $leaveDayMap = $calendarData['leaveDayMap'];

      $calCells = [];
      if ($calStart->dayOfWeekIso !== 1) {
          foreach (range(1, $calStart->dayOfWeekIso - 1) as $emptyIdx) {
              $calCells[] = null;
          }
      }
      foreach ($calDates as $cDate) {
          $dateKey = $cDate->format('Y-m-d');
          $isHol = \App\Helpers::isHoliday($cDate);
          $dayLeave = $leaveDayMap[$dateKey] ?? null;

          if ($dayLeave) {
              $cCode = $dayLeave['type'] === 'sick' ? 'S' : 'I';
              if ($dayLeave['status'] === 'rejected') {
                  $cClass = 'cal-cell-rejected';
              } elseif ($dayLeave['status'] === 'pending') {
                  $cClass = 'cal-cell-pending';
              } elseif ($dayLeave['type'] === 'sick') {
                  $cClass = 'cal-cell-S';
              } else {
                  $cClass = 'cal-cell-I';
              }
          } elseif ($isHol) {
              $cCode = 'L';
              $cClass = 'cal-cell-L';
          } else {
              $cCode = '-';
              $cClass = 'cal-cell-blank';
          }
          $calCells[] = [
              'date' => $cDate,
              'code' => $cCode,
              'class' => $cClass,
          ];
      }
      if ($calEnd->dayOfWeekIso !== 7) {
          foreach (range(1, 7 - $calEnd->dayOfWeekIso) as $emptyIdx) {
              $calCells[] = null;
          }
      }
      $calWeeks = array_chunk($calCells, 7);
    @endphp

    <!-- Identitas Pegawai -->
    <table class="emp-info-table">
      <tr>
        <td style="width: 16%;"><strong>Nama Pengguna</strong></td>
        <td style="width: 34%;">: {{ $selectedUser->name }}</td>
        <td style="width: 14%;"><strong>Divisi</strong></td>
        <td style="width: 36%;">: {{ $selectedUser->division?->name ?? '-' }}</td>
      </tr>
      <tr>
        <td><strong>NIP/NIM</strong></td>
        <td>: {{ $selectedUser->nip ?? '-' }}</td>
        <td><strong>Jabatan</strong></td>
        <td>: {{ $selectedUser->jobTitle?->name ?? '-' }}</td>
      </tr>
    </table>

    <!-- Kalender Pengajuan Izin -->
    <div style="font-size: 9.5px; font-weight: bold; margin-bottom: 4px; color: #0f172a;">
      Kalender Pengajuan Izin — {{ $calendarData['monthLabel'] }}
    </div>
    <table class="cal-table">
      <thead>
        <tr>
          <th>Senin</th>
          <th>Selasa</th>
          <th>Rabu</th>
          <th>Kamis</th>
          <th style="color: #15803d;">Jumat</th>
          <th>Sabtu</th>
          <th style="color: #b91c1c;">Minggu</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($calWeeks as $weekRow)
          <tr>
            @foreach ($weekRow as $cell)
              @if ($cell === null)
                <td class="cal-cell-empty"></td>
              @else
                <td class="{{ $cell['class'] }}">
                  <span class="cal-day-num">{{ $cell['date']->format('d') }}</span>
                  <span class="cal-day-code">{{ $cell['code'] }}</span>
                </td>
              @endif
            @endforeach
          </tr>
        @endforeach
      </tbody>
    </table>

    <!-- Tabel Riwayat Izin Pegawai -->
    <div style="font-size: 9.5px; font-weight: bold; margin-bottom: 4px; color: #0f172a;">
      Daftar Pengajuan Izin &amp; Sakit
    </div>
    <table class="report-table">
      <thead>
        <tr>
          <th style="width: 24px;">No.</th>
          <th style="width: 45px;">Tipe</th>
          <th style="width: 110px;">Tanggal Izin</th>
          <th style="width: 42px;">Durasi</th>
          <th>Keterangan</th>
          <th style="width: 72px;">Status</th>
          <th style="width: 90px;">Diperiksa Oleh</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($requests as $index => $req)
          <tr>
            <td class="cell-center">{{ $index + 1 }}</td>
            <td class="cell-center">
              @if ($req->type === 'excused')
                <span class="badge-excused">Izin</span>
              @else
                <span class="badge-sick">Sakit</span>
              @endif
            </td>
            <td class="cell-center cell-nowrap">
              {{ $req->from_date->format('d/m/Y') }}
              @if ($req->to_date && $req->to_date->ne($req->from_date))
                - {{ $req->to_date->format('d/m/Y') }}
              @endif
            </td>
            <td class="cell-center cell-nowrap">{{ $req->duration_days }} hari</td>
            <td>{{ $req->note ?: '-' }}</td>
            <td class="cell-center">
              @switch($req->status)
                @case('pending')
                  <span class="st-pending">Menunggu</span>
                  @break
                @case('approved')
                  <span class="st-approved">Disetujui</span>
                  @break
                @case('rejected')
                  <span class="st-rejected">Ditolak</span>
                  @if ($req->rejection_reason)
                    <div class="sub-text">{{ $req->rejection_reason }}</div>
                  @endif
                  @break
              @endswitch
            </td>
            <td>
              @if ($req->reviewer)
                <div>{{ $req->reviewer->name }}</div>
                @if ($req->reviewed_at)
                  <div class="sub-text">{{ $req->reviewed_at->format('d/m/Y H:i') }}</div>
                @endif
              @else
                <span style="color: #94a3b8;">-</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="cell-center" style="padding: 16px; color: #64748b;">
              Tidak ada data pengajuan izin yang ditemukan.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  @else
  <!-- Tabel Data -->
  <table class="report-table">
    <thead>
      <tr>
        <th style="width: 26px;">No.</th>
        <th style="width: 135px;">Nama Pengguna</th>
        <th style="width: 75px;">NIP/NIM</th>
        <th style="width: 85px;">Divisi</th>
        <th style="width: 85px;">Jabatan</th>
        <th style="width: 45px;">Tipe</th>
        <th style="width: 115px;">Tanggal Izin</th>
        <th style="width: 45px;">Durasi</th>
        <th>Keterangan</th>
        <th style="width: 75px;">Status</th>
        <th style="width: 95px;">Diperiksa Oleh</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($requests as $index => $req)
        <tr>
          <td class="cell-center">{{ $index + 1 }}</td>
          <td><strong>{{ $req->user?->name ?? '-' }}</strong></td>
          <td class="cell-center">{{ $req->user?->nip ?? '-' }}</td>
          <td>{{ $req->user?->division?->name ?? '-' }}</td>
          <td>{{ $req->user?->jobTitle?->name ?? '-' }}</td>
          <td class="cell-center">
            @if ($req->type === 'excused')
              <span class="badge-excused">Izin</span>
            @else
              <span class="badge-sick">Sakit</span>
            @endif
          </td>
          <td class="cell-center cell-nowrap">
            {{ $req->from_date->format('d/m/Y') }}
            @if ($req->to_date && $req->to_date->ne($req->from_date))
              - {{ $req->to_date->format('d/m/Y') }}
            @endif
          </td>
          <td class="cell-center cell-nowrap">{{ $req->duration_days }} hari</td>
          <td>{{ $req->note ?: '-' }}</td>
          <td class="cell-center">
            @switch($req->status)
              @case('pending')
                <span class="st-pending">Menunggu</span>
                @break
              @case('approved')
                <span class="st-approved">Disetujui</span>
                @break
              @case('rejected')
                <span class="st-rejected">Ditolak</span>
                @if ($req->rejection_reason)
                  <div class="sub-text">{{ $req->rejection_reason }}</div>
                @endif
                @break
            @endswitch
          </td>
          <td>
            @if ($req->reviewer)
              <div>{{ $req->reviewer->name }}</div>
              @if ($req->reviewed_at)
                <div class="sub-text">{{ $req->reviewed_at->format('d/m/Y H:i') }}</div>
              @endif
            @else
              <span style="color: #94a3b8;">-</span>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="11" class="cell-center" style="padding: 16px; color: #64748b;">
            Tidak ada data pengajuan izin yang ditemukan.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
  @endif

  <!-- Bagian Bawah: Ringkasan & Tanda Tangan -->
  <table class="footer-table">
    <tr>
      <td style="width: 55%; vertical-align: top;">
        <table class="legend-box">
          <tr>
            <th colspan="2">Ringkasan Pengajuan Izin &amp; Sakit:</th>
          </tr>
          <tr>
            <td style="width: 50%;">
              <div class="legend-item"><strong>Total Pengajuan:</strong> {{ $summary['total'] }} pengajuan ({{ $summary['total_days'] }} hari)</div>
              <div class="legend-item"><span class="badge-excused">Izin Resmi:</span> {{ $summary['excused'] }} pengajuan</div>
              <div class="legend-item"><span class="badge-sick">Izin Sakit:</span> {{ $summary['sick'] }} pengajuan</div>
            </td>
            <td style="width: 50%;">
              <div class="legend-item"><span class="st-pending">Menunggu:</span> {{ $summary['pending'] }} pengajuan</div>
              <div class="legend-item"><span class="st-approved">Disetujui:</span> {{ $summary['approved'] }} pengajuan</div>
              <div class="legend-item"><span class="st-rejected">Ditolak:</span> {{ $summary['rejected'] }} pengajuan</div>
            </td>
          </tr>
        </table>
      </td>
      <td style="width: 10%;"></td>
      <td style="width: 35%; vertical-align: top;">
        <div class="signature-box">
          <div>{{ $kotaDokumen }}, {{ now()->locale('id')->isoFormat('D MMMM Y') }}</div>
          <div style="margin-top: 3px; font-weight: bold;">Mengetahui,</div>
          <div style="font-weight: bold;">{{ $penandatanganJabatan }}</div>
          @if ($penandatanganNama)
            <div style="margin-top: 48px; font-weight: bold; text-decoration: underline;">{{ $penandatanganNama }}</div>
            @if ($penandatanganNip)
              <div style="margin-top: 2px; font-size: 8.5px;">NIP. {{ $penandatanganNip }}</div>
            @endif
          @else
            <div style="margin-top: 48px; border-bottom: 1px solid #0f172a; width: 85%; margin-left: auto; margin-right: auto;"></div>
            <div style="margin-top: 3px; font-size: 8.5px;">NIP. .....................................................</div>
          @endif
        </div>
      </td>
    </tr>
  </table>
</body>

</html>

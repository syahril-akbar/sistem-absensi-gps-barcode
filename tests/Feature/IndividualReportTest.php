<?php

use App\Livewire\Admin\AttendanceComponent;
use App\Livewire\Admin\LeaveRequestComponent;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->admin = User::factory()->create(['group' => 'admin']);
    $this->employeeA = User::factory()->create([
        'group' => 'user',
        'name' => 'Budi Santoso',
        'nip' => '199001012020011001',
    ]);
    $this->employeeB = User::factory()->create([
        'group' => 'user',
        'name' => 'Siti Aminah',
        'nip' => '199202022020012002',
    ]);
});

test('admin attendance component shows calendar and individual print link when userId is selected', function () {
    Attendance::create([
        'user_id' => $this->employeeA->id,
        'date' => '2026-12-01',
        'status' => 'present',
        'time_in' => '07:55:00',
        'time_out' => '16:05:00',
    ]);

    actingAs($this->admin);

    Livewire::test(AttendanceComponent::class)
        ->set('userId', (string) $this->employeeA->id)
        ->assertSee('Mode Rekap Pengguna:')
        ->assertSee('Kalender Absensi')
        ->assertSee('Ringkasan Bulan Ini')
        ->assertSee('Cetak Laporan Pengguna')
        ->assertSee('user_id='.$this->employeeA->id);
});

test('admin leave request component shows calendar and individual print link when userId is selected', function () {
    LeaveRequest::create([
        'user_id' => $this->employeeA->id,
        'type' => 'excused',
        'from_date' => '2026-12-02',
        'to_date' => '2026-12-03',
        'note' => 'Keperluan keluarga',
        'status' => 'approved',
    ]);

    actingAs($this->admin);

    Livewire::test(LeaveRequestComponent::class)
        ->set('filter', 'all')
        ->set('userId', (string) $this->employeeA->id)
        ->assertSee('Mode Rekap Pengguna:')
        ->assertSee('Kalender Pengajuan Izin')
        ->assertSee('Ringkasan Pengajuan Izin')
        ->assertSee('Cetak Laporan Pengguna')
        ->assertSee('user_id='.$this->employeeA->id);
});

test('admin attendance report supports individual user_id and mass mode', function () {
    Attendance::create([
        'user_id' => $this->employeeA->id,
        'date' => '2026-12-01',
        'status' => 'present',
        'time_in' => '07:55:00',
        'time_out' => '16:05:00',
    ]);

    $individualResponse = actingAs($this->admin)->get(route('admin.attendances.report', [
        'month' => '2026-12',
        'user_id' => $this->employeeA->id,
    ]));

    $individualResponse->assertOk();
    $individualResponse->assertHeader('content-type', 'application/pdf');
    expect($individualResponse->headers->get('content-disposition'))->toContain('budi-santoso');

    $massResponse = actingAs($this->admin)->get(route('admin.attendances.report', [
        'month' => '2026-12',
    ]));

    $massResponse->assertOk();
    $massResponse->assertHeader('content-type', 'application/pdf');
});

test('admin leave request report supports individual user_id and mass mode', function () {
    LeaveRequest::create([
        'user_id' => $this->employeeA->id,
        'type' => 'sick',
        'from_date' => '2026-12-04',
        'to_date' => '2026-12-04',
        'note' => 'Demam',
        'status' => 'approved',
    ]);

    LeaveRequest::create([
        'user_id' => $this->employeeB->id,
        'type' => 'excused',
        'from_date' => '2026-12-05',
        'to_date' => '2026-12-05',
        'note' => 'Izin',
        'status' => 'pending',
    ]);

    $individualResponse = actingAs($this->admin)->get(route('admin.leave-requests.report', [
        'status' => 'all',
        'month' => '2026-12',
        'user_id' => $this->employeeA->id,
    ]));

    $individualResponse->assertOk();
    $individualResponse->assertHeader('content-type', 'application/pdf');
    expect($individualResponse->headers->get('content-disposition'))->toContain('budi-santoso');

    $massResponse = actingAs($this->admin)->get(route('admin.leave-requests.report', [
        'status' => 'all',
        'month' => '2026-12',
    ]));

    $massResponse->assertOk();
    $massResponse->assertHeader('content-type', 'application/pdf');
});

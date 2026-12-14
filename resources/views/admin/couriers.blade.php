
@extends('admin.layout')

@section('page-title', 'Manajemen Kurir')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2>Daftar Kurir</h2>
            <p>Kelola layanan kurir untuk pengiriman pesanan Makaronie.</p>
        </div>
    </div>

    @if(isset($couriers) && count($couriers) > 0)
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kurir</th>
                        <th>Kode</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($couriers as $index => $courier)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $courier['name'] ?? '-' }}</td>
                            <td>{{ $courier['code'] ?? '-' }}</td>
                            <td>
                                @if($courier['is_active'] ?? false)
                                    <span class="status-badge status-success">Aktif</span>
                                @else
                                    <span class="status-badge status-danger">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>Belum ada data kurir.</p>
    @endif
</div>
@endsection
